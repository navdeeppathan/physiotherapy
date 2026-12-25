<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\Appointment;
use App\Models\DoctorTimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\AppointmentCancellation;
use App\Models\AppointmentReschedule;
use App\Models\AppointmentTransferRequest;
use App\Models\CancellationReason;
use App\Models\DoctorWallet;
use App\Models\Payment;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Models\AppointmentFee;
use App\Models\User;
use App\Models\PatientPlan;
use App\Models\PatientPlanSubscription;
use App\Models\PatientAssessment;
use App\Models\PatientSession;
use App\Services\FirebaseService;

class AppointmentController extends BaseApiController
{

   public function adminIndex(Request $request)
    {
        $query = Appointment::with([
            'doctor.profile.specializationdata',
            'patient',
            'timeSlot.availabilityDate',
            'plan',
            'subscription',
            'payment',
            'cancellation.reason',
        ]);

        // 🔍 Search (patient name or phone)
        if ($request->search) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('patient_name', 'like', '%' . $s . '%')
                  ->orWhere('patient_address', 'like', '%' . $s . '%')
                  ->orWhereHas('patient', function ($pq) use ($s) {
                      $pq->where('name', 'like', '%' . $s . '%')
                         ->orWhere('phone', 'like', '%' . $s . '%');
                  });
            });
        }

        // 📌 Appointment Status Filter
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // 💳 Payment Status Filter
        if ($request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        $appointments = $query->latest()->paginate(10)->withQueryString();

        $txnIds = $appointments->pluck('transaction_id')->filter()->unique()->values();
        $paymentsByTxn = $txnIds->isNotEmpty()
            ? Payment::whereIn('transaction_id', $txnIds)->get()->keyBy('transaction_id')
            : collect();

        return view('admin.appointments.index', compact('appointments', 'paymentsByTxn'));
    }
    

    public function book(Request $request)
    {
        try {

            DB::beginTransaction();

            $request->validate([
                'doctor_id' => 'required|exists:users,id',
                'time_slot_id' => 'required|array|min:1',
                'time_slot_id.*' => 'exists:doctor_time_slots,id',
                'booking_for' => 'required|in:self,other',
                'patient_name' => 'required|string|max:150',
                'patient_age' => 'nullable|integer|min:0|max:120',
                'patient_gender' => 'nullable|in:male,female,other',
                'problem_description' => 'nullable|string',
                'doctor_fee' => 'nullable|numeric|min:0',
                'address' => 'nullable|string',
                'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5048',
            ]);

            $patient = Auth::user();

            if ($patient->role != 'patient') {
                return $this->sendError(
                    'Only patients can book appointments',
                    [],
                    403
                );
            }

            $slots = DoctorTimeSlot::with('availabilityDate')
                    ->where('user_id', $request->doctor_id)
                    ->whereIn('id', $request->time_slot_id)
                    ->get();

            if ($slots->count() != count($request->time_slot_id)) {
                return $this->sendError(
                    'One or more slots are invalid.',
                    [],
                    404
                );
            }

            // Auto-create or Auto-link Patient Plan Subscription
            $subscription = null;
            $plan         = null;
            $planId       = $request->input('patient_plan_id') 
                         ?? $request->input('plan_id') 
                         ?? $request->input('id');
            $subParam     = $request->input('subscription_id') 
                         ?? $request->input('patient_plan_subscription_id') 
                         ?? $request->input('unique_plan_id');

            // 1. Explicit subscription ID passed in request
            if (!empty($subParam)) {
                $subscription = PatientPlanSubscription::with('plan')
                    ->where('id', is_numeric($subParam) ? (int)$subParam : 0)
                    ->orWhere('unique_plan_id', $subParam)
                    ->first();

                if ($subscription) {
                    $plan = $subscription->plan;
                }
            }

            // 2. Plan ID passed in request
            if (!$subscription && $planId) {
                $plan = PatientPlan::find($planId);

                // Check if patient already has an active subscription for this plan with remaining appointments
                $existingActiveSub = PatientPlanSubscription::with('plan')
                    ->where('patient_id', $patient->id)
                    ->where('patient_plan_id', $planId)
                    ->where('status', 'active')
                    ->where('remaining_appointments', '>', 0)
                    ->latest('id')
                    ->first();

                if ($existingActiveSub) {
                    $subscription = $existingActiveSub;
                }
            }

            // 3. If single slot booked and no plan specified, check if patient has an active plan subscription with remaining slots
            if (!$subscription && count($slots) === 1) {
                $patientActiveSub = PatientPlanSubscription::with('plan')
                    ->where('patient_id', $patient->id)
                    ->where('status', 'active')
                    ->where('remaining_appointments', '>', 0)
                    ->latest('id')
                    ->first();

                if ($patientActiveSub) {
                    $subscription = $patientActiveSub;
                    $plan         = $patientActiveSub->plan;
                }
            }

            // 4. If slots booked and still no subscription, match with appropriate plan or default active plan
            if (!$subscription && count($slots) >= 1) {
                $plan = PatientPlan::where('total_appointments', count($slots))->where('status', 'active')->first()
                    ?? PatientPlan::where('total_appointments', count($slots))->first()
                    ?? PatientPlan::where('status', 'active')->first();
            }

            // 5. Create new subscription if plan identified but subscription not created yet
            if (!$subscription && $plan) {
                $start = now();
                switch (strtolower((string) $plan->duration)) {
                    case 'weekly':
                        $end = $start->copy()->addWeek();
                        break;
                    case 'monthly':
                        $end = $start->copy()->addMonth();
                        break;
                    case 'quarterly':
                        $end = $start->copy()->addMonths(3);
                        break;
                    case 'half_yearly':
                        $end = $start->copy()->addMonths(6);
                        break;
                    case 'yearly':
                        $end = $start->copy()->addYear();
                        break;
                    default:
                        $end = $start->copy()->addMonth();
                        break;
                }

                $totalAppts   = (int) ($plan->total_appointments ?? count($slots));
                $uniquePlanId = PatientPlanSubscription::generateUniquePlanId($patient->id);

                // Compute pricing: (Doctor Fee + Physiopii/Admin Fee) * Package Appointments
                $pricing = \App\Services\PackagePricingService::calculate(
                    $request->doctor_id,
                    $totalAppts,
                    $plan
                );

                $subscription = PatientPlanSubscription::create([
                    'unique_plan_id'         => $uniquePlanId,
                    'patient_id'             => $patient->id,
                    'doctor_id'              => (int) $request->doctor_id,
                    'patient_plan_id'        => $plan->id,
                    'start_date'             => $start->toDateString(),
                    'end_date'               => $end->toDateString(),
                    'used_appointments'      => 0,
                    'remaining_appointments' => $totalAppts,
                    'package_appointments'   => $totalAppts,
                    'doctor_fee'             => $pricing['doctor_fee_per_appt'],
                    'admin_fee'              => $pricing['admin_fee_per_appt'],
                    'admin_fee_type'         => $pricing['admin_fee_type'],
                    'package_price'          => $pricing['package_price'],
                    'payment_status'         => 'paid',
                    'payment_method'         => 'Online',
                    'transaction_id'         => $request->payment_gateway_responce['razorpay_payment_id'] ?? ('TXN_' . time()),
                    'status'                 => 'active',
                ]);
            }

            $appointments = [];
            $appointmentIds = [];

            foreach ($slots as $slot) {

                if ($slot->is_booked) {
                    DB::rollBack();
                    return $this->sendError(
                        "Slot {$slot->id} already booked.",
                        [],
                        400
                    );
                }

                if($request->hasFile('file')) {
                    $file = $request->file('file');
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs('uploads/appointments', $fileName, 'public');
                    $request->merge(['address' => $filePath]);
                }
                $appointment = Appointment::create([

                    'doctor_id'                    => $request->doctor_id,
                    'patient_id'                   => $patient->id,
                    'patient_plan_id'              => $plan ? $plan->id : null,
                    'patient_plan_subscription_id' => $subscription ? $subscription->id : null,
                    'unique_plan_id'               => $subscription ? $subscription->unique_plan_id : null,
                    'time_slot_id'                 => $slot->id,
                    'transaction_id'               => $request->payment_gateway_responce['razorpay_payment_id']
                        ?? 'TX-' . time() . '-' . rand(1000,9999),
                    'appointment_date'             => $slot->availabilityDate->available_date,
                    'start_time'                   => $slot->start_time,
                    'end_time'                     => $slot->end_time,
                    'payment_gateway_responce'     =>
                        json_encode($request->payment_gateway_responce),
                    'status'                       => 'confirmed',
                    'booking_for'                  => $request->booking_for,
                    'patient_name'                 => $request->patient_name,
                    'patient_age'                  => $request->patient_age,
                    'patient_gender'               => $request->patient_gender,
                    'problem_description'          => $request->problem_description,
                    'patient_address'              => $request->address,
                    'file'                         => $request->hasFile('file') ? $filePath : null,
                ]);

                $slot->update([
                    'is_booked' => true
                ]);

                $appointments[] = $appointment;
                $appointmentIds[] = $appointment->id;

                // If active assessment exists for this patient & doctor, register scheduled session
                $activeAssessment = PatientAssessment::where('patient_id', $patient->id)
                    ->where('doctor_id', $request->doctor_id)
                    ->where('status', 'active')
                    ->latest('id')
                    ->first();

                if ($activeAssessment) {
                    $nextNum = (int) PatientSession::where('assessment_id', $activeAssessment->id)->max('session_number') + 1;
                    PatientSession::create([
                        'assessment_id'  => $activeAssessment->id,
                        'doctor_id'      => $request->doctor_id,
                        'patient_id'     => $patient->id,
                        'session_date'   => $appointment->appointment_date,
                        'session_time'   => $appointment->start_time,
                        'session_number' => $nextNum,
                        'status'         => 'scheduled',
                    ]);
                    $activeAssessment->update([
                        'total_sessions' => PatientSession::where('assessment_id', $activeAssessment->id)->count(),
                    ]);
                }
            }

            Payment::create([
                // First appointment (optional)
                'appointment_id' => $appointmentIds[0],

                // All appointment ids
                'appointment_ids' => $appointmentIds,

                'transaction_id' => $request->payment_gateway_responce['razorpay_payment_id']
                    ?? 'TX-' . time() . '-' . rand(1000,9999),

                'patient_id' => $patient->id,
                'doctor_id' => $request->doctor_id,
                'amount' => $request->doctor_fee,
                'currency' => 'INR',
                'status' => 'success',
            ]);

            DB::commit();

            // Send FCM Push Notification to Doctor
            try {
                $patientName = $request->patient_name ?? ($patient->name ?? 'A patient');
                $firstSlot = $slots->first();
                $dateStr = $firstSlot && $firstSlot->availabilityDate ? $firstSlot->availabilityDate->available_date : date('Y-m-d');
                $timeStr = $firstSlot ? ($firstSlot->start_time . ' - ' . $firstSlot->end_time) : '';

                FirebaseService::sendToUser(
                    $request->doctor_id,
                    '🩺 New Appointment Booked!',
                    "Patient {$patientName} has booked an appointment for {$dateStr} ({$timeStr}).",
                    [
                        'type'             => 'new_appointment_booked',
                        'appointment_id'   => (string) ($appointmentIds[0] ?? ''),
                        'patient_id'       => (string) $patient->id,
                        'patient_name'     => (string) $patientName,
                        'appointment_date' => (string) $dateStr,
                        'slot_time'        => (string) $timeStr,
                    ]
                );
            } catch (\Exception $fcmEx) {
                \Log::warning('FCM Notification error on appointment book: ' . $fcmEx->getMessage());
            }

            return $this->sendResponse([
                'appointments' => $appointments,
                'subscription' => $subscription,
            ], 'Appointments booked successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            \Log::error($e);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Patient Appointment List
     */
    public function patientAppointments()
    {
        try {

            $patient = Auth::user();

            $appointments = Appointment::with(['doctor', 'timeSlot'])
                ->where('patient_id', $patient->id)
                ->orderBy('appointment_date', 'asc')
                ->get();

            $formatted = $this->formatAppointments($appointments);

            return $this->sendResponse($formatted, 'Appointments fetched successfully');

        } catch (Exception $e) {

            $this->logException($e, 'Patient Appointment List Error');

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Doctor Appointment List
     */
    public function doctorAppointments()
    {
        try {

            $doctor = Auth::user();

            $appointments = Appointment::with(['patient',  'patient.address','timeSlot'])
                ->where('doctor_id', $doctor->id)
                ->orderBy('appointment_date', 'asc')
                ->get();

            $formatted = $this->formatAppointments($appointments);

            return $this->sendResponse($formatted, 'Appointments fetched successfully');

        } catch (Exception $e) {

            $this->logException($e, 'Doctor Appointment List Error');

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel Appointment
     */


    public function getCancellationReasons()
    {
        try {

            $reasons = CancellationReason::where('is_active', true)
                ->select('id', 'title', 'description')
                ->orderBy('title')
                ->get();

            return $this->sendResponse(
                $reasons,
                'Cancellation reasons fetched successfully'
            );

        } catch (Exception $e) {

            $this->logException($e, 'Get Cancellation Reasons Error');

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    

    /**
     * Preview cancellation refund details before cancelling
     */
    public function cancellationPreview(Request $request, $id)
    {
        try {
            $user = Auth::user();

            $appointment = Appointment::with(['doctor.fee', 'timeSlot'])
                ->where('id', $id)
                ->where(function ($query) use ($user) {
                    $query->where('patient_id', $user->id)
                        ->orWhere('doctor_id', $user->id);
                })
                ->first();

            if (!$appointment) {
                return $this->sendError('Appointment not found', [], 404);
            }

            $refundDetails = $this->calculateRefundDetails($appointment, $user);

            return $this->sendResponse(
                $refundDetails,
                'Cancellation refund preview calculated successfully'
            );

        } catch (Exception $e) {
            $this->logException($e, 'Cancellation Preview Error');

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel Appointment with Refund Calculation
     */
    public function cancel(Request $request, $id)
    {
        try {
            $request->validate([
                'reason_id'     => 'nullable|exists:cancellation_reasons,id',
                'custom_reason' => 'nullable|string|max:500'
            ]);

            $user = Auth::user();

            if ($user->role !== 'patient' && $user->role !== 'doctor') {
                return $this->sendError('Unauthorized access', [], 403);
            }

            DB::beginTransaction();

            $appointment = Appointment::with(['doctor.fee', 'timeSlot'])
                ->where('id', $id)
                ->where(function ($query) use ($user) {
                    $query->where('patient_id', $user->id)
                        ->orWhere('doctor_id', $user->id);
                })
                ->lockForUpdate()
                ->first();

            if (!$appointment) {
                DB::rollBack();
                return $this->sendError('Appointment not found', [], 404);
            }

            if ($appointment->status === 'cancelled') {
                DB::rollBack();
                return $this->sendError('Appointment already cancelled');
            }

            // Calculate refund details
            $refundDetails = $this->calculateRefundDetails($appointment, $user);

            // Update appointment status
            $appointment->update([
                'status' => 'cancelled'
            ]);

            // Free the slot
            if ($appointment->timeSlot) {
                $appointment->timeSlot->update([
                    'is_booked' => false
                ]);
            }

            // Determine who cancelled
            $cancelledBy = $user->role; // doctor or patient

            // Store cancellation record
            AppointmentCancellation::create([
                'user_id'        => $user->id,
                'appointment_id' => $appointment->id,
                'reason_id'      => $request->reason_id,
                'custom_reason'  => $request->custom_reason,
                'cancelled_by'   => $cancelledBy
            ]);

            DB::commit();

            // Send FCM Notifications on cancellation
            try {
                $apptDate = $appointment->appointment_date ? Carbon::parse($appointment->appointment_date)->format('d M Y') : 'scheduled date';
                if ($cancelledBy === 'patient') {
                    $patientName = $user->name ?? 'Patient';
                    FirebaseService::sendToUser(
                        $appointment->doctor_id,
                        '❌ Appointment Cancelled',
                        "Patient {$patientName} has cancelled their appointment scheduled for {$apptDate}.",
                        [
                            'type'           => 'appointment_cancelled',
                            'appointment_id' => (string) $appointment->id,
                            'cancelled_by'   => 'patient',
                        ]
                    );
                } else {
                    $doctorName = $user->name ?? 'Doctor';
                    FirebaseService::sendToUser(
                        $appointment->patient_id,
                        '❌ Appointment Cancelled',
                        "Dr. {$doctorName} has cancelled your appointment scheduled for {$apptDate}. Refund has been initiated.",
                        [
                            'type'           => 'appointment_cancelled',
                            'appointment_id' => (string) $appointment->id,
                            'cancelled_by'   => 'doctor',
                        ]
                    );
                }
            } catch (\Exception $fcmEx) {
                \Log::warning('FCM error on appointment cancel: ' . $fcmEx->getMessage());
            }

            return $this->sendResponse(
                $refundDetails,
                'Appointment cancelled successfully'
            );

        } catch (Exception $e) {
            DB::rollBack();

            $this->logException($e, 'Appointment Cancel Error');

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calculate Refund Details based on 48h / 24h / 12h policy rules
     */
    private function calculateRefundDetails($appointment, $user)
    {
        $appointmentDateStr = $appointment->appointment_date ? $appointment->appointment_date->format('Y-m-d') : date('Y-m-d');
        $startTimeStr = '09:00:00';

        if ($appointment->start_time) {
            $startTimeStr = $appointment->start_time instanceof Carbon 
                ? $appointment->start_time->format('H:i:s')
                : Carbon::parse($appointment->start_time)->format('H:i:s');
        } elseif ($appointment->timeSlot && $appointment->timeSlot->start_time) {
            $startTimeStr = Carbon::parse($appointment->timeSlot->start_time)->format('H:i:s');
        }

        $appointmentDateTime = Carbon::parse("{$appointmentDateStr} {$startTimeStr}");
        $now = Carbon::now();

        // Calculate hours remaining until appointment
        $hoursRemaining = round($now->diffInMinutes($appointmentDateTime, false) / 60, 2);

        // Get total amount paid for this appointment
        $payment = Payment::where('appointment_id', $appointment->id)
            ->orWhereJsonContains('appointment_ids', (int)$appointment->id)
            ->first();

        $totalAmount = 0;
        if ($payment && $payment->amount > 0) {
            if (is_array($payment->appointment_ids) && count($payment->appointment_ids) > 1) {
                $totalAmount = round($payment->amount / count($payment->appointment_ids), 2);
            } else {
                $totalAmount = (float)$payment->amount;
            }
        } elseif ($appointment->doctor && $appointment->doctor->fee) {
            $totalAmount = (float)($appointment->doctor->fee->doctor_fee ?? 700);
        } else {
            $totalAmount = 700.00;
        }

        $cancelledBy = $user ? $user->role : 'patient';
        $refundPercentage = 0;
        $policyMessage = '';

        // If Doctor cancels, patient gets 100% refund always
        if ($cancelledBy === 'doctor') {
            $refundPercentage = 100;
            $policyMessage = 'Full 100% refund applicable (Cancelled by Doctor).';
        } else {
            // Patient Cancellation Rules:
            // > 48 hours => 100% refund
            // 24 to 48 hours => 50% refund
            // < 24 hours => 0% refund
            if ($hoursRemaining >= 48) {
                $refundPercentage = 100;
                $policyMessage = 'Full 100% refund applicable (Cancelled more than 48 hours before appointment).';
            } elseif ($hoursRemaining >= 24) {
                $refundPercentage = 50;
                $policyMessage = '50% refund applicable (Cancelled between 24 and 48 hours before appointment).';
            } elseif ($hoursRemaining >= 12) {
                $refundPercentage = 0;
                $policyMessage = '0% refund applicable (Cancelled between 12 and 24 hours before appointment).';
            } else {
                $refundPercentage = 0;
                $policyMessage = '0% refund applicable (Cancelled less than 12 hours before appointment).';
            }
        }

        $refundAmount = round(($totalAmount * $refundPercentage) / 100, 2);
        $deductionAmount = round($totalAmount - $refundAmount, 2);
        $deductionPercentage = 100 - $refundPercentage;

        return [
            'appointment_id'           => $appointment->id,
            'appointment_date'         => $appointmentDateStr,
            'start_time'               => $startTimeStr,
            'appointment_datetime'     => $appointmentDateTime->format('Y-m-d H:i:s'),
            'current_time'             => $now->format('Y-m-d H:i:s'),
            'hours_before_appointment' => max(0, $hoursRemaining),
            'cancelled_by'             => $cancelledBy,
            'total_amount'             => $totalAmount,
            'refund_percentage'        => $refundPercentage,
            'refund_amount'            => $refundAmount,
            'deduction_percentage'     => $deductionPercentage,
            'deduction_amount'         => $deductionAmount,
            'cancellation_policy'      => $policyMessage,
            'policy_rules'             => [
                'before_48_hours' => '100% refund',
                '24_to_48_hours'  => '50% refund',
                'under_24_hours'  => '0% refund'
            ]
        ];
    }

    public function handleAction(Request $request, $id)
    {
        try {
            $request->validate([
                'action' => 'required|in:accept,reject,complete'
            ]);

            $doctor = Auth::user();

            if ($doctor->role !== 'doctor') {
                return $this->sendError('Only doctors can perform this action', [], 403);
            }

            $appointment = Appointment::where('id', $id)
                ->where('doctor_id', $doctor->id)
                ->first();

            if (!$appointment) {
                return $this->sendError('Appointment not found', [], 404);
            }

            if ($appointment->status == 'completed') {
                return $this->sendError('Appointment already processed', [], 400);
            }

            if ($request->action === 'accept') {
                $appointment->update([
                    'status' => 'confirmed'
                ]);

                try {
                    $doctorName = $doctor->name ?? 'Your doctor';
                    $apptDate = $appointment->appointment_date ? Carbon::parse($appointment->appointment_date)->format('d M Y') : 'scheduled date';
                    $startTime = $appointment->start_time ? Carbon::parse($appointment->start_time)->format('h:i A') : '';

                    FirebaseService::sendToUser(
                        $appointment->patient_id,
                        '✅ Appointment Confirmed!',
                        "Dr. {$doctorName} has confirmed your appointment for {$apptDate} at {$startTime}.",
                        [
                            'type'           => 'appointment_status_update',
                            'status'         => 'confirmed',
                            'appointment_id' => (string) $appointment->id,
                            'doctor_name'    => (string) $doctorName,
                            'date'           => (string) $apptDate,
                            'time'           => (string) $startTime,
                        ]
                    );
                } catch (\Exception $fcmEx) {
                    \Log::warning('FCM error on appointment accept: ' . $fcmEx->getMessage());
                }
            } else if ($request->action === 'reject') {
                $appointment->update([
                    'status' => 'cancelled'
                ]);

                // Free the slot again
                DoctorTimeSlot::where('id', $appointment->time_slot_id)
                    ->update(['is_booked' => false]);

                try {
                    $doctorName = $doctor->name ?? 'Your doctor';
                    FirebaseService::sendToUser(
                        $appointment->patient_id,
                        '⚠️ Appointment Update',
                        "Dr. {$doctorName} was unable to accept your appointment request. Refund is being processed.",
                        [
                            'type'           => 'appointment_status_update',
                            'status'         => 'cancelled',
                            'appointment_id' => (string) $appointment->id,
                            'doctor_name'    => (string) $doctorName,
                        ]
                    );
                } catch (\Exception $fcmEx) {
                    \Log::warning('FCM error on appointment reject: ' . $fcmEx->getMessage());
                }
            }
            else if($request->action === 'complete')
            {
                return $this->completeAppointment($request, $id);
            }

            return $this->sendResponse($appointment, 'Appointment ' . $request->action . 'ed successfully');

        } catch (Exception $e) {

            $this->logException($e, 'Appointment Action Error');

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Dedicated API: Complete Appointment by Doctor
     * POST/PUT /api/doctor/appointments/{id}/complete
     * POST/PUT /api/appointment/{id}/complete
     * POST/PUT /api/doctor/appointments/complete (body: { "appointment_id": 12, "session_time": "10:30:00" })
     * POST/PUT /api/doctor/appointment/complete
     * POST/PUT /api/appointment/complete
     */
    public function completeAppointment(Request $request, $id = null)
    {
        try {
            $doctor = Auth::user();

            if (!$doctor || $doctor->role !== 'doctor') {
                return $this->sendError('Only doctors can perform this action', [], 403);
            }

            $appointmentId = $id ?? $request->input('appointment_id') ?? $request->input('id');

            if (!$appointmentId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Appointment ID is required',
                ], 422);
            }

            $appointment = Appointment::with(['patient', 'doctor', 'timeSlot'])
                ->where('id', $appointmentId)
                ->where('doctor_id', $doctor->id)
                ->first();

            if (!$appointment) {
                return $this->sendError('Appointment not found or unauthorized', [], 404);
            }

            // Safe parser for time inputs (handles "11:30 AM", "11:30", "11:30:00", ISO date-times, etc.)
            $parseTime = function ($val) {
                if (empty($val) || !is_string($val)) {
                    return null;
                }
                $val = trim($val);
                try {
                    return Carbon::parse($val)->format('H:i:s');
                } catch (\Exception $e) {
                    if (preg_match('/^(\d{1,2}):(\d{2})(?::(\d{2}))?/', $val, $matches)) {
                        $h = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $m = $matches[2];
                        $s = isset($matches[3]) ? $matches[3] : '00';
                        return "{$h}:{$m}:{$s}";
                    }
                    return null;
                }
            };

            // Safe parser for duration in minutes (handles 45, "45", "45 mins", "45 minutes", "00:45:00")
            $parseDuration = function ($val, $startTime = null, $endTime = null) {
                if (!empty($val)) {
                    if (is_numeric($val)) {
                        return (int) $val;
                    }
                    if (is_string($val)) {
                        $trimmed = trim($val);
                        if (preg_match('/^(\d+)\s*(?:mins?|minutes?|m)?$/i', $trimmed, $m)) {
                            return (int) $m[1];
                        }
                        if (preg_match('/^(\d{1,2}):(\d{2})(?::(\d{2}))?$/', $trimmed, $m)) {
                            $hours = (int) $m[1];
                            $mins = (int) $m[2];
                            return ($hours * 60) + $mins;
                        }
                    }
                }

                // If duration not explicitly passed, calculate from startTime and endTime
                if (!empty($startTime) && !empty($endTime)) {
                    try {
                        $start = Carbon::parse($startTime);
                        $end = Carbon::parse($endTime);
                        $diff = $start->diffInMinutes($end, false);
                        return $diff > 0 ? (int) $diff : null;
                    } catch (\Exception $e) {}
                }

                return null;
            };

            // Read session time provided by mobile app developer
            $rawSessionTime = $request->input('session_time')
                ?? $request->input('time')
                ?? $request->input('session_start_time')
                ?? $request->input('start_time');

            $parsedSessionTime = $parseTime($rawSessionTime);

            // Read end time provided by mobile app developer
            $rawEndTime = $request->input('end_time') ?? $request->input('session_end_time');
            $parsedEndTime = $parseTime($rawEndTime);

            // Final session start time to save:
            // 1. Passed by developer
            // 2. Appointment start time
            // 3. Current time
            $finalSessionTime = $parsedSessionTime
                ?? ($appointment->start_time ? $parseTime($appointment->start_time) : null)
                ?? now()->format('H:i:s');

            // Read or calculate duration in minutes
            $rawDuration = $request->input('duration')
                ?? $request->input('session_duration')
                ?? $request->input('duration_minutes')
                ?? $request->input('time_taken');

            $parsedDuration = $parseDuration($rawDuration, $finalSessionTime, $parsedEndTime);

            // If end_time was not explicitly passed, but duration was:
            if (!$parsedEndTime && $parsedDuration && $finalSessionTime) {
                try {
                    $parsedEndTime = Carbon::parse($finalSessionTime)->addMinutes($parsedDuration)->format('H:i:s');
                } catch (\Exception $e) {}
            }

            // If duration was not explicitly passed, but end_time was:
            if (!$parsedDuration && $finalSessionTime && $parsedEndTime) {
                $parsedDuration = $parseDuration(null, $finalSessionTime, $parsedEndTime);
            }

            // Ensure schema columns exist for duration and end_time (self-healing)
            static $columnsChecked = false;
            if (!$columnsChecked) {
                try {
                    if (Schema::hasTable('patient_sessions')) {
                        if (!Schema::hasColumn('patient_sessions', 'end_time')) {
                            Schema::table('patient_sessions', function ($table) {
                                $table->time('end_time')->nullable()->after('session_time');
                            });
                        }
                        if (!Schema::hasColumn('patient_sessions', 'duration')) {
                            Schema::table('patient_sessions', function ($table) {
                                $table->integer('duration')->nullable()->after('session_time')->comment('Duration in minutes');
                            });
                        }
                    }
                    if (Schema::hasTable('appointments')) {
                        if (!Schema::hasColumn('appointments', 'duration')) {
                            Schema::table('appointments', function ($table) {
                                $table->integer('duration')->nullable()->after('end_time')->comment('Duration in minutes');
                            });
                        }
                    }
                } catch (\Exception $e) {}
                $columnsChecked = true;
            }

            $hasSessionDuration = Schema::hasColumn('patient_sessions', 'duration');
            $hasSessionEndTime = Schema::hasColumn('patient_sessions', 'end_time');
            $hasApptDuration = Schema::hasColumn('appointments', 'duration');

            $wasAlreadyCompleted = ($appointment->status === 'completed');

            DB::beginTransaction();

            // 1. Update appointment status & times
            $appointmentUpdates = ['status' => 'completed'];
            if ($parsedSessionTime) {
                $appointmentUpdates['start_time'] = $parsedSessionTime;
            }
            if ($parsedEndTime) {
                $appointmentUpdates['end_time'] = $parsedEndTime;
            }
            if ($parsedDuration && $hasApptDuration) {
                $appointmentUpdates['duration'] = $parsedDuration;
            }
            $appointment->update($appointmentUpdates);

            // 2. Update patient plan subscription if first time completing
            if (!$wasAlreadyCompleted) {
                $subscription = null;
                if ($appointment->patient_plan_subscription_id) {
                    $subscription = PatientPlanSubscription::find($appointment->patient_plan_subscription_id);
                } elseif (!empty($appointment->unique_plan_id)) {
                    $subscription = PatientPlanSubscription::where('unique_plan_id', $appointment->unique_plan_id)->first();
                } else {
                    $subscription = PatientPlanSubscription::where('patient_id', $appointment->patient_id)
                        ->where('status', 'active')
                        ->latest('id')
                        ->first();
                }

                if ($subscription) {
                    $subscription->increment('used_appointments');
                    if ($subscription->remaining_appointments > 0) {
                        $subscription->decrement('remaining_appointments');
                    }
                }
            }

            // 3. Find and update or create session in patient assessment
            $assessment = PatientAssessment::where('patient_id', $appointment->patient_id)
                ->where('doctor_id', $doctor->id)
                ->where('status', 'active')
                ->latest('id')
                ->first();

            if (!$assessment) {
                $assessment = PatientAssessment::where('patient_id', $appointment->patient_id)
                    ->where('status', 'active')
                    ->latest('id')
                    ->first();
            }

            if (!$assessment) {
                $assessment = PatientAssessment::where('patient_id', $appointment->patient_id)
                    ->latest('id')
                    ->first();
            }

            $session = null;
            $completedSessionData = null;

            if ($assessment) {
                $apptDate = $appointment->appointment_date ? Carbon::parse($appointment->appointment_date)->toDateString() : now()->toDateString();

                // 1. Try to match scheduled session by appointment date
                $session = PatientSession::where('assessment_id', $assessment->id)
                    ->whereDate('session_date', $apptDate)
                    ->where('status', 'scheduled')
                    ->first();

                // 2. Try to match any scheduled session in assessment
                if (!$session) {
                    $session = PatientSession::where('assessment_id', $assessment->id)
                        ->where('status', 'scheduled')
                        ->orderBy('session_number')
                        ->first();
                }

                // 3. If was already completed, find session on this date to update time/notes
                if (!$session && $wasAlreadyCompleted) {
                    $session = PatientSession::where('assessment_id', $assessment->id)
                        ->whereDate('session_date', $apptDate)
                        ->first();
                }

                $notes = $request->notes ?? $request->session_notes ?? ($session ? $session->notes : null) ?? 'Appointment marked as completed by doctor.';

                if ($session) {
                    $sessionUpdates = [
                        'status'       => 'completed',
                        'session_date' => $apptDate,
                        'session_time' => $finalSessionTime,
                    ];
                    if ($hasSessionEndTime && $parsedEndTime) {
                        $sessionUpdates['end_time'] = $parsedEndTime;
                    }
                    if ($hasSessionDuration && $parsedDuration) {
                        $sessionUpdates['duration'] = $parsedDuration;
                    }
                    if ($request->filled('notes') || $request->filled('session_notes') || empty($session->notes)) {
                        $sessionUpdates['notes'] = $notes;
                    }
                    $session->update($sessionUpdates);
                } else {
                    $nextNum = (int) PatientSession::where('assessment_id', $assessment->id)->max('session_number') + 1;
                    $createData = [
                        'assessment_id'  => $assessment->id,
                        'doctor_id'      => $doctor->id,
                        'patient_id'     => $appointment->patient_id,
                        'session_date'   => $apptDate,
                        'session_time'   => $finalSessionTime,
                        'session_number' => $nextNum,
                        'status'         => 'completed',
                        'notes'          => $notes,
                    ];
                    if ($hasSessionEndTime && $parsedEndTime) {
                        $createData['end_time'] = $parsedEndTime;
                    }
                    if ($hasSessionDuration && $parsedDuration) {
                        $createData['duration'] = $parsedDuration;
                    }
                    $session = PatientSession::create($createData);
                }

                $completedSessionsCount = PatientSession::where('assessment_id', $assessment->id)->where('status', 'completed')->count();
                $totalSessionsCount     = PatientSession::where('assessment_id', $assessment->id)->count();

                $assessment->update([
                    'completed_sessions' => $completedSessionsCount,
                    'total_sessions'     => max($totalSessionsCount, (int) $assessment->total_sessions),
                ]);

                $nextScheduled = PatientSession::where('assessment_id', $assessment->id)
                    ->where('status', 'scheduled')
                    ->orderBy('session_number')
                    ->first();
                if ($nextScheduled) {
                    $assessment->update(['next_session_date' => $nextScheduled->session_date]);
                }

                $completedSessionData = [
                    'session_id'       => $session->id,
                    'session_number'   => $session->session_number,
                    'session_date'     => Carbon::parse($session->session_date)->format('d M Y'),
                    'session_time'     => $session->session_time ? Carbon::parse($session->session_time)->format('h:i A') : null,
                    'end_time'         => !empty($session->end_time) ? Carbon::parse($session->end_time)->format('h:i A') : ($parsedEndTime ? Carbon::parse($parsedEndTime)->format('h:i A') : null),
                    'duration'         => !empty($session->duration) ? "{$session->duration} mins" : ($parsedDuration ? "{$parsedDuration} mins" : null),
                    'duration_minutes' => $session->duration ?? $parsedDuration,
                ];
            }

            DB::commit();

            // Send FCM Notification to Patient
            if (!$wasAlreadyCompleted) {
                try {
                    $doctorName = $doctor->name ?? 'Your doctor';
                    FirebaseService::sendToUser(
                        $appointment->patient_id,
                        '🌟 Session Completed!',
                        "Your session with Dr. {$doctorName} is complete. Tap to view your notes & leave a review.",
                        [
                            'type'           => 'appointment_completed',
                            'appointment_id' => (string) $appointment->id,
                            'doctor_name'    => (string) $doctorName,
                        ]
                    );
                } catch (\Exception $fcmEx) {
                    \Log::warning('FCM error on appointment complete: ' . $fcmEx->getMessage());
                }
            }

            $msg = $wasAlreadyCompleted
                ? 'Appointment is already marked as completed (session time & duration updated)'
                : 'Appointment marked as completed successfully!';

            return $this->sendResponse([
                'id'                 => $appointment->id,
                'status'             => 'completed',
                'doctor_id'          => $appointment->doctor_id,
                'patient_id'         => $appointment->patient_id,
                'patient_name'       => optional($appointment->patient)->name ?? $appointment->patient_name,
                'appointment_date'   => Carbon::parse($appointment->appointment_date)->format('d M Y'),
                'start_time'         => $appointment->start_time ? Carbon::parse($appointment->start_time)->format('h:i A') : null,
                'end_time'           => $appointment->end_time ? Carbon::parse($appointment->end_time)->format('h:i A') : null,
                'duration'           => $parsedDuration ? "{$parsedDuration} mins" : (!empty($appointment->duration) ? "{$appointment->duration} mins" : null),
                'duration_minutes'   => $parsedDuration ?? $appointment->duration,
                'session_time'       => $finalSessionTime ? Carbon::parse($finalSessionTime)->format('h:i A') : null,
                'session_time_raw'   => $finalSessionTime,
                'assessment_id'      => $assessment ? $assessment->id : null,
                'completed_session'  => $completedSessionData,
                'appointment'        => [
                    'id'               => $appointment->id,
                    'status'           => 'completed',
                    'appointment_date' => Carbon::parse($appointment->appointment_date)->format('d M Y'),
                    'start_time'       => $appointment->start_time ? Carbon::parse($appointment->start_time)->format('h:i A') : null,
                    'end_time'         => $appointment->end_time ? Carbon::parse($appointment->end_time)->format('h:i A') : null,
                    'duration'         => $parsedDuration ? "{$parsedDuration} mins" : null,
                    'duration_minutes' => $parsedDuration,
                ],
                'session'            => $session ? [
                    'id'               => $session->id,
                    'session_number'   => $session->session_number,
                    'session_date'     => Carbon::parse($session->session_date)->format('d M Y'),
                    'session_time'     => $session->session_time ? Carbon::parse($session->session_time)->format('h:i A') : null,
                    'session_time_raw' => $session->session_time,
                    'end_time'         => !empty($session->end_time) ? Carbon::parse($session->end_time)->format('h:i A') : ($parsedEndTime ? Carbon::parse($parsedEndTime)->format('h:i A') : null),
                    'duration'         => !empty($session->duration) ? "{$session->duration} mins" : ($parsedDuration ? "{$parsedDuration} mins" : null),
                    'duration_minutes' => $session->duration ?? $parsedDuration,
                    'status'           => $session->status,
                    'notes'            => $session->notes,
                ] : null,
                'assessment'         => $assessment ? [
                    'id'                 => $assessment->id,
                    'completed_sessions' => $assessment->completed_sessions,
                    'total_sessions'     => $assessment->total_sessions,
                    'remaining_sessions' => max(0, ((int) $assessment->total_sessions) - ((int) $assessment->completed_sessions)),
                ] : null,
            ], $msg);

        } catch (Exception $e) {
            DB::rollBack();
            $this->logException($e, 'Complete Appointment Error');
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    // public function getDoctorWallet($doctor_id)
    // {
    //     try {
    //         // ✅ Get wallet or create if not exists
    //         $wallet = DoctorWallet::firstOrCreate(
    //             ['doctor_id' => $doctor_id],
    //             ['balance' => 0, 'currency' => 'INR']
    //         );

    //         $payments = Payment::with(['patient', 'appointment'])
    //             ->where('doctor_id', $doctor_id)
    //             ->orderBy('created_at', 'desc')
    //             ->get();

    //         return $this->sendResponse([
    //             'balance' => $wallet->balance,
    //             'currency' => $wallet->currency,
    //             'payments' => $payments
    //         ], 'Wallet fetched successfully');

    //     } catch (\Exception $e) {
    //         $this->logException($e, 'Get Doctor Wallet Error');
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Failed to fetch wallet',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    // public function getDoctorWallet(Request $request, $doctor_id)
    // {
    //     try {

    //         $wallet = DoctorWallet::firstOrCreate(
    //             ['doctor_id' => $doctor_id],
    //             ['balance' => 0, 'currency' => 'INR']
    //         );

    //         $payments = Payment::with([
    //                 'patient:id,name,email,phone',
    //                 'appointment:id,appointment_date,start_time,end_time,status'
    //             ])
    //             ->where('doctor_id', $doctor_id);

    //         // Filter by patient
    //         if ($request->filled('patient_id')) {
    //             $payments->where('patient_id', $request->patient_id);
    //         }

    //         // Filter by payment date range
    //         if ($request->filled('start_date')) {
    //             $payments->whereDate('created_at', '>=', $request->start_date);
    //         }

    //         if ($request->filled('end_date')) {
    //             $payments->whereDate('created_at', '<=', $request->end_date);
    //         }

    //         $payments = $payments
    //             ->orderBy('created_at', 'desc')
    //             ->get();

    //         $payments->transform(function ($payment) {
    //             return [
    //                 'id' => $payment->id,
    //                 'amount' => $payment->amount,
    //                 'currency' => $payment->currency,
    //                 'status' => $payment->status,
    //                 'created_at' => $payment->created_at->toDateTimeString(),
    //                 'patient' => $payment->patient ? [
    //                     'id' => $payment->patient->id,
    //                     'name' => $payment->patient->name,
    //                     'email' => $payment->patient->email,
    //                     'phone' => $payment->patient->phone
    //                 ] : null,
    //                 'appointment' => $payment->appointment ? [
    //                     'id' => $payment->appointment->id,
    //                     'date' => $payment->appointment->appointment_date,
    //                     'start_time' => $payment->appointment->start_time,
    //                     'end_time' => $payment->appointment->end_time,
    //                     'status' => $payment->appointment->status
    //                 ] : null
    //             ];
    //         });

    //         return $this->sendResponse([
    //             'balance' => $wallet->balance,
    //             'currency' => $wallet->currency,
    //             'total_transactions' => $payments->count(),
    //             'transactions' => $payments
    //         ], 'Wallet fetched successfully');

    //     } catch (\Exception $e) {

    //         $this->logException($e, 'Get Doctor Wallet Error');

    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Failed to fetch wallet',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function getDoctorWallet(Request $request, $doctor_id)
    {
        try {

            $doctor = User::with('fee')->findOrFail($doctor_id);

            $doctorFee = AppointmentFee::where('doctor_id', $doctor_id)
                ->value('doctor_fee') ?? 0;

            // Completed appointments
            $completedAppointments = Appointment::where('doctor_id', $doctor_id)
                ->where('status', 'completed');

            // Total completed appointments
            $completedCount = (clone $completedAppointments)->count();

            // Total earnings
            $totalAmount = $completedCount * $doctorFee;

            // Paid appointments
            $paidAppointmentsCount = Appointment::where('doctor_id', $doctor_id)
                                    ->where('status', 'completed')
                                    ->where('doctor_payment_status', 'paid')
                                    ->count();

            // Paid amount
            $paidAmount = $paidAppointmentsCount * $doctorFee;

            // Remaining amount
            $remainingAmount = max(0, $totalAmount - $paidAmount);

            // Unpaid appointments
            $unpaidCount = Appointment::where('doctor_id', $doctor_id)
                            ->where('doctor_payment_status', '!=', 'paid')
                            ->count();

            // Appointment History
            $appointments = Appointment::with([
                    'patient:id,name,email,phone',
                    'timeSlot:id,start_time,end_time'
                ])
                ->where('doctor_id', $doctor_id)
                ->when($request->filled('payment_status'), function ($q) use ($request) {
                    $q->where('doctor_payment_status', $request->payment_status);
                })
                ->latest('appointment_date')
                ->paginate(20);

            $appointments->getCollection()->transform(function ($appointment) use ($doctorFee) {

                return [
                    'appointment_id' => $appointment->id,
                    'appointment_date' => $appointment->appointment_date,
                    'payment_status' => $appointment->doctor_payment_status,
                    'doctor_fee' => $doctorFee,

                    

                    'patient' => [
                        'id' => optional($appointment->patient)->id,
                        'name' => optional($appointment->patient)->name,
                        'email' => optional($appointment->patient)->email,
                        'phone' => optional($appointment->patient)->phone,
                    ],

                    'time_slot' => [
                        'start_time' => optional($appointment->timeSlot)->start_time,
                        'end_time' => optional($appointment->timeSlot)->end_time,
                    ],
                ];
            });

            return $this->sendResponse([
                'doctor' => [
                    'id' => $doctor->id,
                    'name' => $doctor->name,
                    'fee' => $doctorFee,
                ],

                'balance' => $remainingAmount,
                'currency' => 'INR',
                'transactions' => $appointments,
                'total_transactions' => $appointments->total(),
                'summary' => [
                    'completed_appointments' => $completedCount,
                    'paid_appointments' => $paidAppointmentsCount,
                    'unpaid_appointments' => $unpaidCount,
                    'total_amount' => $totalAmount,
                    'paid_amount' => $paidAmount,
                    'remaining_amount' => $remainingAmount,
                ],

                'appointments' => $appointments

            ], 'Doctor wallet fetched successfully');

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function reschedule(Request $request, $id)
    {
        try {

            $request->validate([
                'new_time_slot_id' => 'required|exists:doctor_time_slots,id',
                'reason' => 'nullable|string|max:500'
            ]);

            $doctor = Auth::user();

            $appointment = Appointment::with('timeSlot')
                ->where('id', $id)
                ->where('doctor_id', $doctor->id)
                ->first();

            if (!$appointment) {
                return $this->sendError('Appointment not found', [], 404);
            }

            if ($appointment->status === 'cancelled') {
                return $this->sendError(
                    'Cancelled appointment cannot be rescheduled',
                    [],
                    400
                );
            }

            if ($appointment->status === 'completed') {
                return $this->sendError(
                    'Completed appointment cannot be rescheduled',
                    [],
                    400
                );
            }

            if ($appointment->time_slot_id == $request->new_time_slot_id) {
                return $this->sendError(
                    'Please select a different slot',
                    [],
                    400
                );
            }

            DB::beginTransaction();

            $newSlot = DoctorTimeSlot::with('availabilityDate')
                ->where('id', $request->new_time_slot_id)
                ->where('user_id', $doctor->id)
                ->lockForUpdate()
                ->first();

            if (!$newSlot) {
                DB::rollBack();
                return $this->sendError('Invalid slot selected', [], 404);
            }

            if ($newSlot->is_booked) {
                DB::rollBack();
                return $this->sendError(
                    'Selected slot is already booked',
                    [],
                    400
                );
            }

            // Store reschedule history
            AppointmentReschedule::create([
                'appointment_id' => $appointment->id,

                'old_date' => $appointment->appointment_date,
                'old_start_time' => $appointment->start_time,
                'old_end_time' => $appointment->end_time,

                'new_date' => $newSlot->availabilityDate->available_date,
                'new_start_time' => $newSlot->start_time,
                'new_end_time' => $newSlot->end_time,

                'rescheduled_by' => 'doctor',
                'reason' => $request->reason
            ]);

            // Free old slot
            if ($appointment->timeSlot) {
                $appointment->timeSlot->update([
                    'is_booked' => false
                ]);
            }

            // Update appointment
            $appointment->update([
                'time_slot_id' => $newSlot->id,
                'appointment_date' => $newSlot->availabilityDate->available_date,
                'start_time' => $newSlot->start_time,
                'end_time' => $newSlot->end_time,
                'status' => 'confirmed',
                'is_rescheduled' => true
            ]);

            // Book new slot
            $newSlot->update([
                'is_booked' => true
            ]);

            DB::commit();

            // Send FCM Notification on reschedule to patient
            try {
                $doctorName = $doctor->name ?? 'Your doctor';
                $newDate = $newSlot->availabilityDate ? Carbon::parse($newSlot->availabilityDate->available_date)->format('d M Y') : 'new date';
                $newTime = $newSlot->start_time ? Carbon::parse($newSlot->start_time)->format('h:i A') : '';
                FirebaseService::sendToUser(
                    $appointment->patient_id,
                    '🕒 Appointment Rescheduled',
                    "Dr. {$doctorName} has rescheduled your appointment to {$newDate} at {$newTime}.",
                    [
                        'type'           => 'appointment_rescheduled',
                        'appointment_id' => (string) $appointment->id,
                        'new_date'       => (string) $newDate,
                        'new_time'       => (string) $newTime,
                        'doctor_name'    => (string) $doctorName,
                    ]
                );
            } catch (\Exception $fcmEx) {
                \Log::warning('FCM error on appointment reschedule: ' . $fcmEx->getMessage());
            }

            return $this->sendResponse(
                $appointment->fresh(),
                'Appointment rescheduled successfully'
            );

        } catch (\Exception $e) {

            DB::rollBack();

            $this->logException($e, 'Appointment Reschedule Error');

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function doctorUpcomingAppointments()
    {
        $doctor = Auth::user();

        $appointments = Appointment::with(['patient', 'patient.address', 'timeSlot'])
            ->where('doctor_id', $doctor->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('appointment_date', '>=', Carbon::today())
            ->orderBy('appointment_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        $formatted = $this->formatAppointments($appointments);

        return $this->sendResponse(
            $formatted,
            'Upcoming appointments fetched successfully'
        );
    }

    public function doctorCompletedAppointments()
    {
        $doctor = Auth::user();

        $appointments = Appointment::with(['patient', 'patient.address', 'timeSlot'])
            ->where('doctor_id', $doctor->id)
            ->where('status', 'completed')
            ->latest()
            ->get();

        $formatted = $this->formatAppointments($appointments);

        return $this->sendResponse(
            $formatted,
            'Completed appointments fetched successfully'
        );
    }

    public function doctorShiftedAppointments()
    {
        $doctor = Auth::user();

        $appointments = Appointment::with(['patient', 'patient.address', 'timeSlot'])
            ->where('doctor_id', $doctor->id)
            ->where('is_rescheduled', true)
            ->whereHas('reschedules')
            ->latest()
            ->get();

        $formatted = $this->formatAppointments($appointments);

        return $this->sendResponse(
            $formatted,
            'Shifted appointments fetched successfully'
        );
    }

    public function patientUpcomingAppointments()
    {
        $patient = Auth::user();

        $appointments = Appointment::with([
            'doctor.profile.specializationdata',
            'doctor.fee',
            'timeSlot.availabilityDate',
            'patient',
            'patient.address',
            'plan',
            'subscription.plan'
        ])
        ->where('patient_id', $patient->id)
        ->whereIn('status', ['pending', 'confirmed'])
        ->whereDate('appointment_date', '>=', Carbon::today())
        ->orderBy('appointment_date', 'asc')
        ->orderBy('start_time', 'asc')
        ->get();

        $formatted = $this->formatAppointments($appointments);

        return $this->sendResponse(
            $formatted,
            'Upcoming appointments fetched successfully'
        );
    }

    public function patientCompletedAppointments()
    {
        $patient = Auth::user();

        $appointments = Appointment::with([
            'doctor.profile.specializationdata',
            'doctor.fee',
            'timeSlot.availabilityDate',
            'patient',
            'patient.address',
            'plan',
            'subscription.plan',
            'review'
        ])
        ->where('patient_id', $patient->id)
        ->where('status', 'completed')
        ->orderBy('appointment_date', 'desc')
        ->orderBy('start_time', 'desc')
        ->get();

        $formatted = $this->formatAppointments($appointments);

        return $this->sendResponse(
            $formatted,
            'Completed appointments fetched successfully'
        );
    }

    public function patientShiftedAppointments()
    {
        $patient = Auth::user();

        $appointments = Appointment::with([
            'doctor.profile.specializationdata',
            'doctor.fee',
            'timeSlot.availabilityDate',
            'patient',
            'patient.address',
            'plan',
            'subscription.plan',
            'reschedules'
        ])
        ->where('patient_id', $patient->id)
        ->where('is_rescheduled', true)
        ->whereHas('reschedules')
        ->latest()
        ->get();

        $formatted = $this->formatAppointments($appointments);

        return $this->sendResponse(
            $formatted,
            'Shifted appointments fetched successfully'
        );
    }

    public function doctorCancelledAppointments()
    {
        $doctor = Auth::user();

        $appointments = Appointment::with([
            'patient',
            'patient.address',
            'timeSlot.availabilityDate',
            'plan',
            'subscription.plan',
            'cancellation.reason'
        ])
        ->where('doctor_id', $doctor->id)
        ->where('status', 'cancelled')
        ->latest()
        ->get();

        $formatted = $this->formatAppointments($appointments);

        return $this->sendResponse(
            $formatted,
            'Cancelled appointments fetched successfully'
        );
    }

    public function patientCancelledAppointments()
    {
        $patient = Auth::user();

        $appointments = Appointment::with([
            'doctor.profile.specializationdata',
            'doctor.fee',
            'timeSlot.availabilityDate',
            'patient',
            'patient.address',
            'plan',
            'subscription.plan',
            'cancellation.reason'
        ])
        ->where('patient_id', $patient->id)
        ->where('status', 'cancelled')
        ->latest()
        ->get();

        $formatted = $this->formatAppointments($appointments);

        return $this->sendResponse(
            $formatted,
            'Cancelled appointments fetched successfully'
        );
    }

    /**
     * Helper to format appointments with package details:
     * - total_appointments / total_package_appointments (Total appointments in package)
     * - completed_appointments (Completed appointments in package)
     * - remaining_appointments (Remaining appointments in package)
     * - session_number / current_session (Current session number 1, 2, 3...)
     * - package_name / plan_name
     */
    private function formatAppointments($appointments)
    {
        if (!$appointments || $appointments->isEmpty()) {
            return $appointments;
        }

        $subscriptionIds = $appointments->pluck('patient_plan_subscription_id')->filter()->unique()->values();
        $uniquePlanIds   = $appointments->pluck('unique_plan_id')->filter()->unique()->values();
        $patientIds      = $appointments->pluck('patient_id')->filter()->unique()->values();
        $doctorIds       = $appointments->pluck('doctor_id')->filter()->unique()->values();
        $planIds         = $appointments->pluck('patient_plan_id')->filter()->unique()->values();
        $transactionIds  = $appointments->pluck('transaction_id')->filter()->unique()->values();

        // 1. Preload subscriptions
        $subsById = PatientPlanSubscription::with('plan')
            ->whereIn('id', $subscriptionIds)
            ->get()
            ->keyBy('id');

        $subsByUniqueId = PatientPlanSubscription::with('plan')
            ->whereIn('unique_plan_id', $uniquePlanIds)
            ->get()
            ->keyBy('unique_plan_id');

        // 2. Preload plans
        $plansById = PatientPlan::whereIn('id', $planIds)->get()->keyBy('id');

        // 3. Preload completed appointments counts strictly for linked subscriptions or unique plan IDs
        $completedBySubId = Appointment::whereIn('patient_plan_subscription_id', $subscriptionIds)
            ->where('status', 'completed')
            ->selectRaw('patient_plan_subscription_id, count(*) as count')
            ->groupBy('patient_plan_subscription_id')
            ->pluck('count', 'patient_plan_subscription_id');

        $completedByUniqueId = Appointment::whereIn('unique_plan_id', $uniquePlanIds)
            ->where('status', 'completed')
            ->selectRaw('unique_plan_id, count(*) as count')
            ->groupBy('unique_plan_id')
            ->pluck('count', 'unique_plan_id');

        $completedByTxnId = Appointment::whereIn('transaction_id', $transactionIds)
            ->where('status', 'completed')
            ->selectRaw('transaction_id, count(*) as count')
            ->groupBy('transaction_id')
            ->pluck('count', 'transaction_id');

        // 4. Preload grouped appointments for calculating chronological session_number
        $apptsBySubId = Appointment::whereIn('patient_plan_subscription_id', $subscriptionIds)
            ->orderBy('appointment_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('patient_plan_subscription_id');

        $apptsByUniqueId = Appointment::whereIn('unique_plan_id', $uniquePlanIds)
            ->orderBy('appointment_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('unique_plan_id');

        $transactionGroups = $appointments->groupBy('transaction_id');

        return $appointments->values()->map(function ($appointment, $index) use (
            $subsById,
            $subsByUniqueId,
            $plansById,
            $completedBySubId,
            $completedByUniqueId,
            $completedByTxnId,
            $apptsBySubId,
            $apptsByUniqueId,
            $transactionGroups
        ) {
            // Find subscription
            $sub = null;
            if ($appointment->patient_plan_subscription_id && isset($subsById[$appointment->patient_plan_subscription_id])) {
                $sub = $subsById[$appointment->patient_plan_subscription_id];
            } elseif ($appointment->unique_plan_id && isset($subsByUniqueId[$appointment->unique_plan_id])) {
                $sub = $subsByUniqueId[$appointment->unique_plan_id];
            }

            // Find plan
            $plan = ($sub && $sub->plan) 
                ? $sub->plan 
                : (isset($plansById[$appointment->patient_plan_id]) ? $plansById[$appointment->patient_plan_id] : null);

            // 1. Total appointments in package
            if ($sub && $sub->package_appointments > 0) {
                $totalPackageAppointments = (int) $sub->package_appointments;
            } elseif ($plan && $plan->total_appointments > 0) {
                $totalPackageAppointments = (int) $plan->total_appointments;
            } elseif ($sub && optional($sub->plan)->total_appointments > 0) {
                $totalPackageAppointments = (int) $sub->plan->total_appointments;
            } elseif ($appointment->patient_plan_subscription_id && isset($apptsBySubId[$appointment->patient_plan_subscription_id])) {
                $totalPackageAppointments = max(1, $apptsBySubId[$appointment->patient_plan_subscription_id]->count());
            } elseif ($appointment->unique_plan_id && isset($apptsByUniqueId[$appointment->unique_plan_id])) {
                $totalPackageAppointments = max(1, $apptsByUniqueId[$appointment->unique_plan_id]->count());
            } elseif ($appointment->transaction_id && isset($transactionGroups[$appointment->transaction_id])) {
                $totalPackageAppointments = max(1, $transactionGroups[$appointment->transaction_id]->count());
            } else {
                $totalPackageAppointments = 1;
            }

            // 2. Completed appointments count (strictly completed appointments in this package/subscription)
            $completedCount = 0;
            if ($appointment->patient_plan_subscription_id) {
                $completedCount = (int) ($completedBySubId[$appointment->patient_plan_subscription_id] ?? 0);
            } elseif ($appointment->unique_plan_id) {
                $completedCount = (int) ($completedByUniqueId[$appointment->unique_plan_id] ?? 0);
            } elseif ($sub) {
                $completedCount = (int) ($completedBySubId[$sub->id] ?? ($completedByUniqueId[$sub->unique_plan_id] ?? 0));
            } elseif ($appointment->transaction_id && isset($completedByTxnId[$appointment->transaction_id])) {
                $completedCount = (int) $completedByTxnId[$appointment->transaction_id];
            } else {
                $completedCount = ($appointment->status === 'completed') ? 1 : 0;
            }

            // Ensure completed count doesn't exceed total package appointments
            if ($totalPackageAppointments > 0 && $completedCount > $totalPackageAppointments) {
                $completedCount = $totalPackageAppointments;
            }

            // 3. Remaining appointments count
            $remainingCount = max(0, $totalPackageAppointments - $completedCount);

            // 4. Session Number (chronological order in package/booking)
            $sessionNumber = 1;
            if ($appointment->patient_plan_subscription_id && isset($apptsBySubId[$appointment->patient_plan_subscription_id])) {
                $subAppts = $apptsBySubId[$appointment->patient_plan_subscription_id]->values();
                foreach ($subAppts as $sIdx => $sAppt) {
                    if ($sAppt->id == $appointment->id) {
                        $sessionNumber = $sIdx + 1;
                        break;
                    }
                }
            } elseif ($appointment->unique_plan_id && isset($apptsByUniqueId[$appointment->unique_plan_id])) {
                $subAppts = $apptsByUniqueId[$appointment->unique_plan_id]->values();
                foreach ($subAppts as $sIdx => $sAppt) {
                    if ($sAppt->id == $appointment->id) {
                        $sessionNumber = $sIdx + 1;
                        break;
                    }
                }
            } elseif ($appointment->transaction_id && isset($transactionGroups[$appointment->transaction_id])) {
                $group = $transactionGroups[$appointment->transaction_id]->values();
                foreach ($group as $gIdx => $gAppt) {
                    if ($gAppt->id == $appointment->id) {
                        $sessionNumber = $gIdx + 1;
                        break;
                    }
                }
            } else {
                $sessionNumber = $index + 1;
            }

            // Package name
            $packageName = $plan ? $plan->name : (($sub && $sub->plan) ? $sub->plan->name : 'Standard Package');
            $appointmentNumber = $index + 1;

            $arr = $appointment->toArray();
            $arr['package_name']                  = $packageName;
            $arr['plan_name']                     = $packageName;
            $arr['appointment_number']            = $appointmentNumber;
            $arr['number']                        = $appointmentNumber;
            $arr['session_number']                = $sessionNumber;
            $arr['current_session']               = $sessionNumber;
            $arr['session_index']                 = $sessionNumber;

            // Package & Session tracking parameters requested by user:
            $arr['total_appointments']            = $totalPackageAppointments;
            $arr['total_package_appointments']    = $totalPackageAppointments;
            $arr['package_appointments']          = $totalPackageAppointments;
            $arr['total_appointments_in_package'] = $totalPackageAppointments;
            $arr['total_appointment']             = $totalPackageAppointments;

            $arr['completed_appointments']        = $completedCount;
            $arr['completed_appointment']         = $completedCount;
            $arr['used_appointments']             = $completedCount;

            $arr['remaining_appointments']        = $remainingCount;
            $arr['remaining_appointment']         = $remainingCount;

            return $arr;
        });
    }




    public function requestAppointmentTransfer(Request $request)
    {
        try {

            $request->validate([
                'from_date' => 'required|date',
                'to_date' => 'required|date|after_or_equal:from_date',
                'reason' => 'required|string|max:1000',
            ]);

            $doctorId = Auth::id();

            $appointmentsCount = Appointment::where(
                    'doctor_id',
                    $doctorId
                )
                ->whereBetween('appointment_date', [
                    $request->from_date,
                    $request->to_date
                ])
                ->whereIn('status', [
                    'pending',
                    'approved',
                    'confirmed'
                ])
                ->count();

            if ($appointmentsCount == 0) {
                return $this->sendError(
                    'No appointments found in selected date range.'
                );
            }

            $alreadyRequested = AppointmentTransferRequest::where(
                    'doctor_id',
                    $doctorId
                )
                ->where('status', 'pending')
                ->where(function ($q) use ($request) {

                    $q->whereBetween('from_date', [
                            $request->from_date,
                            $request->to_date
                        ])
                    ->orWhereBetween('to_date', [
                            $request->from_date,
                            $request->to_date
                        ]);
                })
                ->exists();

            if ($alreadyRequested) {
                return $this->sendError(
                    'A transfer request already exists for this date range.'
                );
            }

            $transferRequest = AppointmentTransferRequest::create([
                'doctor_id' => $doctorId,
                'from_date' => $request->from_date,
                'to_date' => $request->to_date,
                'reason' => $request->reason,
                'status' => 'pending',
            ]);

            return $this->sendResponse([
                'request_id' => $transferRequest->id,
                'affected_appointments' => $appointmentsCount,
                'status' => $transferRequest->status,
            ], 'Transfer request submitted successfully.');

        } catch (\Exception $e) {

            return $this->sendError($e->getMessage());
        }
    }

    public function myTransferRequests()
    {
        try {

            $requests = AppointmentTransferRequest::with([
                'admin'
            ])
            ->where('doctor_id', Auth::id())
            ->latest()
            ->get();

            return $this->sendResponse(
                $requests,
                'Transfer requests fetched successfully.'
            );

        } catch (\Exception $e) {

            return $this->sendError($e->getMessage());
        }
    }


   public function transferRequestDetail($id)
    {
        try {

            $requestData = AppointmentTransferRequest::with([
                'doctor',
                'admin',
                'transfers.newDoctor',
                'transfers.appointment'
            ])
            ->where('doctor_id', Auth::id())
            ->findOrFail($id);

            $appointments = Appointment::with([
                'doctor',
                'timeSlot'
            ])
            ->where('doctor_id', $requestData->doctor_id)
            ->whereBetween('appointment_date', [
                $requestData->from_date,
                $requestData->to_date
            ])
            ->get();

            $requestData->affected_appointments = $appointments;

            return $this->sendResponse(
                $requestData,
                'Transfer request details fetched successfully.'
            );

        } catch (\Exception $e) {

            return $this->sendError($e->getMessage());
        }
    }

   public function cancelTransferRequest($id)
    {
        try {

            $requestData = AppointmentTransferRequest::where(
                'doctor_id',
                Auth::id()
            )
            ->findOrFail($id);

            if ($requestData->status !== 'pending') {

                return $this->sendError(
                    'Only pending requests can be cancelled.'
                );
            }

            $requestData->delete();

            return $this->sendResponse(
                [],
                'Transfer request cancelled successfully.'
            );

        } catch (\Exception $e) {

            return $this->sendError($e->getMessage());
        }
    }
}