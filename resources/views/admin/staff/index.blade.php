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
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal"
                onclick="applyRolePreset('add')"
                style="border-radius: 10px; font-weight: 600; background: #2563EB; border: none; padding: 10px 18px;">
            + Add Staff Member
        </button>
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
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-3 me-1 btn-edit-staff"
                                        data-bs-toggle="modal" data-bs-target="#editStaffModal"
                                        data-action="{{ route('admin.staff.update', $member->id) }}"
                                        data-name="{{ $member->name }}"
                                        data-email="{{ $member->email }}"
                                        data-phone="{{ $member->phone }}"
                                        data-role="{{ $member->role }}"
                                        data-hospital="{{ $member->assigned_hospital }}"
                                        data-status="{{ $member->status }}"
                                        data-permissions='@json($perms)'>
                                    Edit &amp; Permissions
                                </button>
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

{{-- Add Staff Modal --}}
<div class="modal fade" id="addStaffModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Add Staff Member &amp; Permissions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.staff.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Role *</label>
                            <select name="role" id="add_staff_role" class="form-select rounded-3" required onchange="toggleHospitalField('add'); applyRolePreset('add');">
                                @foreach($roles as $roleKey => $roleLabel)
                                    <option value="{{ $roleKey }}">{{ $roleLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Full Name *</label>
                            <input type="text" name="name" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Phone *</label>
                            <input type="text" name="phone" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email *</label>
                            <input type="email" name="email" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Password *</label>
                            <input type="password" name="password" class="form-control rounded-3" minlength="6" required>
                        </div>
                        <div class="col-md-6" id="add_hospital_wrap" style="display:none;">
                            <label class="form-label small fw-semibold">Assigned Hospital (for Sales Rep)</label>
                            <input type="text" name="assigned_hospital" class="form-control rounded-3" placeholder="e.g. Lifeline Hospital">
                        </div>
                    </div>

                    @include('admin.staff._permissions_table', ['prefix' => 'add', 'tabs' => $tabs])
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3">Create Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Staff Modal --}}
<div class="modal fade" id="editStaffModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Staff &amp; Permissions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editStaffForm" action="" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Role *</label>
                            <select name="role" id="edit_staff_role" class="form-select rounded-3" required onchange="toggleHospitalField('edit')">
                                @foreach($roles as $roleKey => $roleLabel)
                                    <option value="{{ $roleKey }}">{{ $roleLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Status *</label>
                            <select name="status" id="edit_staff_status" class="form-select rounded-3" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Full Name *</label>
                            <input type="text" name="name" id="edit_staff_name" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Phone *</label>
                            <input type="text" name="phone" id="edit_staff_phone" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email *</label>
                            <input type="email" name="email" id="edit_staff_email" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">New Password (leave blank to keep)</label>
                            <input type="password" name="password" class="form-control rounded-3" minlength="6">
                        </div>
                        <div class="col-md-6" id="edit_hospital_wrap" style="display:none;">
                            <label class="form-label small fw-semibold">Assigned Hospital (for Sales Rep)</label>
                            <input type="text" name="assigned_hospital" id="edit_staff_hospital" class="form-control rounded-3">
                        </div>
                    </div>

                    @include('admin.staff._permissions_table', ['prefix' => 'edit', 'tabs' => $tabs])
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const ROLE_DEFAULTS = @json($roleDefaults);
const ALL_TABS = @json(array_keys($tabs));

function toggleHospitalField(prefix) {
    const roleEl = document.getElementById(prefix + '_staff_role');
    const wrapEl = document.getElementById(prefix + '_hospital_wrap');
    if (roleEl && wrapEl) {
        wrapEl.style.display = roleEl.value === 'sales' ? 'block' : 'none';
    }
}

function setPermissionsMatrix(prefix, perms) {
    ALL_TABS.forEach(tab => {
        const p = perms[tab] || {};
        const vEl = document.getElementById(prefix + '_perm_' + tab + '_view');
        const aEl = document.getElementById(prefix + '_perm_' + tab + '_add');
        const eEl = document.getElementById(prefix + '_perm_' + tab + '_edit');
        if (vEl) vEl.checked = !!(p.view || p.add || p.edit);
        if (aEl) aEl.checked = !!p.add;
        if (eEl) eEl.checked = !!p.edit;
    });
}

function applyRolePreset(prefix) {
    const role = document.getElementById(prefix + '_staff_role')?.value || 'front_desk';
    setPermissionsMatrix(prefix, ROLE_DEFAULTS[role] || {});
    toggleHospitalField(prefix);
}

function toggleAllPerms(prefix, checked) {
    document.querySelectorAll('.perm-cb[data-prefix="' + prefix + '"]').forEach(cb => {
        cb.checked = checked;
    });
}

document.querySelectorAll('.perm-cb').forEach(cb => {
    cb.addEventListener('change', function () {
        const prefix = this.dataset.prefix;
        const tab = this.dataset.tab;
        const action = this.dataset.action;
        const vEl = document.getElementById(prefix + '_perm_' + tab + '_view');
        const aEl = document.getElementById(prefix + '_perm_' + tab + '_add');
        const eEl = document.getElementById(prefix + '_perm_' + tab + '_edit');

        if ((action === 'add' || action === 'edit') && this.checked && vEl) {
            vEl.checked = true;
        }
        if (action === 'view' && !this.checked) {
            if (aEl) aEl.checked = false;
            if (eEl) eEl.checked = false;
        }
    });
});

document.querySelectorAll('.btn-edit-staff').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('editStaffForm').action = this.dataset.action;
        document.getElementById('edit_staff_name').value = this.dataset.name || '';
        document.getElementById('edit_staff_email').value = this.dataset.email || '';
        document.getElementById('edit_staff_phone').value = this.dataset.phone || '';
        document.getElementById('edit_staff_role').value = this.dataset.role || 'front_desk';
        document.getElementById('edit_staff_hospital').value = this.dataset.hospital || '';
        document.getElementById('edit_staff_status').value = this.dataset.status || 'active';
        toggleHospitalField('edit');

        let perms = {};
        try { perms = JSON.parse(this.dataset.permissions || '{}') || {}; } catch (e) { perms = {}; }
        setPermissionsMatrix('edit', perms);
    });
});
</script>
@endsection
