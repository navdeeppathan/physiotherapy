<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>PhysioPii Sales App</title>
    @include('partials.pwa-head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --pp-navy: #0B3559;
            --pp-teal: #0D9488;
            --pp-teal-light: #CCFBF1;
            --pp-bg: #F3F7FA;
        }
        * { -webkit-tap-highlight-color: transparent; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--pp-bg);
            margin: 0;
            padding-bottom: calc(82px + env(safe-area-inset-bottom));
            color: #0F172A;
        }

        /* ── Native Top App Bar ── */
        .app-header {
            background: linear-gradient(135deg, var(--pp-navy) 0%, #0E5A7A 55%, var(--pp-teal) 100%);
            color: #fff;
            padding: calc(12px + env(safe-area-inset-top)) 16px 14px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 16px rgba(11, 53, 89, 0.22);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .header-left { display: flex; align-items: center; gap: 10px; }
        .menu-btn {
            background: rgba(255,255,255,0.14);
            border: none;
            color: #fff;
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .brand-logo-chip {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #fff;
            padding: 2px;
            object-fit: contain;
        }
        .profile-avatar-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.16);
            border: 1px solid rgba(255,255,255,0.22);
            border-radius: 50px;
            padding: 4px 10px 4px 4px;
            color: #fff;
            cursor: pointer;
        }
        .avatar-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #fff;
            color: var(--pp-navy);
            font-weight: 800;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ── Hero Summary Strip ── */
        .hospital-chip {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            box-shadow: 0 2px 6px rgba(11, 53, 89, 0.04);
        }
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 12px 8px;
            text-align: center;
            border: 1px solid #E6EEF5;
            box-shadow: 0 2px 8px rgba(11, 53, 89, 0.05);
        }
        .stat-num { font-size: 22px; font-weight: 800; line-height: 1.1; margin-top: 4px; }

        /* ── Lead Cards ── */
        .lead-card {
            background: #fff;
            border-radius: 16px;
            padding: 14px 15px;
            margin-bottom: 11px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 2px 8px rgba(11, 53, 89, 0.04);
        }

        /* ── Native Bottom Tab Bar ── */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 300;
            background: #ffffff;
            border-top: 1px solid #E2E8F0;
            box-shadow: 0 -4px 20px rgba(11, 53, 89, 0.08);
            padding: 6px 8px calc(8px + env(safe-area-inset-bottom));
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            align-items: end;
        }
        .bnav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #64748B;
            font-size: 10.5px;
            font-weight: 600;
            gap: 3px;
            padding: 4px 0;
            background: none;
            border: none;
            cursor: pointer;
        }
        .bnav-item.active { color: var(--pp-navy); font-weight: 700; }
        .bnav-item.active svg { color: var(--pp-teal); }

        .bnav-center-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-top: -24px;
        }
        .bnav-fab {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--pp-navy) 0%, var(--pp-teal) 100%);
            color: #fff;
            border: 4px solid #fff;
            box-shadow: 0 6px 18px rgba(13, 148, 136, 0.42);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .bnav-fab-label {
            font-size: 10px;
            font-weight: 700;
            color: var(--pp-navy);
            margin-top: 2px;
        }

        /* ── Drawer Styling ── */
        .drawer-header {
            background: linear-gradient(135deg, var(--pp-navy) 0%, var(--pp-teal) 100%);
            color: #fff;
            padding: 22px 18px;
        }
        .drawer-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #1E293B;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            border-radius: 12px;
            margin-bottom: 4px;
        }
        .drawer-link.active, .drawer-link:hover {
            background: #EFF6FF;
            color: var(--pp-navy);
        }
    </style>
