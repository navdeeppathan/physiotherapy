<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\User;
use App\Services\LeadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLeadController extends Controller
{
    public function index(Request $request)
    {
        LeadService::ensureTablesExist();

        $query = Lead::with(['salesUser', 'assignedTelecaller', 'appointment'])->latest('id');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('lead_code', 'like', "%{$s}%")
                  ->orWhere('patient_name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('hospital_name', 'like', "%{$s}%")
                  ->orWhere('referred_doctor_name', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status') && array_key_exists($request->status, Lead::STATUSES)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('sales_user_id')) {
            $query->where('sales_user_id', $request->sales_user_id);
        }

        if ($request->filled('assigned_to')) {
            if ($request->assigned_to === 'unassigned') {
                $query->whereNull('assigned_to');
            } else {
                $query->where('assigned_to', $request->assigned_to);
            }
        }

        if ($request->filled('hospital')) {
            $query->where('hospital_name', 'like', '%' . trim($request->hospital) . '%');
        }

        $leads = $query->paginate(20)->withQueryString();

        $stats = [
            'total'       => Lead::count(),
            'new'         => Lead::where('status', 'new')->count(),
            'follow_up'   => Lead::whereIn('status', ['contacted', 'follow_up', 'interested'])->count(),
            'converted'   => Lead::where('status', 'converted')->count(),
            'today_calls' => Lead::whereDate('next_followup_at', today())->where('status', '!=', 'converted')->count(),
        ];

        $salesReps   = User::where('role', 'sales')->orderBy('name')->get(['id', 'name', 'assigned_hospital']);
        $telecallers = User::where('role', 'telecaller')->where('status', 'active')->orderBy('name')->get(['id', 'name']);

        return view('admin.leads.index', compact('leads', 'stats', 'salesReps', 'telecallers'));
    }

    public function store(Request $request)
    {
        LeadService::ensureTablesExist();

        $validated = $request->validate([
            'patient_name'         => 'required|string|max:191',
            'phone'                => 'required|string|max:25',
            'alt_phone'            => 'nullable|string|max:25',
            'age_gender'           => 'nullable|string|max:50',
            'hospital_name'        => 'nullable|string|max:191',
            'referred_doctor_name' => 'nullable|string|max:191',
            'condition_symptom'    => 'nullable|string|max:255',
            'service_required'     => 'nullable|string|max:191',
            'urgency'              => 'nullable|in:normal,urgent',
            'pincode'              => 'nullable|string|max:15',
            'city'                 => 'nullable|string|max:100',
            'state'                => 'nullable|string|max:100',
            'address'              => 'nullable|string|max:500',
            'assigned_to'          => 'nullable|exists:users,id',
            'remark'               => 'nullable|string|max:1000',
        ]);

        $lead = Lead::create([
            'lead_code'            => LeadService::generateLeadCode(),
            'patient_name'         => $validated['patient_name'],
            'phone'                => $validated['phone'],
            'alt_phone'            => $validated['alt_phone'] ?? null,
            'age_gender'           => $validated['age_gender'] ?? null,
            'hospital_name'        => $validated['hospital_name'] ?? null,
            'referred_doctor_name' => $validated['referred_doctor_name'] ?? null,
            'condition_symptom'    => $validated['condition_symptom'] ?? null,
            'service_required'     => ($validated['service_required'] ?? null) ?: 'Home Physiotherapy',
            'urgency'              => ($validated['urgency'] ?? null) ?: 'normal',
            'pincode'              => $validated['pincode'] ?? null,
            'city'                 => $validated['city'] ?? null,
            'state'                => $validated['state'] ?? null,
            'address'              => $validated['address'] ?? null,
            'source'               => 'admin',
            'assigned_to'          => $validated['assigned_to'] ?? null,
            'status'               => 'new',
            'latest_remark'        => $validated['remark'] ?? 'Lead added by Admin',
        ]);

        LeadService::addFollowup($lead, Auth::id(), 'new', $validated['remark'] ?: 'Lead created by Admin.');

        return redirect()->route('admin.leads.show', $lead->id)->with('success', "Lead {$lead->lead_code} created.");
    }

    public function show($id)
    {
        LeadService::ensureTablesExist();
        $lead = Lead::with(['salesUser', 'assignedTelecaller', 'appointment.doctor', 'followups.user'])->findOrFail($id);
        $telecallers = User::where('role', 'telecaller')->where('status', 'active')->orderBy('name')->get(['id', 'name']);
        $doctors = User::where('role', 'doctor')->where('status', 'active')->with('fee')->orderBy('name')->get();

        return view('admin.leads.show', compact('lead', 'telecallers', 'doctors'));
    }

    public function assign(Request $request, $id)
    {
        $request->validate([
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $lead = Lead::findOrFail($id);
        $lead->update(['assigned_to' => $request->assigned_to ?: null]);

        $assigneeName = $request->assigned_to ? (User::find($request->assigned_to)->name ?? 'Telecaller') : 'Unassigned';
        LeadService::addFollowup($lead, Auth::id(), $lead->status, "Lead assigned to: {$assigneeName}");

        return back()->with('success', "Lead assigned to {$assigneeName}.");
    }

    public function addFollowup(Request $request, $id)
    {
        $request->validate([
            'status'           => 'required|in:' . implode(',', array_keys(Lead::STATUSES)),
            'remark'           => 'required|string|max:1500',
            'next_followup_at' => 'nullable|date',
        ]);

        $lead = Lead::findOrFail($id);
        LeadService::addFollowup($lead, Auth::id(), $request->status, $request->remark, $request->next_followup_at);

        return back()->with('success', 'Follow-up & remark updated.');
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

        try {
            $appointment = LeadService::convertToAppointment(
                $lead,
                (int) $request->doctor_id,
                (int) $request->time_slot_id,
                $request->problem_description,
                Auth::id()
            );

            return back()->with('success', "Lead converted! Appointment #{$appointment->id} booked successfully.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        Lead::findOrFail($id)->delete();
        return redirect()->route('admin.leads.index')->with('success', 'Lead deleted.');
    }
}
