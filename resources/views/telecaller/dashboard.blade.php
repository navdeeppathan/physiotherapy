<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>PhysioPii Telecalling App</title>
    @include('partials.pwa-head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --pp-navy: #0B3559;
            --pp-teal: #0D9488;
            --pp-bg: #F3F7FA;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--pp-bg);
            margin: 0;
            padding-bottom: calc(74px + env(safe-area-inset-bottom));
        }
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
        .menu-btn {
            background: rgba(255,255,255,0.14); border: none; color: #fff;
            width: 38px; height: 38px; border-radius: 11px;
            display: flex; align-items: center; justify-content: center; cursor: pointer;
        }
        .brand-logo-chip { width: 34px; height: 34px; border-radius: 10px; background: #fff; padding: 2px; object-fit: contain; }
        .profile-avatar-btn {
            display: flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.22);
            border-radius: 50px; padding: 4px 10px 4px 4px; color: #fff; cursor: pointer;
        }
        .avatar-circle {
            width: 30px; height: 30px; border-radius: 50%; background: #fff;
            color: var(--pp-navy); font-weight: 800; font-size: 13px;
            display: flex; align-items: center; justify-content: center;
        }
        .bottom-nav {
            position: fixed; bottom: 0; left: 0; right: 0; z-index: 300;
            background: #fff; border-top: 1px solid #E2E8F0;
            box-shadow: 0 -4px 20px rgba(11, 53, 89, 0.08);
            padding: 6px 8px calc(8px + env(safe-area-inset-bottom));
            display: grid; grid-template-columns: repeat(4, 1fr);
        }
        .bnav-item {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-decoration: none; color: #64748B; font-size: 10.5px; font-weight: 600;
            gap: 3px; padding: 4px 0; background: none; border: none; cursor: pointer;
        }
        .bnav-item.active { color: var(--pp-navy); font-weight: 700; }
        .bnav-item.active svg { color: var(--pp-teal); }
        .drawer-header { background: linear-gradient(135deg, var(--pp-navy) 0%, var(--pp-teal) 100%); color: #fff; padding: 22px 18px; }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="menu-btn" data-bs-toggle="offcanvas" data-bs-target="#tcDrawer" aria-label="Menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="15" y2="18"/>
                </svg>
            </button>
            <img src="/pwa-icon-192.png" alt="PhysioPii" class="brand-logo-chip">
            <div>
                <div style="font-size: 15.5px; font-weight: 800; line-height: 1.1;">PhysioPii</div>
                <div style="font-size: 10.5px; color: #CCFBF1; font-weight: 600;">Telecalling CRM</div>
            </div>
        </div>
        <button type="button" class="profile-avatar-btn" data-bs-toggle="offcanvas" data-bs-target="#tcDrawer">
            <div class="avatar-circle">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <span style="font-size: 12px; font-weight: 600;">{{ explode(' ', $user->name)[0] }}</span>
        </button>
    </header>

    <div class="container py-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 small border-0 shadow-sm">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-4 small border-0 shadow-sm">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        <div class="row g-2 mb-3">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3">
                    <div class="text-muted small fw-semibold">Today's Calls</div>
                    <div class="fs-3 fw-bold text-danger">{{ $stats['today'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3">
                    <div class="text-muted small fw-semibold">New / Uncalled</div>
                    <div class="fs-3 fw-bold" style="color: var(--pp-navy);">{{ $stats['new'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3">
                    <div class="text-muted small fw-semibold">In Follow-up</div>
                    <div class="fs-3 fw-bold" style="color: var(--pp-teal);">{{ $stats['followup'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3">
                    <div class="text-muted small fw-semibold">Converted</div>
                    <div class="fs-3 fw-bold text-success">{{ $stats['converted'] }}</div>
                </div>
            </div>
        </div>

        <form method="GET" class="d-flex gap-2 mb-3">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm rounded-pill px-3 border-0 shadow-sm" style="height: 38px;" placeholder="Search patient, phone, hospital...">
            <button type="submit" class="btn btn-sm text-white rounded-pill px-3 fw-semibold" style="background: var(--pp-navy);">Search</button>
        </form>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Lead</th>
                            <th>Patient &amp; Phone</th>
                            <th>Hospital / Sales Rep</th>
                            <th>Status &amp; Next Call</th>
                            <th>Latest Remark</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leads as $lead)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold" style="color: var(--pp-navy);">{{ $lead->lead_code }}</div>
                                    @if($lead->urgency === 'urgent')<span class="badge bg-danger" style="font-size:10px;">Urgent</span>@endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $lead->patient_name }}</div>
                                    <a href="tel:{{ $lead->phone }}" class="btn btn-xs btn-outline-success py-0 px-2 mt-1" style="font-size: 11px;">Call {{ $lead->phone }}</a>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $lead->hospital_name ?: '—' }}</div>
                                    <div class="text-muted small">{{ $lead->salesUser->name ?? 'Direct' }}</div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill" style="background: var(--pp-teal);">{{ \App\Models\Lead::STATUSES[$lead->status] ?? ucfirst($lead->status) }}</span>
                                    @if($lead->next_followup_at)
                                        <div class="text-danger mt-1" style="font-size: 11px;">Call: {{ $lead->next_followup_at->format('d M, h:i A') }}</div>
                                    @endif
                                </td>
                                <td><div class="text-truncate" style="max-width: 220px;">{{ $lead->latest_remark ?: '—' }}</div></td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('telecaller.leads.show', $lead->id) }}" class="btn btn-sm text-white rounded-3 fw-semibold" style="background: linear-gradient(135deg, var(--pp-navy), var(--pp-teal));">Follow-up / Book</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-5 text-muted">No leads in this queue.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($leads->hasPages())
                <div class="p-3 border-top">{{ $leads->links() }}</div>
            @endif
        </div>
    </div>

    {{-- Drawer --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="tcDrawer" style="max-width: 280px;">
        <div class="drawer-header">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <img src="/pwa-icon-192.png" alt="PhysioPii" style="width: 42px; height: 42px; border-radius: 11px; background: #fff; padding: 3px;">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div style="font-size: 16px; font-weight: 800;">{{ $user->name }}</div>
            <div style="font-size: 12px; color: #CCFBF1;">Telecalling Executive</div>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
            <div class="list-group list-group-flush">
                <a href="{{ route('telecaller.dashboard', ['tab' => 'queue']) }}" class="list-group-item list-group-item-action border-0 rounded-3">All Queue</a>
                <a href="{{ route('telecaller.dashboard', ['tab' => 'today']) }}" class="list-group-item list-group-item-action border-0 rounded-3">Today's Calls ({{ $stats['today'] }})</a>
                <a href="{{ route('telecaller.dashboard', ['tab' => 'new']) }}" class="list-group-item list-group-item-action border-0 rounded-3">New Leads ({{ $stats['new'] }})</a>
                <a href="{{ route('telecaller.dashboard', ['tab' => 'converted']) }}" class="list-group-item list-group-item-action border-0 rounded-3">Converted</a>
                @if($user->role === 'admin')
                    <a href="{{ route('admin.leads.index') }}" class="list-group-item list-group-item-action border-0 rounded-3">Admin CRM</a>
                @endif
            </div>
            <form action="{{ route('admin.logout') }}" method="POST" class="border-top pt-3">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 rounded-3 fw-semibold">Logout</button>
            </form>
        </div>
    </div>

    {{-- Bottom Navigation --}}
    <nav class="bottom-nav">
        <a href="{{ route('telecaller.dashboard', ['tab' => 'queue']) }}" class="bnav-item {{ $tab === 'queue' ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            <span>Queue</span>
        </a>
        <a href="{{ route('telecaller.dashboard', ['tab' => 'today']) }}" class="bnav-item {{ $tab === 'today' ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.11 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span>Today</span>
        </a>
        <a href="{{ route('telecaller.dashboard', ['tab' => 'converted']) }}" class="bnav-item {{ $tab === 'converted' ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>Converted</span>
        </a>
        <button type="button" class="bnav-item" data-bs-toggle="offcanvas" data-bs-target="#tcDrawer">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M6 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/></svg>
            <span>Profile</span>
        </button>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.pwa-install-script')
</body>
</html>
