@extends('admin.layouts.admin')

@section('content')
@php
    $isEdit = !is_null($member);
    $currentRole = old('role', $isEdit ? $member->role : 'front_desk');
    $savedPerms = old('permissions', $isEdit ? (is_array($member->permissions) ? $member->permissions : []) : ($roleDefaults[$currentRole] ?? []));
    $tabChunks = array_chunk($tabs, (int) ceil(count($tabs) / 2), true);
@endphp

<style>
    .staff-form-wrap { font-family: 'Inter', 'Poppins', sans-serif; padding-bottom: 48px; }
    .staff-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 16px; box-shadow: 0 1px 3px rgba(15,23,42,0.04); overflow: hidden; margin-bottom: 20px; }
    .staff-card-head { padding: 16px 22px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
    .staff-card-title { font-size: 15px; font-weight: 700; color: #0F172A; margin: 0; }
    .staff-card-sub { font-size: 12.5px; color: #64748B; margin: 2px 0 0; }
    .staff-card-body { padding: 22px; }
    .staff-label { font-size: 12px; font-weight: 600; color: #475569; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 6px; display: block; }
    .staff-input { border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 13px; font-size: 14px; color: #0F172A; }
    .staff-input:focus { border-color: #2563EB; box-shadow: 0 0 0 3px rgba(37,99,235,0.12); outline: none; }

    .perm-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    @media (max-width: 992px) { .perm-grid { grid-template-columns: 1fr; } }

    .perm-box { border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; }
    .perm-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .perm-table thead th { background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 11px 14px; border-bottom: 1px solid #E2E8F0; }
    .perm-table tbody td { padding: 11px 14px; border-bottom: 1px solid #F1F5F9; vertical-align: middle; }
    .perm-table tbody tr:last-child td { border-bottom: none; }
    .perm-table tbody tr:hover { background: #F8FAFC; }

    .perm-checkbox {
        width: 19px;
        height: 19px;
        cursor: pointer;
        accent-color: #2563EB;
        border: 1.5px solid #94A3B8;
        border-radius: 5px;
    }
</style>

<div class="staff-form-wrap">
    @if($errors->any())
        <div class="alert alert-danger rounded-3 mb-3">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ $isEdit ? route('admin.staff.update', $member->id) : route('admin.staff.store') }}" method="POST">
        @csrf
        @if($isEdit) @method('PUT') @endif

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.staff.index') }}"
                   style="width:38px;height:38px;border-radius:50%;background:#fff;border:1px solid #E2E8F0;display:inline-flex;align-items:center;justify-content:center;color:#475569;text-decoration:none;"
                   title="Back to Staff List">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                </a>
                <div>
                    <h1 style="font-size: 22px; font-weight: 700; color: #0F172A; margin: 0 0 2px;">
                        {{ $isEdit ? 'Edit Staff & Permissions' : 'Add Staff Member & Permissions' }}
                    </h1>
                    <p style="font-size: 13px; color: #64748B; margin: 0;">
                        {{ $isEdit ? 'Update account details and sidebar tab permissions for ' . $member->name : 'Create a Front Desk, Account, Sales, or Telecaller account with custom tab access.' }}
                    </p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.staff.index') }}" class="btn btn-light border rounded-3 px-3 fw-semibold">Cancel</a>
                <button type="submit" class="btn btn-success rounded-3 px-4 fw-semibold" style="background:#059669; border:none;">
                    {{ $isEdit ? 'Save Changes' : 'Create Account' }}
                </button>
            </div>
        </div>

        {{-- Card 1: Account Details --}}
        <div class="staff-card">
            <div class="staff-card-head">
                <div>
                    <h2 class="staff-card-title">Account Details</h2>
                    <p class="staff-card-sub">Login credentials and role assignment</p>
                </div>
            </div>
            <div class="staff-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="staff-label">Role <span class="text-danger">*</span></label>
                        <select name="role" id="staff_role" class="form-select staff-input" required onchange="onRoleChange()">
                            @foreach($roles as $roleKey => $roleLabel)
                                <option value="{{ $roleKey }}" {{ $currentRole === $roleKey ? 'selected' : '' }}>{{ $roleLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="staff-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $isEdit ? $member->name : '') }}" class="form-control staff-input" required>
                    </div>
                    @if($isEdit)
                        <div class="col-md-4">
                            <label class="staff-label">Status <span class="text-danger">*</span></label>
                            @php $currStatus = old('status', $member->status ?? 'active'); @endphp
                            <select name="status" class="form-select staff-input" required>
                                <option value="active" {{ $currStatus === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $currStatus === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    @endif
                    <div class="col-md-4">
                        <label class="staff-label">Phone <span class="text-danger">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone', $isEdit ? $member->phone : '') }}" class="form-control staff-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="staff-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $isEdit ? $member->email : '') }}" class="form-control staff-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="staff-label">{{ $isEdit ? 'New Password (leave blank to keep)' : 'Password *' }}</label>
                        <input type="password" name="password" class="form-control staff-input" minlength="6" {{ $isEdit ? '' : 'required' }}>
                    </div>
                    <div class="col-md-4" id="hospital_wrap" style="{{ $currentRole === 'sales' ? '' : 'display:none;' }}">
                        <label class="staff-label">Assigned Hospital (for Sales Rep)</label>
                        <input type="text" name="assigned_hospital" value="{{ old('assigned_hospital', $isEdit ? $member->assigned_hospital : '') }}" class="form-control staff-input" placeholder="e.g. Lifeline Hospital">
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Sidebar Tab Permissions --}}
        <div class="staff-card">
            <div class="staff-card-head">
                <div>
                    <h2 class="staff-card-title">Sidebar Tab Permissions (View / Add / Edit)</h2>
                    <p class="staff-card-sub">Only tabs with <strong>View</strong> checked will appear in this user's sidebar.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-3 fw-semibold" onclick="applyRolePreset()">Apply Role Preset</button>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-3 fw-semibold" onclick="toggleAllPerms(true)">Select All</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 fw-semibold" onclick="toggleAllPerms(false)">Clear All</button>
                </div>
            </div>
            <div class="staff-card-body">
                <div class="perm-grid">
                    @foreach($tabChunks as $chunk)
                        <div class="perm-box">
                            <table class="perm-table">
                                <thead>
                                    <tr>
                                        <th>Sidebar Tab</th>
                                        <th class="text-center" style="width: 72px;">View</th>
                                        <th class="text-center" style="width: 72px;">Add</th>
                                        <th class="text-center" style="width: 72px;">Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($chunk as $tabKey => $tabMeta)
                                        @php
                                            $p = $savedPerms[$tabKey] ?? [];
                                            $hasAdd  = !empty($p['add']);
                                            $hasEdit = !empty($p['edit']);
                                            $hasView = !empty($p['view']) || $hasAdd || $hasEdit;
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold text-dark">{{ $tabMeta['label'] }}</td>
                                            <td class="text-center">
                                                <input type="checkbox"
                                                       class="perm-checkbox perm-cb"
                                                       data-tab="{{ $tabKey }}"
                                                       data-action="view"
                                                       name="permissions[{{ $tabKey }}][view]"
                                                       value="1"
                                                       id="perm_{{ $tabKey }}_view"
                                                       {{ $hasView ? 'checked' : '' }}>
                                            </td>
                                            <td class="text-center">
                                                <input type="checkbox"
                                                       class="perm-checkbox perm-cb"
                                                       data-tab="{{ $tabKey }}"
                                                       data-action="add"
                                                       name="permissions[{{ $tabKey }}][add]"
                                                       value="1"
                                                       id="perm_{{ $tabKey }}_add"
                                                       {{ $hasAdd ? 'checked' : '' }}>
                                            </td>
                                            <td class="text-center">
                                                <input type="checkbox"
                                                       class="perm-checkbox perm-cb"
                                                       data-tab="{{ $tabKey }}"
                                                       data-action="edit"
                                                       name="permissions[{{ $tabKey }}][edit]"
                                                       value="1"
                                                       id="perm_{{ $tabKey }}_edit"
                                                       {{ $hasEdit ? 'checked' : '' }}>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.staff.index') }}" class="btn btn-light border rounded-3 px-4 fw-semibold">Cancel</a>
            <button type="submit" class="btn btn-success rounded-3 px-4 fw-semibold" style="background:#059669; border:none;">
                {{ $isEdit ? 'Save Changes' : 'Create Account' }}
            </button>
        </div>
    </form>
</div>

<script>
const ROLE_DEFAULTS = @json($roleDefaults);
const ALL_TABS = @json(array_keys($tabs));
const IS_EDIT = @json($isEdit);

function toggleHospitalField() {
    const roleEl = document.getElementById('staff_role');
    const wrapEl = document.getElementById('hospital_wrap');
    if (roleEl && wrapEl) {
        wrapEl.style.display = roleEl.value === 'sales' ? 'block' : 'none';
    }
}

function applyRolePreset() {
    const role = document.getElementById('staff_role')?.value || 'front_desk';
    const perms = ROLE_DEFAULTS[role] || {};
    ALL_TABS.forEach(tab => {
        const p = perms[tab] || {};
        const vEl = document.getElementById('perm_' + tab + '_view');
        const aEl = document.getElementById('perm_' + tab + '_add');
        const eEl = document.getElementById('perm_' + tab + '_edit');
        if (vEl) vEl.checked = !!(p.view || p.add || p.edit);
        if (aEl) aEl.checked = !!p.add;
        if (eEl) eEl.checked = !!p.edit;
    });
}

function onRoleChange() {
    toggleHospitalField();
    if (!IS_EDIT) {
        applyRolePreset();
    }
}

function toggleAllPerms(checked) {
    document.querySelectorAll('.perm-cb').forEach(cb => {
        cb.checked = checked;
    });
}

document.querySelectorAll('.perm-cb').forEach(cb => {
    cb.addEventListener('change', function () {
        const tab = this.dataset.tab;
        const action = this.dataset.action;
        const vEl = document.getElementById('perm_' + tab + '_view');
        const aEl = document.getElementById('perm_' + tab + '_add');
        const eEl = document.getElementById('perm_' + tab + '_edit');

        if ((action === 'add' || action === 'edit') && this.checked && vEl) {
            vEl.checked = true;
        }
        if (action === 'view' && !this.checked) {
            if (aEl) aEl.checked = false;
            if (eEl) eEl.checked = false;
        }
    });
});
</script>
@endsection
