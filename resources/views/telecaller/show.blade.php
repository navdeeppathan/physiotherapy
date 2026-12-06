<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lead->lead_code }} - Telecaller Follow-up</title>
    @include('partials.pwa-head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #F1F5F9; margin: 0; }
        .tc-topbar { background: linear-gradient(135deg, #0F1E3A 0%, #0D679B 100%); color: #fff; padding: 14px 20px; }
    </style>
</head>
<body>
    <header class="tc-topbar d-flex justify-content-between align-items-center">
        <div>
            <div style="font-size: 16px; font-weight: 800;">{{ $lead->lead_code }} &mdash; {{ $lead->patient_name }}</div>
            <div style="font-size: 12px; color: #CBD5E1;">Hospital: {{ $lead->hospital_name ?: 'N/A' }} &middot; Sales Rep: {{ $lead->salesUser->name ?? 'Direct' }}</div>
        </div>
        <a href="{{ route('telecaller.dashboard') }}" class="btn btn-sm btn-light rounded-3 fw-semibold">&larr; Back to Queue</a>
    </header>

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Patient Details</h5>
                        <div class="d-flex gap-2">
                            <a href="tel:{{ $lead->phone }}" class="btn btn-sm btn-success rounded-3">Call {{ $lead->phone }}</a>
                            <a href="https://wa.me/91{{ preg_replace('/\D+/', '', $lead->phone) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-3">WhatsApp</a>
                        </div>
                    </div>
                    <div class="row g-2 small">
                        <div class="col-6"><strong>Age / Gender:</strong> {{ $lead->age_gender ?: '—' }}</div>
                        <div class="col-6"><strong>Referred Doctor:</strong> {{ $lead->referred_doctor_name ?: '—' }}</div>
                        <div class="col-6"><strong>Condition:</strong> {{ $lead->condition_symptom ?: '—' }}</div>
                        <div class="col-6"><strong>Service:</strong> {{ $lead->service_required }}</div>
                        <div class="col-12"><strong>Address:</strong> {{ trim(($lead->address ? $lead->address . ', ' : '') . ($lead->city ? $lead->city . ', ' : '') . ($lead->state ?? '') . ($lead->pincode ? ' - ' . $lead->pincode : ''), ', ') ?: '—' }}</div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3">Call &amp; Remark History</h5>
                    @forelse($lead->followups as $f)
                        <div class="border-start border-3 border-primary ps-3 pb-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold small">{{ $f->user->name ?? 'System' }}</span>
                                <span class="text-muted" style="font-size: 11.5px;">{{ $f->created_at->format('d M Y, h:i A') }}</span>
                            </div>
                            <span class="badge bg-light text-dark border mt-1">{{ \App\Models\Lead::STATUSES[$f->new_status] ?? $f->new_status }}</span>
                            @if($f->next_followup_at)
                                <span class="text-primary small ms-2">Next: {{ $f->next_followup_at->format('d M, h:i A') }}</span>
                            @endif
                            <div class="mt-1 small text-secondary">{{ $f->remark }}</div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No follow-ups logged yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h6 class="fw-bold mb-3">Log Call Remark &amp; Follow-up</h6>
                    <form action="{{ route('telecaller.leads.followup', $lead->id) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Status *</label>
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
                            <label class="form-label small fw-semibold">Call Remark *</label>
                            <textarea name="remark" rows="3" class="form-control form-control-sm rounded-3" placeholder="What did the patient say?" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm rounded-3 w-100 fw-semibold">Save Follow-up Remark</button>
                    </form>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h6 class="fw-bold mb-3">Book Appointment (Convert Lead)</h6>
                    @if($lead->status === 'converted' && $lead->appointment)
                        <div class="alert alert-success small mb-0 rounded-3">
                            <strong>Already Converted!</strong><br>
                            Appointment #{{ $lead->appointment->id }} with Dr. {{ $lead->appointment->doctor->name ?? '' }} on {{ $lead->appointment->appointment_date }} ({{ $lead->appointment->start_time }}).
                        </div>
                    @else
                        <form action="{{ route('telecaller.leads.convert', $lead->id) }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Select Doctor *</label>
                                <select name="doctor_id" id="tc_doctor_id" class="form-select form-select-sm rounded-3" required>
                                    <option value="">-- Choose Doctor --</option>
                                    @foreach($doctors as $doc)
                                        <option value="{{ $doc->id }}">Dr. {{ $doc->name }} (Fee: &#8377;{{ $doc->fee->doctor_fee ?? 0 }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Appointment Date *</label>
                                <input type="date" id="tc_appt_date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm rounded-3" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Available Slot *</label>
                                <select name="time_slot_id" id="tc_slot_id" class="form-select form-select-sm rounded-3" required>
                                    <option value="">-- Select Doctor &amp; Date --</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Problem / Notes</label>
                                <textarea name="problem_description" rows="2" class="form-control form-control-sm rounded-3">{{ $lead->condition_symptom }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-success btn-sm rounded-3 w-100 fw-semibold">Book Appointment &amp; Convert</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function () {
        const docSel = document.getElementById('tc_doctor_id');
        const dateInp = document.getElementById('tc_appt_date');
        const slotSel = document.getElementById('tc_slot_id');
        if (!docSel || !dateInp || !slotSel) return;

        function loadSlots() {
            if (!docSel.value || !dateInp.value) return;
            slotSel.innerHTML = '<option value="">Loading...</option>';
            fetch("{{ route('telecaller.doctor.slots') }}?doctor_id=" + encodeURIComponent(docSel.value) + "&date=" + encodeURIComponent(dateInp.value))
                .then(r => r.json())
                .then(res => {
                    const slots = res.data || [];
                    if (!slots.length) { slotSel.innerHTML = '<option value="">No free slots on this date</option>'; return; }
                    slotSel.innerHTML = '<option value="">-- Select Slot --</option>';
                    slots.forEach(s => {
                        const o = document.createElement('option');
                        o.value = s.id;
                        o.textContent = `${s.start_time} - ${s.end_time}`;
                        slotSel.appendChild(o);
                    });
                });
        }
        docSel.addEventListener('change', loadSlots);
        dateInp.addEventListener('change', loadSlots);
    })();
    </script>
    @include('partials.pwa-install-script')
</body>
</html>
