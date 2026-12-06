<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AppointmentFee;
use App\Models\DoctorTimeSlot;
use App\Models\Lead;
use App\Models\LeadFollowup;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LeadService
{
    public static function ensureTablesExist(): void
    {
        try {
            DB::statement("ALTER TABLE `users` MODIFY `role` VARCHAR(30) NOT NULL DEFAULT 'patient'");
        } catch (\Throwable $e) {
            // Ignore if already varchar
        }

        if (!Schema::hasColumn('users', 'assigned_hospital')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('assigned_hospital')->nullable()->after('role');
            });
        }

        if (!Schema::hasTable('leads')) {
            Schema::create('leads', function (Blueprint $table) {
                $table->id();
                $table->string('lead_code')->unique();
                $table->string('patient_name');
                $table->string('phone', 25);
                $table->string('alt_phone', 25)->nullable();
                $table->string('age_gender', 50)->nullable();
                $table->text('address')->nullable();
                $table->string('pincode', 15)->nullable();
                $table->string('city', 100)->nullable();
                $table->string('state', 100)->nullable();
                $table->string('hospital_name')->nullable();
                $table->string('referred_doctor_name')->nullable();
                $table->string('condition_symptom')->nullable();
                $table->string('service_required')->default('Home Physiotherapy');
                $table->enum('urgency', ['normal', 'urgent'])->default('normal');
                $table->enum('source', ['sales_pwa', 'telecaller', 'admin', 'website_enquiry'])->default('sales_pwa');
                $table->unsignedBigInteger('sales_user_id')->nullable();
                $table->unsignedBigInteger('assigned_to')->nullable();
                $table->enum('status', ['new', 'contacted', 'follow_up', 'interested', 'converted', 'not_interested', 'lost'])->default('new');
                $table->dateTime('next_followup_at')->nullable();
                $table->text('latest_remark')->nullable();
                $table->unsignedBigInteger('appointment_id')->nullable();
                $table->timestamp('converted_at')->nullable();
                $table->timestamps();

                $table->index('phone');
                $table->index('status');
                $table->index('sales_user_id');
                $table->index('assigned_to');
                $table->index('next_followup_at');
            });
        }

        if (!Schema::hasTable('lead_followups')) {
            Schema::create('lead_followups', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->constrained('leads')->onDelete('cascade');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('old_status', 30)->nullable();
                $table->string('new_status', 30)->nullable();
                $table->text('remark');
                $table->dateTime('next_followup_at')->nullable();
                $table->timestamps();
                $table->index('lead_id');
            });
        }
    }

    public static function generateLeadCode(): string
    {
        $next = (Lead::max('id') ?? 0) + 1001;
        return 'LD-' . $next;
    }

    public static function addFollowup(
        Lead $lead,
        int $userId,
        string $newStatus,
        string $remark,
        ?string $nextFollowupAt = null
    ): LeadFollowup {
        $oldStatus = $lead->status;

        $followup = LeadFollowup::create([
            'lead_id'          => $lead->id,
            'user_id'          => $userId,
            'old_status'       => $oldStatus,
            'new_status'       => $newStatus,
            'remark'           => $remark,
            'next_followup_at' => $nextFollowupAt ?: null,
        ]);

        $lead->update([
            'status'           => $newStatus,
            'latest_remark'    => $remark,
            'next_followup_at' => $nextFollowupAt ?: null,
        ]);

        return $followup;
    }

    public static function convertToAppointment(
        Lead $lead,
        int $doctorId,
        int $timeSlotId,
        ?string $problemDescription,
        int $actorUserId
    ): Appointment {
        return DB::transaction(function () use ($lead, $doctorId, $timeSlotId, $problemDescription, $actorUserId) {
            $doctor = User::where('role', 'doctor')->findOrFail($doctorId);

            $slot = DoctorTimeSlot::with('availabilityDate')
                ->where('id', $timeSlotId)
                ->where('user_id', $doctor->id)
                ->lockForUpdate()
                ->first();

            if (!$slot || !$slot->availabilityDate) {
                throw new \RuntimeException('Invalid doctor time slot selected.');
            }
            if ($slot->is_booked) {
                throw new \RuntimeException('Selected time slot is already booked. Please choose another slot.');
            }

            // Find or create patient user by phone
            $cleanPhone = preg_replace('/\D+/', '', $lead->phone);
            $patient = User::where('phone', $lead->phone)
                ->when($cleanPhone, fn($q) => $q->orWhere('phone', $cleanPhone))
                ->first();

            if (!$patient) {
                $generatedEmail = 'patient_' . ($cleanPhone ?: time()) . '_' . Str::lower(Str::random(4)) . '@physiopii.in';
                $patient = User::create([
                    'role'     => 'patient',
                    'name'     => $lead->patient_name,
                    'email'    => $generatedEmail,
                    'phone'    => $lead->phone,
                    'password' => Hash::make(Str::random(12)),
                    'status'   => 'active',
                    'address'  => $lead->address,
                    'city'     => $lead->city,
                    'state'    => $lead->state,
                    'pincode'  => $lead->pincode,
                ]);
            }

            $doctorFee = AppointmentFee::where('doctor_id', $doctor->id)->value('doctor_fee') ?? 0;

            $appointment = Appointment::create([
                'doctor_id'           => $doctor->id,
                'patient_id'          => $patient->id,
                'time_slot_id'        => $slot->id,
                'appointment_date'    => $slot->availabilityDate->available_date,
                'start_time'          => $slot->start_time,
                'end_time'            => $slot->end_time,
                'status'              => 'confirmed',
                'booking_for'         => 'self',
                'patient_name'        => $lead->patient_name,
                'patient_age'         => $patient->dob ? Carbon::parse($patient->dob)->age : null,
                'patient_gender'      => $patient->gender,
                'problem_description' => $problemDescription ?: ($lead->condition_symptom ?: $lead->service_required),
                'doctor_fee'          => $doctorFee,
                'booked_by'           => 'admin',
            ]);

            $slot->update(['is_booked' => true]);

            $oldStatus = $lead->status;
            $note = "Converted to Appointment #{$appointment->id} with Dr. {$doctor->name} on {$slot->availabilityDate->available_date} ({$slot->start_time} - {$slot->end_time}).";

            LeadFollowup::create([
                'lead_id'    => $lead->id,
                'user_id'    => $actorUserId,
                'old_status' => $oldStatus,
                'new_status' => 'converted',
                'remark'     => $note,
            ]);

            $lead->update([
                'status'           => 'converted',
                'appointment_id'   => $appointment->id,
                'converted_at'     => now(),
                'latest_remark'    => $note,
                'next_followup_at' => null,
            ]);

            try {
                FirebaseService::sendToUser(
                    $doctor->id,
                    'New Appointment Booked!',
                    "Patient {$lead->patient_name} has an appointment on {$slot->availabilityDate->available_date} ({$slot->start_time}).",
                    [
                        'type'           => 'new_appointment_booked',
                        'appointment_id' => (string) $appointment->id,
                        'patient_name'   => (string) $lead->patient_name,
                    ]
                );
            } catch (\Throwable $e) {
                Log::warning('Lead conversion FCM error: ' . $e->getMessage());
            }

            return $appointment;
        });
    }
}
