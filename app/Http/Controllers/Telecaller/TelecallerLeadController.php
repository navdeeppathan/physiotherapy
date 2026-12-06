<?php

namespace App\Http\Controllers\Telecaller;

use App\Http\Controllers\Controller;
use App\Models\DoctorTimeSlot;
use App\Models\Lead;
use App\Models\User;
use App\Services\LeadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TelecallerLeadController extends Controller
{
    public function dashboard(Request $request)
    {
        LeadService::ensureTablesExist();
        $user = Auth::user();

        $tab = $request->input('tab', 'queue');
        $query = Lead::with(['salesUser', 'assignedTelecaller', 'appointment'])->latest('id');

        if ($user->role === 'telecaller') {
            $query->where(function ($q) use ($user) {
                $q->where('assigned_to', $user->id)
                  ->orWhereNull('assigned_to');
            });
        }

        if ($tab === 'today') {
            $query->whereDate('next_followup_at', today())->where('status', '!=', 'converted');
        } elseif ($tab === 'new') {
            $query->where('status', 'new');
        } elseif ($tab === 'converted') {
            $query->where('status', 'converted');
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('lead_code', 'like', "%{$s}%")
                  ->orWhere('patient_name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('hospital_name', 'like', "%{$s}%");
            });
        }

        $leads = $query->paginate(20)->withQueryString();

        $baseScope = Lead::query();
        if ($user->role === 'telecaller') {
            $baseScope->where(fn($q) => $q->where('assigned_to', $user->id)->orWhereNull('assigned_to'));
        }

        $stats = [
            'today'     => (clone $baseScope)->whereDate('next_followup_at', today())->where('status', '!=', 'converted')->count(),
            'new'       => (clone $baseScope)->where('status', 'new')->count(),
            'followup'  => (clone $baseScope)->whereIn('status', ['contacted', 'follow_up', 'interested'])->count(),
            'converted' => (clone $baseScope)->where('status', 'converted')->count(),
        ];

        return view('telecaller.dashboard', compact('user', 'leads', 'stats', 'tab'));
    }

    public function show($id)
    {
        LeadService::ensureTablesExist();
        $lead = Lead::with(['salesUser', 'assignedTelecaller', 'appointment.doctor', 'followups.user'])->findOrFail($id);
        $doctors = User::where('role', 'doctor')->where('status', 'active')->with('fee')->orderBy('name')->get();

        return view('telecaller.show', compact('lead', 'doctors'));
    }

    public function addFollowup(Request $request, $id)
    {
        $request->validate([
            'status'           => 'required|in:' . implode(',', array_keys(Lead::STATUSES)),
            'remark'           => 'required|string|max:1500',
            'next_followup_at' => 'nullable|date',
        ]);

        $lead = Lead::findOrFail($id);
        if (!$lead->assigned_to && Auth::user()->role === 'telecaller') {
            $lead->update(['assigned_to' => Auth::id()]);
        }

        LeadService::addFollowup($lead, Auth::id(), $request->status, $request->remark, $request->next_followup_at);

        return back()->with('success', 'Follow-up & remark saved.');
    }

    public function convertToAppointment(Request $request, $id)
    {
        $request->validate([
            'doctor_id'           => 'required|exists:users,id',
            'time_slot_id'        => 'required|exists:doctor_time_slots,id',
            'problem_description' => 'nullable|string|max:1000',
        ]);

        $lead = Lead::findOrFail($id);
        if ($lead->status === 'converted' && $lead->appointment_id) {
            return back()->with('error', 'This lead is already converted to Appointment #' . $lead->appointment_id);
        }

        if (!$lead->assigned_to && Auth::user()->role === 'telecaller') {
            $lead->update(['assigned_to' => Auth::id()]);
        }

        try {
            $appointment = LeadService::convertToAppointment(
                $lead,
                (int) $request->doctor_id,
                (int) $request->time_slot_id,
                $request->problem_description,
                Auth::id()
            );

            return back()->with('success', "Appointment #{$appointment->id} booked & lead converted!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function getSlots(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'date'      => 'required|date',
        ]);

        $slots = DoctorTimeSlot::where('user_id', $request->doctor_id)
            ->whereHas('availabilityDate', fn($q) => $q->whereDate('available_date', $request->date))
            ->where('is_booked', false)
            ->orderBy('start_time')
            ->get();

        return response()->json(['status' => true, 'data' => $slots]);
    }
}
