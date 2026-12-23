@extends('admin.layouts.admin')

@section('content')
<div style="font-family: 'Inter', 'Poppins', sans-serif; padding-bottom: 40px;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger rounded-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 style="font-size: 22px; font-weight: 700; color: #0F172A; margin: 0 0 3px;">Staff &amp; Role Permissions</h1>
            <p style="font-size: 13px; color: #64748B; margin: 0;">Manage Front Desk, Account, Sales &amp; Telecaller accounts with per-tab View, Add &amp; Edit access.</p>
        </div>
        <a href="{{ route('admin.staff.create') }}" class="btn btn-primary"
           style="border-radius: 10px; font-weight: 600; background: #2563EB; border: none; padding: 10px 18px;">
            + Add Staff Member
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm rounded-3" placeholder="Search name, phone, email, hospital...">
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select form-select-sm rounded-3">
                        <option value="">All Roles</option>
                        @foreach($roles as $roleKey => $roleLabel)
                            <option value="{{ $roleKey }}" {{ request('role') === $roleKey ? 'selected' : '' }}>{{ $roleLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm rounded-3 px-3">Filter</button>
                    <a href="{{ route('admin.staff.index') }}" class="btn btn-light btn-sm rounded-3 border">Reset</a>
                </div>
            </form>
        </div>
    </div>

    @php
        $roleBadgeStyles = [
            'front_desk' => 'background:#DCFCE7; color:#166534;',
            'account'    => 'background:#FEF3C7; color:#92400E;',
            'sales'      => 'background:#EDE9FE; color:#6D28D9;',
            'telecaller' => 'background:#DBEAFE; color:#1D4ED8;',
        ];
    @endphp

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Name</th>
                        <th>Role</th>
                        <th>Phone / Email</th>
                        <th>Tab Access</th>
                        <th>Portal Login URL</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staff as $member)
                        @php
                            $perms = is_array($member->permissions) ? $member->permissions : [];
                            $viewTabsCount = collect($perms)->filter(fn($p) => !empty($p['view']) || !empty($p['add']) || !empty($p['edit']))->count();
                            $portalUrl = match ($member->role) {
                                'sales'      => url('/sales'),
                                'telecaller' => url('/telecaller'),
                                default      => url('/admin-login'),
                            };
                        @endphp
                        <tr>
                            <td class="ps-4 fw-semibold text-dark">
                                {{ $member->name }}
                                @if($member->role === 'sales' && $member->assigned_hospital)
                                    <div class="text-muted small fw-normal">Hospital: {{ $member->assigned_hospital }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge rounded-pill" style="{{ $roleBadgeStyles[$member->role] ?? 'background:#F1F5F9; color:#334155;' }}">
                                    {{ $roles[$member->role] ?? ucfirst($member->role) }}
                                </span>
                            </td>
                            <td>
                                <div>{{ $member->phone }}</div>
                                <div class="text-muted small">{{ $member->email }}</div>
                            </td>
                            <td>
                                @if($viewTabsCount > 0)
                                    <span class="badge bg-light text-dark border rounded-pill">{{ $viewTabsCount }} Tab{{ $viewTabsCount > 1 ? 's' : '' }} Allowed</span>
                                @else
                                    <span class="text-muted small">No Admin Tabs</span>
                                @endif
                            </td>
                            <td>
                                <code class="small">{{ $portalUrl }}</code>
                            </td>
                            <td>
                                <span class="badge rounded-pill {{ $member->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($member->status ?? 'active') }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.staff.edit', $member->id) }}" class="btn btn-sm btn-outline-primary rounded-3 me-1">
                                    Edit &amp; Permissions
                                </a>
                                <form action="{{ route('admin.staff.destroy', $member->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete {{ $member->name }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-5 text-muted">No staff accounts yet. Click "+ Add Staff Member" to create one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($staff->hasPages())
            <div class="p-3 border-top">{{ $staff->links() }}</div>
        @endif
    </div>
</div>
@endsection
