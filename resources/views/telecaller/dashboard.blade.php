<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhysioPii Telecaller CRM</title>
    @include('partials.pwa-head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #F1F5F9; margin: 0; }
        .tc-topbar {
            background: linear-gradient(135deg, #0F1E3A 0%, #0D679B 100%);
            color: #fff; padding: 14px 20px; position: sticky; top: 0; z-index: 100;
        }
    </style>
</head>
<body>
    <header class="tc-topbar d-flex justify-content-between align-items-center">
        <div>
            <div style="font-size: 17px; font-weight: 800;">PhysioPii Telecalling Portal</div>
            <div style="font-size: 12px; color: #CBD5E1;">Logged in as: {{ $user->name }}</div>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($user->role === 'admin')
                <a href="{{ route('admin.leads.index') }}" class="btn btn-sm btn-light rounded-3 fw-semibold">Admin CRM</a>
            @endif
            <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light rounded-3">Logout</button>
            </form>
        </div>
    </header>

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        {{-- Stats --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3">
                    <div class="text-muted small fw-semibold">Today's Follow-ups</div>
                    <div class="fs-3 fw-bold text-danger">{{ $stats['today'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3">
                    <div class="text-muted small fw-semibold">New / Uncalled</div>
                    <div class="fs-3 fw-bold text-primary">{{ $stats['new'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3">
                    <div class="text-muted small fw-semibold">In Follow-up</div>
                    <div class="fs-3 fw-bold text-warning">{{ $stats['followup'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3">
                    <div class="text-muted small fw-semibold">Converted</div>
                    <div class="fs-3 fw-bold text-success">{{ $stats['converted'] }}</div>
                </div>
            </div>
        </div>

        {{-- Tabs & Search --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div class="btn-group">
                <a href="{{ route('telecaller.dashboard', ['tab' => 'queue']) }}" class="btn btn-sm {{ $tab === 'queue' ? 'btn-primary' : 'btn-outline-primary' }}">All Queue</a>
                <a href="{{ route('telecaller.dashboard', ['tab' => 'today']) }}" class="btn btn-sm {{ $tab === 'today' ? 'btn-danger' : 'btn-outline-danger' }}">Today's Calls ({{ $stats['today'] }})</a>
                <a href="{{ route('telecaller.dashboard', ['tab' => 'new']) }}" class="btn btn-sm {{ $tab === 'new' ? 'btn-primary' : 'btn-outline-primary' }}">New ({{ $stats['new'] }})</a>
                <a href="{{ route('telecaller.dashboard', ['tab' => 'converted']) }}" class="btn btn-sm {{ $tab === 'converted' ? 'btn-success' : 'btn-outline-success' }}">Converted</a>
            </div>
            <form method="GET" class="d-flex gap-2">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm rounded-3" placeholder="Search patient, phone, hospital...">
                <button type="submit" class="btn btn-sm btn-primary rounded-3">Search</button>
            </form>
        </div>

        {{-- Queue Table --}}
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
                                    <div class="fw-bold">{{ $lead->lead_code }}</div>
                                    @if($lead->urgency === 'urgent')<span class="badge bg-danger" style="font-size:10px;">Urgent</span>@endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $lead->patient_name }}</div>
                                    <div class="d-flex gap-2 mt-1">
                                        <a href="tel:{{ $lead->phone }}" class="btn btn-xs btn-outline-success py-0 px-2" style="font-size: 11px;">Call {{ $lead->phone }}</a>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $lead->hospital_name ?: '—' }}</div>
                                    <div class="text-muted small">{{ $lead->salesUser->name ?? 'Direct' }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-primary rounded-pill">{{ \App\Models\Lead::STATUSES[$lead->status] ?? ucfirst($lead->status) }}</span>
                                    @if($lead->next_followup_at)
                                        <div class="text-danger mt-1" style="font-size: 11px;">Call: {{ $lead->next_followup_at->format('d M, h:i A') }}</div>
                                    @endif
                                </td>
                                <td><div class="text-truncate" style="max-width: 220px;">{{ $lead->latest_remark ?: '—' }}</div></td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('telecaller.leads.show', $lead->id) }}" class="btn btn-sm btn-primary rounded-3">Follow-up / Book</a>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.pwa-install-script')
</body>
</html>
