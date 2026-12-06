<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>PhysioPii Sales PWA</title>
    @include('partials.pwa-head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #F1F5F9; margin: 0; padding-bottom: 84px; }
        .pwa-topbar {
            background: linear-gradient(135deg, #0F1E3A 0%, #1E3A8A 100%);
            color: #fff; padding: 14px 16px; position: sticky; top: 0; z-index: 100;
            box-shadow: 0 4px 14px rgba(15, 30, 58, 0.2);
        }
        .stat-pill { background: #fff; border-radius: 14px; padding: 12px; text-align: center; box-shadow: 0 2px 8px rgba(15,23,42,0.05); }
        .lead-card {
            background: #fff; border-radius: 14px; padding: 14px 16px; margin-bottom: 12px;
            border: 1px solid #E2E8F0; box-shadow: 0 2px 6px rgba(15,23,42,0.03);
        }
        .fab-add {
            position: fixed; bottom: 18px; left: 50%; transform: translateX(-50%);
            z-index: 200; background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            color: #fff; border: none; border-radius: 50px; padding: 13px 28px;
            font-size: 15px; font-weight: 700; box-shadow: 0 8px 22px rgba(37, 99, 235, 0.4);
        }
    </style>
</head>
<body>
    <header class="pwa-topbar d-flex justify-content-between align-items-center">
        <div>
            <div style="font-size: 16px; font-weight: 800; letter-spacing: -0.2px;">PhysioPii Sales</div>
            <div style="font-size: 11.5px; color: #CBD5E1;">
                {{ $user->name }} @if($user->assigned_hospital) &middot; {{ $user->assigned_hospital }} @endif
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($user->role === 'admin')
                <a href="{{ route('admin.leads.index') }}" class="btn btn-sm btn-light rounded-3 fw-semibold" style="font-size: 11.5px;">Admin</a>
            @endif
            <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light rounded-3" style="font-size: 11.5px;">Logout</button>
            </form>
        </div>
    </header>

    <div class="container py-3" style="max-width: 680px;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 small">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger rounded-3 small"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        {{-- Stats --}}
        <div class="row g-2 mb-3">
            <div class="col-4">
                <div class="stat-pill">
                    <div class="text-muted" style="font-size: 11px; font-weight: 600;">Today</div>
                    <div class="fs-4 fw-bold text-primary">{{ $stats['today'] }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-pill">
                    <div class="text-muted" style="font-size: 11px; font-weight: 600;">My Total</div>
                    <div class="fs-4 fw-bold text-dark">{{ $stats['total'] }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-pill">
                    <div class="text-muted" style="font-size: 11px; font-weight: 600;">Converted</div>
                    <div class="fs-4 fw-bold text-success">{{ $stats['converted'] }}</div>
                </div>
            </div>
        </div>

        {{-- Search & Filter --}}
        <form method="GET" class="d-flex gap-2 mb-3">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm rounded-3" placeholder="Search patient, phone, hospital...">
            <select name="status" class="form-select form-select-sm rounded-3" style="max-width: 130px;" onchange="this.form.submit()">
                <option value="">All Status</option>
                @foreach(\App\Models\Lead::STATUSES as $k => $label)
                    <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </form>

        {{-- My Leads List --}}
        @forelse($leads as $lead)
            @php
                $badgeMap = [
                    'new' => 'bg-primary', 'contacted' => 'bg-info text-dark', 'follow_up' => 'bg-warning text-dark',
                    'interested' => 'bg-primary', 'converted' => 'bg-success', 'not_interested' => 'bg-secondary', 'lost' => 'bg-danger'
                ];
            @endphp
            <div class="lead-card">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <div>
                        <span class="fw-bold text-dark" style="font-size: 15px;">{{ $lead->patient_name }}</span>
                        <span class="text-muted ms-1" style="font-size: 11.5px;">({{ $lead->lead_code }})</span>
                    </div>
                    <span class="badge rounded-pill {{ $badgeMap[$lead->status] ?? 'bg-secondary' }}">
                        {{ \App\Models\Lead::STATUSES[$lead->status] ?? ucfirst($lead->status) }}
                    </span>
                </div>
                <div class="text-muted small mb-1">
                    <strong>{{ $lead->phone }}</strong> &middot; {{ $lead->hospital_name ?: 'Hospital N/A' }}
                    @if($lead->referred_doctor_name) &middot; Ref: {{ $lead->referred_doctor_name }} @endif
                </div>
                @if($lead->condition_symptom)
                    <div class="small text-secondary mb-1">{{ $lead->condition_symptom }} ({{ $lead->service_required }})</div>
                @endif
                @if($lead->latest_remark)
                    <div class="p-2 rounded-3 mt-2" style="background: #F8FAFC; font-size: 12px; color: #475569;">
                        <strong>Update:</strong> {{ $lead->latest_remark }}
                    </div>
                @endif
                <div class="text-muted mt-2" style="font-size: 11px;">Added {{ $lead->created_at->format('d M Y, h:i A') }}</div>
            </div>
        @empty
            <div class="text-center py-5 text-muted bg-white rounded-4 border">
                No leads added yet. Tap <strong>+ Add New Lead</strong> below to submit your first hospital lead!
            </div>
        @endforelse

        @if($leads->hasPages())
            <div class="mt-3">{{ $leads->links() }}</div>
        @endif
    </div>

    <button type="button" class="fab-add" data-bs-toggle="modal" data-bs-target="#salesAddLeadModal">
        + Add New Lead
    </button>

    {{-- Add Lead Modal --}}
    <div class="modal fade" id="salesAddLeadModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Submit Hospital Lead</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('sales.leads.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-2">
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Hospital / Clinic Name *</label>
                                <input type="text" name="hospital_name" value="{{ old('hospital_name', $user->assigned_hospital) }}" class="form-control rounded-3" placeholder="e.g. Lifeline Hospital" required>
                            </div>
                            <div class="col-7">
                                <label class="form-label small fw-semibold">Patient Name *</label>
                                <input type="text" name="patient_name" class="form-control rounded-3" required>
                            </div>
                            <div class="col-5">
                                <label class="form-label small fw-semibold">Mobile Number *</label>
                                <input type="tel" name="phone" class="form-control rounded-3" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Age / Gender</label>
                                <input type="text" name="age_gender" class="form-control rounded-3" placeholder="e.g. 58 / M">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Referred By Doctor</label>
                                <input type="text" name="referred_doctor_name" class="form-control rounded-3" placeholder="Dr. Name">
                            </div>
                            <div class="col-7">
                                <label class="form-label small fw-semibold">Condition / Pain</label>
                                <input type="text" name="condition_symptom" class="form-control rounded-3" placeholder="e.g. Post-TKR, Back pain">
                            </div>
                            <div class="col-5">
                                <label class="form-label small fw-semibold">Urgency</label>
                                <select name="urgency" class="form-select rounded-3">
                                    <option value="normal">Normal</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold">Pincode</label>
                                <input type="text" name="pincode" id="sales_pincode" maxlength="6" class="form-control rounded-3" placeholder="401203">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold">City</label>
                                <input type="text" name="city" id="sales_city" class="form-control rounded-3">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold">State</label>
                                <input type="text" name="state" id="sales_state" class="form-control rounded-3">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Address / Ward / Room</label>
                                <input type="text" name="address" class="form-control rounded-3" placeholder="Area or Hospital Ward">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Notes / Remark</label>
                                <textarea name="remark" rows="2" class="form-control rounded-3" placeholder="Any notes for telecaller..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">Submit Lead</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const pinInp = document.getElementById('sales_pincode');
        if (pinInp) {
            pinInp.addEventListener('input', function () {
                const pin = this.value.trim();
                if (pin.length === 6 && /^\d{6}$/.test(pin)) {
                    fetch('/api/pincode/' + pin)
                        .then(r => r.json())
                        .then(res => {
                            if (res && res.status && res.data) {
                                document.getElementById('sales_city').value = res.data.city || '';
                                document.getElementById('sales_state').value = res.data.state || '';
                            }
                        }).catch(() => {});
                }
            });
        }
    </script>
    @include('partials.pwa-install-script')
</body>
</html>
