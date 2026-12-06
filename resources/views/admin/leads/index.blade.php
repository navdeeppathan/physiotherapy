@extends('admin.layouts.admin')

@section('content')
@php
    $statusColors = [
        'new'            => 'bg-primary',
        'contacted'      => 'bg-info text-dark',
        'follow_up'      => 'bg-warning text-dark',
        'interested'     => 'bg-indigo text-white',
        'converted'      => 'bg-success',
        'not_interested' => 'bg-secondary',
        'lost'           => 'bg-danger',
    ];
@endphp
<div style="font-family: 'Inter', 'Poppins', sans-serif; padding-bottom: 40px;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 style="font-size: 22px; font-weight: 700; color: #0F172A; margin: 0 0 3px;">Leads CRM</h1>
            <p style="font-size: 13px; color: #64748B; margin: 0;">Track leads from Sales Reps, assign to Telecallers, follow up, and convert to Appointments.</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLeadModal"
                style="border-radius: 10px; font-weight: 600; background: #2563EB; border: none; padding: 10px 18px;">
            + Add Lead
        </button>
    </div>

    {{-- Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small fw-semibold">Total Leads</div>
                <div class="fs-3 fw-bold text-dark">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small fw-semibold">New Leads</div>
                <div class="fs-3 fw-bold text-primary">{{ $stats['new'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small fw-semibold">Active Follow-ups (Today: {{ $stats['today_calls'] }})</div>
                <div class="fs-3 fw-bold text-warning">{{ $stats['follow_up'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small fw-semibold">Converted to Appointments</div>
                <div class="fs-3 fw-bold text-success">{{ $stats['converted'] }}</div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm rounded-3" placeholder="Search code, patient, phone, hospital...">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm rounded-3">
                        <option value="">All Statuses</option>
                        @foreach(\App\Models\Lead::STATUSES as $k => $label)
                            <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sales_user_id" class="form-select form-select-sm rounded-3">
                        <option value="">All Sales Reps</option>
                        @foreach($salesReps as $rep)
                            <option value="{{ $rep->id }}" {{ (string)request('sales_user_id') === (string)$rep->id ? 'selected' : '' }}>{{ $rep->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="assigned_to" class="form-select form-select-sm rounded-3">
                        <option value="">All Telecallers</option>
                        <option value="unassigned" {{ request('assigned_to') === 'unassigned' ? 'selected' : '' }}>Unassigned</option>
                        @foreach($telecallers as $tc)
                            <option value="{{ $tc->id }}" {{ (string)request('assigned_to') === (string)$tc->id ? 'selected' : '' }}>{{ $tc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm rounded-3 px-3">Filter</button>
                    <a href="{{ route('admin.leads.index') }}" class="btn btn-light btn-sm rounded-3 border">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Leads Table --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Lead</th>
                        <th>Patient &amp; Contact</th>
                        <th>Hospital / Ref. Doctor</th>
                        <th>Sales Rep</th>
                        <th>Assigned Telecaller</th>
                        <th>Status &amp; Next Call</th>
                        <th>Latest Remark</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr>
                            <td class="ps-4">
                                <a href="{{ route('admin.leads.show', $lead->id) }}" class="fw-bold text-decoration-none">{{ $lead->lead_code }}</a>
                                <div class="text-muted" style="font-size:11px;">{{ $lead->created_at->format('d M, h:i A') }}</div>
                                @if($lead->urgency === 'urgent')
                                    <span class="badge bg-danger" style="font-size:10px;">Urgent</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $lead->patient_name }}</div>
                                <div class="text-muted small">{{ $lead->phone }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $lead->hospital_name ?: '—' }}</div>
                                <div class="text-muted small">{{ $lead->referred_doctor_name ? 'Ref: ' . $lead->referred_doctor_name : $lead->service_required }}</div>
                            </td>
                            <td>{{ $lead->salesUser->name ?? ucfirst(str_replace('_', ' ', $lead->source)) }}</td>
                            <td>
                                <form action="{{ route('admin.leads.assign', $lead->id) }}" method="POST">
                                    @csrf
                                    <select name="assigned_to" class="form-select form-select-sm rounded-3" onchange="this.form.submit()" style="min-width: 135px; font-size: 12px;">
                                        <option value="">-- Unassigned --</option>
                                        @foreach($telecallers as $tc)
                                            <option value="{{ $tc->id }}" {{ $lead->assigned_to == $tc->id ? 'selected' : '' }}>{{ $tc->name }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>
                                <span class="badge rounded-pill {{ $statusColors[$lead->status] ?? 'bg-secondary' }}" style="{{ $lead->status === 'interested' ? 'background:#6366F1;' : '' }}">
                                    {{ \App\Models\Lead::STATUSES[$lead->status] ?? ucfirst($lead->status) }}
                                </span>
                                @if($lead->next_followup_at)
                                    <div class="text-muted mt-1" style="font-size:11px;">Next: {{ $lead->next_followup_at->format('d M, h:i A') }}</div>
                                @endif
                                @if($lead->appointment_id)
                                    <div class="text-success fw-semibold mt-1" style="font-size:11px;">Appt #{{ $lead->appointment_id }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 180px;" title="{{ $lead->latest_remark }}">
                                    {{ $lead->latest_remark ?: '—' }}
                                </div>
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('admin.leads.show', $lead->id) }}" class="btn btn-sm btn-primary rounded-3">Open / Book</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-5 text-muted">No leads found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leads->hasPages())
            <div class="p-3 border-top">{{ $leads->links() }}</div>
        @endif
    </div>
</div>

{{-- Add Lead Modal --}}
<div class="modal fade" id="addLeadModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Add New Lead</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.leads.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Patient Name *</label>
                            <input type="text" name="patient_name" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Phone *</label>
                            <input type="text" name="phone" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Assign Telecaller</label>
                            <select name="assigned_to" class="form-select rounded-3">
                                <option value="">-- Unassigned --</option>
                                @foreach($telecallers as $tc)
                                    <option value="{{ $tc->id }}">{{ $tc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Hospital Name</label>
                            <input type="text" name="hospital_name" class="form-control rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Referred Doctor</label>
                            <input type="text" name="referred_doctor_name" class="form-control rounded-3">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Service Required</label>
                            <input type="text" name="service_required" value="Home Physiotherapy" class="form-control rounded-3">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Condition / Symptom</label>
                            <input type="text" name="condition_symptom" class="form-control rounded-3" placeholder="e.g. Post-TKR rehab, Back pain">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Urgency</label>
                            <select name="urgency" class="form-select rounded-3">
                                <option value="normal">Normal</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Initial Remark</label>
                            <textarea name="remark" rows="2" class="form-control rounded-3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3">Save Lead</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
