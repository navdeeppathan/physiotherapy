@extends('admin.layouts.admin')

@section('content')
<div style="font-family: 'Inter', 'Poppins', sans-serif; padding-bottom: 40px;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 style="font-size: 22px; font-weight: 700; color: #0F172A; margin: 0 0 3px;">
                {{ $lead->lead_code }} &mdash; {{ $lead->patient_name }}
            </h1>
            <p style="font-size: 13px; color: #64748B; margin: 0;">
                Source: {{ $lead->salesUser->name ?? ucfirst(str_replace('_', ' ', $lead->source)) }}
                &middot; Hospital: {{ $lead->hospital_name ?: 'N/A' }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.leads.index') }}" class="btn btn-light border rounded-3">&larr; All Leads</a>
            <form action="{{ route('admin.leads.destroy', $lead->id) }}" method="POST" onsubmit="return confirm('Delete this lead?');">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger rounded-3">Delete Lead</button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Column: Details & Follow-up Timeline --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3">Patient &amp; Hospital Details</h5>
                <div class="row g-3" style="font-size: 13.5px;">
                    <div class="col-6"><strong>Phone:</strong> <a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a></div>
                    <div class="col-6"><strong>Age / Gender:</strong> {{ $lead->age_gender ?: '—' }}</div>
                    <div class="col-6"><strong>Hospital:</strong> {{ $lead->hospital_name ?: '—' }}</div>
                    <div class="col-6"><strong>Referred Doctor:</strong> {{ $lead->referred_doctor_name ?: '—' }}</div>
                    <div class="col-6"><strong>Service:</strong> {{ $lead->service_required }}</div>
                    <div class="col-6"><strong>Condition:</strong> {{ $lead->condition_symptom ?: '—' }}</div>
                    <div class="col-12"><strong>Location:</strong> {{ trim(($lead->address ? $lead->address . ', ' : '') . ($lead->city ? $lead->city . ', ' : '') . ($lead->state ?? '') . ($lead->pincode ? ' - ' . $lead->pincode : ''), ', ') ?: '—' }}</div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Follow-up &amp; Remark History</h5>
                @forelse($lead->followups as $f)
                    <div class="border-start border-3 border-primary ps-3 pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold small text-dark">{{ $f->user->name ?? 'System' }}</span>
                            <span class="text-muted" style="font-size: 11.5px;">{{ $f->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <div class="small mt-1">
                            <span class="badge bg-light text-dark border">{{ \App\Models\Lead::STATUSES[$f->new_status] ?? $f->new_status }}</span>
                            @if($f->next_followup_at)
                                <span class="text-primary ms-2" style="font-size: 11.5px;">Next Call: {{ $f->next_followup_at->format('d M, h:i A') }}</span>
                            @endif
                        </div>
                        <div class="mt-1 text-secondary" style="font-size: 13px;">{{ $f->remark }}</div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No follow-ups recorded yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Right Column: Assign, Add Remark, Convert to Appointment --}}
        <div class="col-lg-5">
            {{-- Assign Telecaller --}}
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold mb-2">Assign to Telecaller</h6>
                <form action="{{ route('admin.leads.assign', $lead->id) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <select name="assigned_to" class="form-select form-select-sm rounded-3">
                        <option value="">-- Unassigned --</option>
                        @foreach($telecallers as $tc)
                            <option value="{{ $tc->id }}" {{ $lead->assigned_to == $tc->id ? 'selected' : '' }}>{{ $tc->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-dark rounded-3 px-3">Assign</button>
                </form>
            </div>

            {{-- Add Follow-up / Remark --}}
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold mb-3">Update Status &amp; Add Remark</h6>
                <form action="{{ route('admin.leads.followup', $lead->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select form-select-sm rounded-3" required>
                            @foreach(\App\Models\Lead::STATUSES as $k => $label)
                                <option value="{{ $k }}" {{ $lead->status === $k ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Next Follow-up Date &amp; Time</label>
                        <input type="datetime-local" name="next_followup_at" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Remark *</label>
                        <textarea name="remark" rows="2" class="form-control form-control-sm rounded-3" placeholder="Call summary, patient response..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm rounded-3 w-100 fw-semibold">Save Remark</button>
                </form>
            </div>

            {{-- Convert to Appointment --}}
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold mb-3">Convert Lead to Appointment</h6>
                @if($lead->status === 'converted' && $lead->appointment)
                    <div class="alert alert-success mb-0 rounded-3 small">
                        <strong>Converted!</strong><br>
                        Appointment #{{ $lead->appointment->id }} with Dr. {{ $lead->appointment->doctor->name ?? '' }}<br>
                        Date: {{ $lead->appointment->appointment_date }} ({{ $lead->appointment->start_time }} - {{ $lead->appointment->end_time }})
                    </div>
                @else
                    <form action="{{ route('admin.leads.convert', $lead->id) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Select Doctor *</label>
                            <select name="doctor_id" id="lead_doctor_id" class="form-select form-select-sm rounded-3" required>
                                <option value="">-- Choose Doctor --</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}">Dr. {{ $doc->name }} (Fee: &#8377;{{ $doc->fee->doctor_fee ?? 0 }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Appointment Date *</label>
                            <input type="date" id="lead_appt_date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm rounded-3" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Available Time Slot *</label>
                            <select name="time_slot_id" id="lead_slot_id" class="form-select form-select-sm rounded-3" required>
                                <option value="">-- Select Doctor &amp; Date first --</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Problem / Notes</label>
                            <textarea name="problem_description" rows="2" class="form-control form-control-sm rounded-3">{{ $lead->condition_symptom }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm rounded-3 w-100 fw-semibold">
                            Book Appointment &amp; Convert Lead
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const docSel = document.getElementById('lead_doctor_id');
    const dateInp = document.getElementById('lead_appt_date');
    const slotSel = document.getElementById('lead_slot_id');
    if (!docSel || !dateInp || !slotSel) return;

    function loadSlots() {
        const docId = docSel.value;
        const dt = dateInp.value;
        if (!docId || !dt) return;
        slotSel.innerHTML = '<option value="">Loading slots...</option>';
        fetch("{{ route('admin.doctor.slots') }}?doctor_id=" + encodeURIComponent(docId) + "&date=" + encodeURIComponent(dt))
            .then(r => r.json())
            .then(res => {
                const slots = res.data || [];
                if (slots.length === 0) {
                    slotSel.innerHTML = '<option value="">No available slots on this date</option>';
                    return;
                }
                slotSel.innerHTML = '<option value="">-- Select Slot --</option>';
                slots.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.id;
                    opt.textContent = `${s.start_time} - ${s.end_time}`;
                    slotSel.appendChild(opt);
                });
            })
            .catch(() => {
                slotSel.innerHTML = '<option value="">Error loading slots</option>';
            });
    }

    docSel.addEventListener('change', loadSlots);
    dateInp.addEventListener('change', loadSlots);
})();
</script>
@endsection
