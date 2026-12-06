<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\LeadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalesLeadController extends Controller
{
    public function dashboard(Request $request)
    {
        LeadService::ensureTablesExist();
        $user = Auth::user();

        $query = Lead::where('sales_user_id', $user->id)->latest('id');

        if ($request->filled('status') && array_key_exists($request->status, Lead::STATUSES)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('patient_name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('hospital_name', 'like', "%{$s}%")
                  ->orWhere('lead_code', 'like', "%{$s}%");
            });
        }

        $leads = $query->paginate(20)->withQueryString();

        $stats = [
            'today'     => Lead::where('sales_user_id', $user->id)->whereDate('created_at', today())->count(),
            'total'     => Lead::where('sales_user_id', $user->id)->count(),
            'converted' => Lead::where('sales_user_id', $user->id)->where('status', 'converted')->count(),
        ];

        return view('sales.dashboard', compact('user', 'leads', 'stats'));
    }

    public function store(Request $request)
    {
        LeadService::ensureTablesExist();
        $user = Auth::user();

        $validated = $request->validate([
            'patient_name'         => 'required|string|max:191',
            'phone'                => 'required|string|max:25',
            'age_gender'           => 'nullable|string|max:50',
            'hospital_name'        => 'required|string|max:191',
            'referred_doctor_name' => 'nullable|string|max:191',
            'condition_symptom'    => 'nullable|string|max:255',
            'service_required'     => 'nullable|string|max:191',
            'urgency'              => 'nullable|in:normal,urgent',
            'pincode'              => 'nullable|string|max:15',
            'city'                 => 'nullable|string|max:100',
            'state'                => 'nullable|string|max:100',
            'address'              => 'nullable|string|max:500',
            'remark'               => 'nullable|string|max:1000',
        ]);

        $lead = Lead::create([
            'lead_code'            => LeadService::generateLeadCode(),
            'patient_name'         => $validated['patient_name'],
            'phone'                => $validated['phone'],
            'age_gender'           => $validated['age_gender'] ?? null,
            'hospital_name'        => $validated['hospital_name'],
            'referred_doctor_name' => $validated['referred_doctor_name'] ?? null,
            'condition_symptom'    => $validated['condition_symptom'] ?? null,
            'service_required'     => ($validated['service_required'] ?? null) ?: 'Home Physiotherapy',
            'urgency'              => ($validated['urgency'] ?? null) ?: 'normal',
            'pincode'              => $validated['pincode'] ?? null,
            'city'                 => $validated['city'] ?? null,
            'state'                => $validated['state'] ?? null,
            'address'              => $validated['address'] ?? null,
            'source'               => 'sales_pwa',
            'sales_user_id'        => $user->id,
            'status'               => 'new',
            'latest_remark'        => $validated['remark'] ?: "Submitted from {$validated['hospital_name']} by {$user->name}",
        ]);

        LeadService::addFollowup(
            $lead,
            $user->id,
            'new',
            $validated['remark'] ?: "Lead submitted from {$validated['hospital_name']}."
        );

        return redirect()->route('sales.dashboard')->with('success', "Lead {$lead->lead_code} submitted successfully!");
    }
}