</head>
<body>

    {{-- Top Native App Bar --}}
    <header class="app-header">
        <div class="header-left">
            <button type="button" class="menu-btn" data-bs-toggle="offcanvas" data-bs-target="#salesDrawer" aria-label="Menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="15" y2="18"/>
                </svg>
            </button>
            <img src="/pwa-icon-192.png" alt="PhysioPii" class="brand-logo-chip">
            <div>
                <div style="font-size: 15.5px; font-weight: 800; line-height: 1.1;">PhysioPii</div>
                <div style="font-size: 10.5px; color: #CCFBF1; font-weight: 600;">Field Sales App</div>
            </div>
        </div>

        <button type="button" class="profile-avatar-btn" data-bs-toggle="offcanvas" data-bs-target="#salesDrawer">
            <div class="avatar-circle">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <span style="font-size: 12px; font-weight: 600; max-width: 82px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                {{ explode(' ', $user->name)[0] }}
            </span>
        </button>
    </header>

    {{-- Main Mobile Content --}}
    <div class="container py-3" style="max-width: 600px;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 small border-0 shadow-sm">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger rounded-4 small border-0 shadow-sm"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        {{-- Assigned Hospital Banner --}}
        <div class="hospital-chip">
            <div class="d-flex align-items-center gap-2">
                <span style="width: 32px; height: 32px; border-radius: 10px; background: var(--pp-teal-light); color: var(--pp-teal); display: flex; align-items: center; justify-content: center;">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4"/></svg>
                </span>
                <div>
                    <div style="font-size: 10.5px; color: #64748B; font-weight: 600;">Assigned Hospital</div>
                    <div style="font-size: 13px; font-weight: 700; color: var(--pp-navy);">{{ $user->assigned_hospital ?: 'All External Hospitals' }}</div>
                </div>
            </div>
            <button type="button" class="btn btn-sm text-white fw-semibold rounded-pill px-3"
                    style="background: linear-gradient(135deg, var(--pp-navy), var(--pp-teal)); font-size: 11.5px;"
                    data-bs-toggle="modal" data-bs-target="#salesAddLeadModal">
                + Add Lead
            </button>
        </div>

        {{-- Stats Cards --}}
        <div class="row g-2 mb-3">
            <div class="col-4">
                <div class="stat-card">
                    <div style="font-size: 11px; color: #64748B; font-weight: 600;">Today</div>
                    <div class="stat-num" style="color: var(--pp-teal);">{{ $stats['today'] }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-card">
                    <div style="font-size: 11px; color: #64748B; font-weight: 600;">My Total</div>
                    <div class="stat-num" style="color: var(--pp-navy);">{{ $stats['total'] }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-card">
                    <div style="font-size: 11px; color: #64748B; font-weight: 600;">Converted</div>
                    <div class="stat-num" style="color: #16A34A;">{{ $stats['converted'] }}</div>
                </div>
            </div>
        </div>

        {{-- Search & Filter --}}
        <form method="GET" class="d-flex gap-2 mb-3">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm rounded-pill px-3 border-0 shadow-sm" style="height: 38px;" placeholder="Search patient, phone, hospital...">
            <select name="status" class="form-select form-select-sm rounded-pill border-0 shadow-sm" style="max-width: 125px; height: 38px;" onchange="this.form.submit()">
                <option value="">All Status</option>
                @foreach(\App\Models\Lead::STATUSES as $k => $label)
                    <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </form>

        {{-- Leads List --}}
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
                        <span class="fw-bold" style="font-size: 15px; color: var(--pp-navy);">{{ $lead->patient_name }}</span>
                        <span class="text-muted ms-1" style="font-size: 11px;">{{ $lead->lead_code }}</span>
                    </div>
                    <span class="badge rounded-pill {{ $badgeMap[$lead->status] ?? 'bg-secondary' }}">
                        {{ \App\Models\Lead::STATUSES[$lead->status] ?? ucfirst($lead->status) }}
                    </span>
                </div>
                <div class="small text-muted mb-1">
                    <a href="tel:{{ $lead->phone }}" class="text-decoration-none fw-semibold" style="color: var(--pp-teal);">{{ $lead->phone }}</a>
                    &middot; {{ $lead->hospital_name ?: 'Hospital N/A' }}
                    @if($lead->referred_doctor_name) &middot; Ref: {{ $lead->referred_doctor_name }} @endif
                </div>
                @if($lead->condition_symptom)
                    <div class="small text-secondary">{{ $lead->condition_symptom }} &middot; {{ $lead->service_required }}</div>
                @endif
                @if($lead->latest_remark)
                    <div class="p-2 rounded-3 mt-2" style="background: #F8FAFC; border-left: 3px solid var(--pp-teal); font-size: 12px; color: #334155;">
                        <strong>Update:</strong> {{ $lead->latest_remark }}
                    </div>
                @endif
                <div class="text-muted mt-2" style="font-size: 10.5px;">{{ $lead->created_at->format('d M Y, h:i A') }}</div>
            </div>
        @empty
            <div class="text-center py-5 px-3 bg-white rounded-4 border-0 shadow-sm">
                <img src="/pwa-icon-192.png" alt="PhysioPii" style="width: 56px; height: 56px; opacity: 0.85; margin-bottom: 10px;">
                <div class="fw-bold" style="color: var(--pp-navy);">No Leads Yet</div>
                <div class="text-muted small mt-1">Tap the <strong>+</strong> button at the bottom to submit a patient lead from your hospital.</div>
            </div>
        @endforelse

        @if($leads->hasPages())
            <div class="mt-3">{{ $leads->links() }}</div>
        @endif
    </div>

    {{-- Slide-out App Drawer (Sidebar) --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="salesDrawer" style="max-width: 290px;">
        <div class="drawer-header">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <img src="/pwa-icon-192.png" alt="PhysioPii" style="width: 44px; height: 44px; border-radius: 12px; background: #fff; padding: 3px;">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div style="font-size: 17px; font-weight: 800;">{{ $user->name }}</div>
            <div style="font-size: 12px; color: #CCFBF1;">Field Sales Executive</div>
            @if($user->assigned_hospital)
                <div class="mt-2 badge bg-white text-dark rounded-pill px-3 py-1" style="font-size: 11px;">
                    {{ $user->assigned_hospital }}
                </div>
            @endif
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
            <div>
                <a href="{{ route('sales.dashboard') }}" class="drawer-link {{ !request('status') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    Home / All Leads
                </a>
                <a href="{{ route('sales.dashboard', ['status' => 'new']) }}" class="drawer-link {{ request('status') === 'new' ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                    New Leads
                </a>
                <a href="{{ route('sales.dashboard', ['status' => 'converted']) }}" class="drawer-link {{ request('status') === 'converted' ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    Converted Leads
                </a>
                <button type="button" class="drawer-link w-100 border-0 bg-transparent text-start" data-bs-dismiss="offcanvas" data-bs-toggle="modal" data-bs-target="#salesAddLeadModal">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Submit New Lead
                </button>
                @if($user->role === 'admin')
                    <a href="{{ route('admin.leads.index') }}" class="drawer-link">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        Admin CRM
                    </a>
                @endif
            </div>

            <div class="border-top pt-3">
                <div class="small text-muted mb-2 px-2">
                    <div>{{ $user->phone }}</div>
                    <div>{{ $user->email }}</div>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 rounded-3 fw-semibold">Logout</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Bottom Mobile App Navigation --}}
    <nav class="bottom-nav">
        <a href="{{ route('sales.dashboard') }}" class="bnav-item {{ !request('status') ? 'active' : '' }}">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            <span>Home</span>
        </a>
        <a href="{{ route('sales.dashboard', ['status' => 'new']) }}" class="bnav-item {{ request('status') === 'new' ? 'active' : '' }}">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/></svg>
            <span>New</span>
        </a>

        <div class="bnav-center-wrap">
            <button type="button" class="bnav-fab" data-bs-toggle="modal" data-bs-target="#salesAddLeadModal" aria-label="Add Lead">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </button>
            <span class="bnav-fab-label">Add Lead</span>
        </div>

        <a href="{{ route('sales.dashboard', ['status' => 'converted']) }}" class="bnav-item {{ request('status') === 'converted' ? 'active' : '' }}">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>Converted</span>
        </a>
        <button type="button" class="bnav-item" data-bs-toggle="offcanvas" data-bs-target="#salesDrawer">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><circle cx="12" cy="8" r="4"/><path d="M6 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/></svg>
            <span>Profile</span>
        </button>
    </nav>

    {{-- Add Lead Modal --}}
    <div class="modal fade" id="salesAddLeadModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" style="color: var(--pp-navy);">Submit Hospital Lead</h5>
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
                        <button type="submit" class="btn text-white rounded-3 px-4 fw-semibold" style="background: linear-gradient(135deg, var(--pp-navy), var(--pp-teal));">Submit Lead</button>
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
