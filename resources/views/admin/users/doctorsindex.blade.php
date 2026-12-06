@extends('admin.layouts.admin')

@section('content')

<style>
    *, *::before, *::after { box-sizing: border-box; }

    .users-wrap {
        font-family: 'Inter', 'Poppins', sans-serif;
        padding: 0 0 40px;
    }

    /* ── PAGE HEADER ─────────────────────────────────── */
    .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .page-header-left h1 {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 3px;
        letter-spacing: -0.03em;
    }

    .page-header-left p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .header-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #EFF6FF;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 12.5px;
        font-weight: 500;
    }

    /* ── FILTER BAR ──────────────────────────────────── */
    .filter-bar {
        background: #fff;
        border: 1px solid #e8edf2;
        border-radius: 14px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .filter-search {
        flex: 1;
        min-width: 200px;
        position: relative;
    }

    .filter-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
        display: flex;
        align-items: center;
    }

    .filter-input {
        width: 100%;
        height: 40px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #f8fafc;
        padding: 0 14px 0 38px;
        font-size: 13.5px;
        font-family: inherit;
        color: #0f172a;
        outline: none;
        transition: border-color 0.15s, background 0.15s, box-shadow 0.15s;
    }

    .filter-input:focus {
        border-color: #2563EB;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
    }

    .filter-input::placeholder { color: #94a3b8; }

    .filter-select {
        height: 40px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #f8fafc;
        padding: 0 32px 0 12px;
        font-size: 13.5px;
        font-family: inherit;
        color: #334155;
        outline: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        cursor: pointer;
        min-width: 150px;
        transition: border-color 0.15s;
    }

    .filter-select:focus {
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
    }

    .filter-btn {
        height: 40px;
        padding: 0 18px;
        border-radius: 9px;
        font-size: 13.5px;
        font-family: inherit;
        font-weight: 500;
        cursor: pointer;
        border: none;
        transition: background 0.15s, box-shadow 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }

    .filter-btn.primary {
        background: #2563EB;
        color: #fff;
    }

    .filter-btn.primary:hover {
        background: #1d4ed8;
        box-shadow: 0 3px 10px rgba(37,99,235,0.3);
    }

    .filter-btn.secondary {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .filter-btn.secondary:hover {
        background: #e2e8f0;
    }

    /* ── TABLE CARD ──────────────────────────────────── */
    .table-card {
        background: #fff;
        border: 1px solid #e8edf2;
        border-radius: 14px;
        overflow: hidden;
    }

    .table-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 22px;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-card-head-title {
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
    }

    .table-card-head-count {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 1px;
    }

    /* ── TABLE ───────────────────────────────────────── */
    .users-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .users-table th {
        padding: 10px 18px;
        text-align: left;
        font-size: 11px;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        white-space: nowrap;
    }

    .users-table td {
        padding: 13px 18px;
        color: #334155;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
    }

    .users-table tr:last-child td { border-bottom: none; }
    .users-table tbody tr:hover td { background: #fafbff; }

    /* User cell */
    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #EFF6FF;
        color: #2563EB;
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .user-avatar.doctor  { background: #ECFDF5; color: #059669; }
    .user-avatar.patient { background: #EFF6FF; color: #2563EB; }
    .user-avatar.other   { background: #f1f5f9; color: #64748b; }

    /* ── BULK ACTIONS & CHECKBOXES ──────────────────── */
    .styled-checkbox {
        width: 17px;
        height: 17px;
        cursor: pointer;
        accent-color: #2563EB;
        border-radius: 4px;
        vertical-align: middle;
    }

    .users-table tr.row-selected td {
        background: #EFF6FF !important;
    }

    .bulk-actions-wrap {
        display: none;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .bulk-actions-wrap.active {
        display: flex !important;
    }

    .badge-selected-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #1e40af;
        background: #DBEAFE;
        border: 1px solid #BFDBFE;
        padding: 6px 12px;
        border-radius: 20px;
    }

    .btn-bulk-delete {
        background: #DC2626;
        color: #fff;
        border: none;
        padding: 7px 15px;
        font-size: 12.5px;
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
        box-shadow: 0 2px 6px rgba(220, 38, 38, 0.25);
    }

    .btn-bulk-delete:hover {
        background: #B91C1C;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.35);
    }

    .btn-bulk-cancel {
        background: #F1F5F9;
        color: #475569;
        border: 1px solid #CBD5E1;
        padding: 7px 12px;
        font-size: 12.5px;
        font-weight: 500;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }

    .btn-bulk-cancel:hover {
        background: #E2E8F0;
    }

    .user-name {
        font-weight: 500;
        color: #0f172a;
        font-size: 13.5px;
    }

    .user-email {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 1px;
    }

    /* Role badge */
    .role-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .role-badge.doctor  { background: #ECFDF5; color: #065f46; }
    .role-badge.patient { background: #EFF6FF; color: #1d4ed8; }
    .role-badge.admin   { background: #f5f3ff; color: #6d28d9; }
    .role-badge.other   { background: #f1f5f9; color: #64748b; }

    /* Status badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
    }

    .status-badge.blocked {
        background: #FFF1F2;
        color: #be123c;
    }

    .status-badge.blocked::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #f43f5e;
        flex-shrink: 0;
    }

    /* Toggle switch */
    .switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #e2e8f0;
        transition: 0.25s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: #fff;
        transition: 0.25s;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.15);
    }

    input:checked + .slider { background-color: #2563EB; }
    input:checked + .slider:before { transform: translateX(20px); }

    /* Fee cells */
    .fee-val {
        font-size: 13px;
        font-weight: 500;
        color: #0f172a;
    }

    .fee-na {
        color: #cbd5e1;
        font-size: 13px;
    }

    /* Action buttons */
    .act-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 500;
        font-family: inherit;
        cursor: pointer;
        border: none;
        transition: background 0.15s, box-shadow 0.15s;
    }

    .act-btn.fee {
        background: #EFF6FF;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .act-btn.fee:hover {
        background: #dbeafe;
        box-shadow: 0 2px 8px rgba(37,99,235,0.15);
    }

    /* ── PAGINATION ───────────────────────────────────── */
    .pagination-wrap {
        padding: 16px 20px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .pagination-info {
        font-size: 12.5px;
        color: #94a3b8;
    }

    .pagination-wrap .pagination {
        margin: 0;
    }

    .pagination-wrap .page-link {
        border-radius: 7px !important;
        font-size: 13px;
        color: #334155;
        border-color: #e2e8f0;
        padding: 5px 10px;
        font-family: inherit;
    }

    .pagination-wrap .page-item.active .page-link {
        background: #2563EB;
        border-color: #2563EB;
        color: #fff;
    }

    .pagination-wrap .page-link:focus {
        box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
    }

    /* ── FEE MODAL ───────────────────────────────────── */
    .fee-modal .modal-content {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }

    .fee-modal .modal-header {
        background: #0A1628;
        border-bottom: none;
        padding: 20px 24px 16px;
    }

    .fee-modal .modal-title {
        color: #fff;
        font-size: 15px;
        font-weight: 600;
        letter-spacing: -0.02em;
    }

    .fee-modal .btn-close {
        filter: invert(1) opacity(0.7);
    }

    .fee-modal .doctor-name-tag {
        font-size: 12px;
        color: rgba(255,255,255,0.45);
        margin-top: 2px;
    }

    .fee-modal .modal-body {
        padding: 24px;
    }

    .fee-modal .modal-footer {
        border-top: 1px solid #f1f5f9;
        padding: 16px 24px;
    }

    .fee-field-label {
        font-size: 12px;
        font-weight: 500;
        color: #475569;
        margin: 0 0 6px;
        display: block;
    }

    .fee-field-input {
        width: 100%;
        height: 44px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #f8fafc;
        padding: 0 14px 0 40px;
        font-size: 14px;
        font-family: inherit;
        color: #0f172a;
        outline: none;
        transition: border-color 0.15s, background 0.15s, box-shadow 0.15s;
    }

    .fee-field-input:focus {
        border-color: #2563EB;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
    }

    .fee-field-wrap {
        position: relative;
        margin-bottom: 16px;
    }

    .fee-field-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13px;
        font-weight: 600;
        pointer-events: none;
    }

    .fee-total-preview {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 4px;
    }

    .fee-total-label {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
    }

    .fee-total-value {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.03em;
    }

    .save-fee-btn {
        width: 100%;
        height: 46px;
        background: #2563EB;
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.15s, box-shadow 0.15s;
    }

    .save-fee-btn:hover {
        background: #1d4ed8;
        box-shadow: 0 4px 14px rgba(37,99,235,0.35);
    }

    @media (max-width: 768px) {
        .filter-bar { flex-direction: column; }
        .filter-search,
        .filter-select { width: 100%; }
        .filter-btn { width: 100%; justify-content: center; }
        .users-table th:nth-child(4),
        .users-table td:nth-child(4) { display: none; }
    }
</style>

<div class="users-wrap">

    <!-- ── HEADER ── -->
    <div class="page-header">
        <div class="page-header-left">
            <h1>Doctors Directory</h1>
            <p>Manage doctors, consultation fees, platform admin fees, and their access.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn-open-notify-modal" data-target="direct_token" style="height:38px; display:inline-flex; align-items:center; gap:6px; padding:0 14px; border-radius:8px; font-weight:600; font-size:13px; background:#fff; color:#334155; border:1px solid #CBD5E1; cursor:pointer;" title="Test any mobile device FCM registration token">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 2v7.31M14 9.3V1.99M8.5 2h7M14 9.3a6.5 6.5 0 1 1-4 0"/>
                </svg>
                🧪 Test Token
            </button>
            <button type="button" class="btn-open-notify-modal" data-target="all_doctors" style="height:38px; display:inline-flex; align-items:center; gap:6px; padding:0 16px; border-radius:8px; font-weight:600; font-size:13px; background:linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%); color:#fff; border:none; box-shadow:0 2px 6px rgba(79,70,229,0.3); cursor:pointer;" title="Broadcast push notification to doctors">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
                Send Notification
            </button>
            <a href="{{ route('admin.doctors.slots.overview') }}" style="text-decoration:none; height:38px; display:inline-flex; align-items:center; gap:6px; padding:0 16px; border-radius:8px; font-weight:600; font-size:13px; background:#7C3AED; color:#fff; transition: background 0.15s;" title="Create & Manage Slots for Doctors">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                Manage Slots
            </a>
            <a href="{{ route('admin.doctors.create') }}" style="text-decoration:none; height:38px; display:inline-flex; align-items:center; gap:6px; padding:0 16px; border-radius:8px; font-weight:600; font-size:13px; background:#2563EB; color:#fff; transition: background 0.15s;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Add Doctor
            </a>
            <div class="header-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                {{ $users->total() }} doctors total
            </div>
        </div>
    </div>

    <!-- ── FILTER BAR ── -->
    <form method="GET" action="{{ route('admin.users.doctorsindex') }}">
        <div class="filter-bar">

            <div class="filter-search">
                <span class="filter-search-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </span>
                <input
                    type="text"
                    name="search"
                    class="filter-input"
                    placeholder="Search by name or email…"
                    value="{{ request('search') }}"
                >
            </div>

            <select name="status" class="filter-select">
                <option value="">All Status</option>
                <option value="active"   {{ request('status') == 'active'   ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="blocked"  {{ request('status') == 'blocked'  ? 'selected' : '' }}>Blocked</option>
            </select>

            <button type="submit" class="filter-btn primary">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                </svg>
                Filter
            </button>

            <a href="{{ route('admin.users.doctorsindex') }}" class="filter-btn secondary">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/>
                </svg>
                Reset
            </a>

        </div>
    </form>

    <!-- ── TABLE CARD ── -->
    <div class="table-card">

        <div class="table-card-head">
            <div>
                <div class="table-card-head-title">Doctors Directory</div>
                <div class="table-card-head-count" id="doctorsCountText">
                    Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }} doctors
                </div>
            </div>

            <!-- Bulk Actions Toolbar -->
            <div id="bulkActionsBar" class="bulk-actions-wrap">
                <span class="badge-selected-count">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span id="bulkSelectedText">0 selected</span>
                </span>
                <button type="button" id="btnBulkDelete" class="btn-bulk-delete">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/>
                    </svg>
                    Delete Selected (<span id="bulkSelectedCount">0</span>)
                </button>
                <button type="button" id="btnDeselectAll" class="btn-bulk-cancel">
                    Deselect All
                </button>
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table class="users-table">
                <thead>
                    <tr>
                        <th style="width: 44px; text-align: center; padding: 10px 12px;">
                            <input type="checkbox" id="selectAllDoctors" class="styled-checkbox" title="Select / Deselect all on this page">
                        </th>
                        <th>#</th>
                        <th>User</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Doctor Fee</th>
                        <th>Admin Fee</th>
                        <th>Total Fee</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $key => $user)
                        <tr id="doctor-row-{{ $user->id }}">
                            <td style="text-align: center; padding: 13px 12px;">
                                <input type="checkbox" class="doctor-checkbox styled-checkbox" value="{{ $user->id }}" data-name="{{ $user->name }}">
                            </td>
                            <td style="color: #94a3b8; font-size: 12px;">
                                {{ $users->firstItem() + $key }}
                            </td>

                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar {{ $user->role }}">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="user-name">{{ $user->name }}</div>
                                        <div class="user-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <td style="color: #64748b;">
                                {{ $user->phone ?? '—' }}
                            </td>

                            <td>
                                <span class="role-badge {{ $user->role }}">{{ ucfirst($user->role) }}</span>
                            </td>

                            <td>
                                @if($user->status == 'blocked')
                                    <span class="status-badge blocked">Blocked</span>
                                @else
                                    <div class="d-flex align-items-center gap-2">
                                        <label class="switch" title="{{ $user->status == 'active' ? 'Active – click to deactivate' : 'Inactive – click to activate' }}">
                                            <input
                                                type="checkbox"
                                                class="toggle-status"
                                                data-id="{{ $user->id }}"
                                                {{ $user->status == 'active' ? 'checked' : '' }}
                                            >
                                            <span class="slider"></span>
                                        </label>
                                        <span class="status-pill" id="status-badge-{{ $user->id }}"
                                            style="{{ $user->status == 'active' ? 'background:#DCFCE7;color:#15803D;border:1px solid #BBF7D0;' : 'background:#F1F5F9;color:#64748B;border:1px solid #E2E8F0;' }} font-size: 11px; font-weight: 700; padding: 2px 7px; border-radius: 6px; letter-spacing: 0.02em;">
                                            {{ $user->status == 'active' ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <td>
                                @if($user->fee && $user->fee->doctor_fee > 0)
                                    <span class="fee-val" style="font-weight: 700; color: #1e293b;">₹{{ number_format($user->fee->doctor_fee, 2) }}</span>
                                @else
                                    <span class="fee-na">—</span>
                                @endif
                            </td>

                            <td>
                                @if($user->fee && $user->fee->admin_fee > 0)
                                    @if(($user->fee->admin_fee_type ?? 'fixed') === 'percentage')
                                        <span class="fee-val" style="color: #d97706; font-weight: 700;">{{ (float) $user->fee->admin_fee }}%</span>
                                        <div style="font-size: 11px; color: #64748b; margin-top: 1px;">(₹{{ number_format($user->fee->getAdminFeeAmount(), 2) }})</div>
                                    @else
                                        <span class="fee-val" style="color: #d97706; font-weight: 700;">₹{{ number_format($user->fee->admin_fee, 2) }}</span>
                                    @endif
                                @else
                                    <span class="fee-na">—</span>
                                @endif
                            </td>

                            <td>
                                @if($user->fee && $user->fee->getPerAppointmentTotal() > 0)
                                    <span class="fee-val" style="color: #059669; font-weight: 800; font-size: 13.5px;">₹{{ number_format($user->fee->getPerAppointmentTotal(), 2) }}</span>
                                    <div style="font-size: 10.5px; color: #64748b; margin-top: 1px; white-space: nowrap;">
                                        ₹{{ number_format($user->fee->doctor_fee, 0) }} + ₹{{ number_format($user->fee->getAdminFeeAmount(), 0) }}
                                    </div>
                                @else
                                    <span class="fee-na">—</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1 align-items-center flex-wrap" id="actions-{{ $user->id }}" style="max-width: 150px;">
                                    <a href="{{ route('admin.doctors.edit',$user->id) }}" class="act-btn"
                                       style="background:#FEF3C7;color:#92400E;border:1px solid #FCD34D;text-decoration:none;width:32px;height:32px;padding:0;justify-content:center;"
                                       title="Edit Doctor">
                                        ✏️
                                    </a>

                                    <a href="{{ route('admin.doctors.show', $user->id) }}"
                                       class="act-btn"
                                       style="background:#ECFDF5;color:#059669;border:1px solid #A7F3D0;text-decoration:none;width:32px;height:32px;padding:0;justify-content:center;"
                                       title="View Details">
                                        👁
                                    </a>

                                    <!-- Payments -->
                                    <a href="{{ route('admin.doctors.payments', $user->id) }}"
                                       class="act-btn"
                                       style="background:#EFF6FF;color:#2563EB;border:1px solid #BFDBFE;text-decoration:none;width:32px;height:32px;padding:0;justify-content:center;"
                                       title="Payments">
                                        💰
                                    </a>

                                    <!-- Doctor Slots -->
                                    <a href="{{ route('admin.doctors.slots', $user->id) }}"
                                       class="act-btn"
                                       style="background:#F5F3FF;color:#7C3AED;border:1px solid #DDD6FE;text-decoration:none;width:32px;height:32px;padding:0;justify-content:center;"
                                       title="Manage Slots">
                                        📅
                                    </a>

                                    <button
                                        class="act-btn fee open-fee-modal"
                                        data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}"
                                        style="width:32px;height:32px;padding:0;justify-content:center;"
                                        title="Set Fee"
                                    >
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                        </svg>
                                    </button>

                                    <!-- Inactive / Active Option Button -->
                                    <button
                                        type="button"
                                        class="act-btn btn-status-toggle"
                                        id="btn-status-toggle-{{ $user->id }}"
                                        data-id="{{ $user->id }}"
                                        style="width:32px;height:32px;padding:0;justify-content:center;{{ $user->status == 'active' ? 'background:#FFF1F2;color:#BE123C;border:1px solid #FECDD3;' : 'background:#F0FDF4;color:#15803D;border:1px solid #BBF7D0;' }}"
                                        title="{{ $user->status == 'active' ? 'Mark as Inactive' : 'Mark as Active' }}"
                                    >
                                        {{ $user->status == 'active' ? '⏸️' : '▶️' }}
                                    </button>

                                    <!-- Send Push Notification to Doctor -->
                                    <button
                                        type="button"
                                        class="act-btn btn-notify-user"
                                        data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}"
                                        data-role="Doctor"
                                        style="background:#EEF2FF;color:#4F46E5;border:1px solid #C7D2FE;width:32px;height:32px;padding:0;justify-content:center;"
                                        title="Send Notification"
                                    >
                                        🔔
                                    </button>

                                    <!-- Delete Doctor Option -->
                                    <button
                                        type="button"
                                        class="act-btn btn-delete-doctor"
                                        data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}"
                                        style="background:#FEF2F2;color:#DC2626;border:1px solid #FCA5A5;width:32px;height:32px;padding:0;justify-content:center;"
                                        title="Delete Doctor"
                                    >
                                        🗑️
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" style="text-align: center; padding: 36px 20px; color: #94a3b8; font-size: 13px;">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="display: block; margin: 0 auto 10px;">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                                No users found matching your filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination-wrap">
            <div class="pagination-info">
                Page {{ $users->currentPage() }} of {{ $users->lastPage() }}
            </div>
            {{ $users->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

<!-- ── FEE MODAL ── -->
<div class="modal fade fee-modal" id="feeModal" tabindex="-1" aria-labelledby="feeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="feeModalLabel">Set Appointment Fee</h5>
                    <div class="doctor-name-tag" id="feeModalDoctorName"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="feeForm">
                    <input type="hidden" name="doctor_id" id="doctor_id">

                    <div class="fee-field-wrap mb-3">
                        <label class="fee-field-label" for="doctor_fee">Doctor Fee (₹)</label>
                        <span class="fee-field-icon">₹</span>
                        <input
                            type="number"
                            name="doctor_fee"
                            id="doctor_fee"
                            class="fee-field-input"
                            placeholder="0"
                            min="0"
                            step="0.01"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="fee-field-label d-block mb-1" for="admin_fee_type">Physiopii / Admin Fee Type</label>
                        <select name="admin_fee_type" id="admin_fee_type" class="form-select form-select-sm" style="border-radius: 9px; font-weight: 600;">
                            <option value="fixed">Fixed Amount (₹)</option>
                            <option value="percentage">Percentage (%)</option>
                        </select>
                    </div>

                    <div class="fee-field-wrap mb-3">
                        <label class="fee-field-label" for="admin_fee">Physiopii / Admin Fee</label>
                        <span class="fee-field-icon" id="adminFeeIcon">₹</span>
                        <input
                            type="number"
                            name="admin_fee"
                            id="admin_fee"
                            class="fee-field-input"
                            placeholder="0"
                            min="0"
                            step="0.01"
                        >
                    </div>

                    <div class="fee-total-preview p-3 rounded-3" style="background: #f0fdf4; border: 1px solid #bbf7d0;">
                        <div class="d-flex justify-content-between mb-1" style="font-size: 13px; color: #166534;">
                            <span>Single Session Rate:</span>
                            <strong id="feeTotalPreview">₹0</strong>
                        </div>
                        <div class="d-flex justify-content-between" style="font-size: 12.5px; color: #15803d; border-top: 1px dashed #86efac; padding-top: 4px;">
                            <span>5-Session Package:</span>
                            <strong id="feePackagePreview">₹0</strong>
                        </div>
                    </div>

                </form>
            </div>

            <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 16px 24px;">
                <button type="button" id="saveFeeBtn" class="save-fee-btn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    Save Fee
                </button>
            </div>

        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const modal = new bootstrap.Modal(document.getElementById('feeModal'));

    // ── Live total preview ──────────────────────────
    function updateTotal() {
        const df = parseFloat(document.getElementById('doctor_fee').value) || 0;
        const af = parseFloat(document.getElementById('admin_fee').value) || 0;
        const type = document.getElementById('admin_fee_type').value;

        let effectiveAdmin = af;
        if (type === 'percentage') {
            effectiveAdmin = (df * af) / 100;
            document.getElementById('adminFeeIcon').textContent = '%';
        } else {
            document.getElementById('adminFeeIcon').textContent = '₹';
        }

        const singleTotal = df + effectiveAdmin;
        const packageTotal = singleTotal * 5;

        document.getElementById('feeTotalPreview').textContent = '₹' + Math.round(singleTotal).toLocaleString('en-IN');
        document.getElementById('feePackagePreview').textContent = '₹' + Math.round(packageTotal).toLocaleString('en-IN');
    }

    document.getElementById('doctor_fee').addEventListener('input', updateTotal);
    document.getElementById('admin_fee').addEventListener('input',  updateTotal);
    document.getElementById('admin_fee_type').addEventListener('change', updateTotal);

    // ── Open fee modal ──────────────────────────────
    document.querySelectorAll('.open-fee-modal').forEach(btn => {
        btn.addEventListener('click', function () {

            const userId   = this.dataset.id;
            const userName = this.dataset.name;

            document.getElementById('doctor_id').value         = userId;
            document.getElementById('feeModalDoctorName').textContent = 'Dr. ' + userName;
            document.getElementById('doctor_fee').value        = '';
            document.getElementById('admin_fee').value         = '';
            document.getElementById('admin_fee_type').value    = 'fixed';
            document.getElementById('feeTotalPreview').textContent = '₹0';
            document.getElementById('feePackagePreview').textContent = '₹0';

            fetch(`/admin/fees/${userId}`)
                .then(res => res.json())
                .then(data => {
                    const fee = data.data;
                    if (fee) {
                        document.getElementById('doctor_fee').value = fee.doctor_fee || '';
                        document.getElementById('admin_fee').value  = fee.admin_fee  || '';
                        if (fee.admin_fee_type) {
                            document.getElementById('admin_fee_type').value = fee.admin_fee_type;
                        }
                        updateTotal();
                    }
                })
                .catch(() => {});

            modal.show();
        });
    });

    // ── Save fee ────────────────────────────────────
    document.getElementById('saveFeeBtn').addEventListener('click', function () {

        const form     = document.getElementById('feeForm');
        const formData = new FormData(form);
        const btn      = this;

        btn.disabled    = true;
        btn.textContent = 'Saving…';

        fetch("{{ route('admin.fees.store') }}", {
            method:  "POST",
            headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" },
            body:    formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                modal.hide();
                Swal.fire({
                    icon:              'success',
                    title:             'Fee saved',
                    text:              data.message || 'Appointment fee updated successfully.',
                    confirmButtonColor: '#2563EB',
                    customClass:       { popup: 'swal-inter' }
                }).then(() => location.reload());
            } else {
                Swal.fire({
                    icon:              'error',
                    title:             'Could not save',
                    text:              data.message || 'Please try again.',
                    confirmButtonColor: '#2563EB'
                });
            }
        })
        .catch(() => {
            Swal.fire({ icon: 'error', title: 'Network error', text: 'Please try again.' });
        })
        .finally(() => {
            btn.disabled    = false;
            btn.innerHTML   = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Save Fee';
        });
    });

    // ── Status Helpers & Handlers ──────────────────
    function updateStatusUI(userId, newStatus) {
        const checkbox  = document.querySelector(`.toggle-status[data-id="${userId}"]`);
        const badge     = document.getElementById(`status-badge-${userId}`);
        const statusBtn = document.getElementById(`btn-status-toggle-${userId}`);

        if (checkbox) {
            checkbox.checked = (newStatus === 'active');
        }

        if (badge) {
            if (newStatus === 'active') {
                badge.textContent = 'Active';
                badge.style.background = '#DCFCE7';
                badge.style.color = '#15803D';
                badge.style.borderColor = '#BBF7D0';
            } else {
                badge.textContent = 'Inactive';
                badge.style.background = '#F1F5F9';
                badge.style.color = '#64748B';
                badge.style.borderColor = '#E2E8F0';
            }
        }

        if (statusBtn) {
            if (newStatus === 'active') {
                statusBtn.textContent = '⏸️';
                statusBtn.style.background = '#FFF1F2';
                statusBtn.style.color = '#BE123C';
                statusBtn.style.borderColor = '#FECDD3';
                statusBtn.title = 'Mark as Inactive';
            } else {
                statusBtn.textContent = '▶️';
                statusBtn.style.background = '#F0FDF4';
                statusBtn.style.color = '#15803D';
                statusBtn.style.borderColor = '#BBF7D0';
                statusBtn.title = 'Mark as Active';
            }
        }
    }

    function doToggleStatus(userId, checkbox = null) {
        fetch(`/admin/users/toggle-status/${userId}`, {
            method:  "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept":       "application/json"
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                updateStatusUI(userId, data.status);
                Swal.fire({
                    toast:            true,
                    position:         'top-end',
                    icon:             'success',
                    title:            data.status === 'active' ? 'Doctor marked as Active' : 'Doctor marked as Inactive',
                    showConfirmButton: false,
                    timer:            1800,
                    timerProgressBar: true,
                    customClass:      { popup: 'swal-inter' }
                });
            } else {
                if (checkbox) checkbox.checked = !checkbox.checked;
                Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Could not update status.' });
            }
        })
        .catch(() => {
            if (checkbox) checkbox.checked = !checkbox.checked;
            Swal.fire({ icon: 'error', title: 'Something went wrong', text: 'Please try again.' });
        });
    }

    // Toggle status switch change
    document.querySelectorAll('.toggle-status').forEach(function (toggle) {
        toggle.addEventListener('change', function () {
            doToggleStatus(this.dataset.id, this);
        });
    });

    // Inactive / Activate button click
    document.querySelectorAll('.btn-status-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            doToggleStatus(this.dataset.id);
        });
    });

    // ── Delete Doctor Handler ────────────────────────
    document.querySelectorAll('.btn-delete-doctor').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const doctorId   = this.dataset.id;
            const doctorName = this.dataset.name || 'this doctor';
            const tr         = this.closest('tr');

            Swal.fire({
                title: `Delete ${doctorName}?`,
                text: 'Are you sure you want to delete this doctor? All related doctor records will be permanently removed.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC2626',
                cancelButtonColor: '#64748B',
                confirmButtonText: 'Yes, delete doctor',
                cancelButtonText: 'Cancel',
                customClass: { popup: 'swal-inter' }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deleting doctor…',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    fetch(`/admin/doctors/${doctorId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Accept':       'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: data.message || 'Doctor deleted successfully.',
                                timer: 1800,
                                showConfirmButton: false,
                                customClass: { popup: 'swal-inter' }
                            });
                            if (tr) {
                                tr.style.transition = 'all 0.3s ease';
                                tr.style.opacity    = '0';
                                tr.style.transform  = 'scale(0.95)';
                                setTimeout(() => tr.remove(), 320);
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Cannot Delete',
                                text: data.message || 'Could not delete doctor.',
                                confirmButtonColor: '#2563EB'
                            });
                        }
                    })
                    .catch(() => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong while deleting. Please try again.',
                            confirmButtonColor: '#2563EB'
                        });
                    });
                }
            });
        });
    });

    // ── Bulk Selection & Bulk Delete Handlers ─────────
    const selectAllCheckbox = document.getElementById('selectAllDoctors');
    const doctorCheckboxes  = document.querySelectorAll('.doctor-checkbox');
    const bulkActionsBar    = document.getElementById('bulkActionsBar');
    const bulkSelectedText  = document.getElementById('bulkSelectedText');
    const bulkSelectedCount = document.getElementById('bulkSelectedCount');
    const btnBulkDelete     = document.getElementById('btnBulkDelete');
    const btnDeselectAll    = document.getElementById('btnDeselectAll');

    function getSelectedCheckboxes() {
        return Array.from(document.querySelectorAll('.doctor-checkbox:checked'));
    }

    function updateBulkActionsState() {
        const checkedList = getSelectedCheckboxes();
        const count = checkedList.length;
        const total = document.querySelectorAll('.doctor-checkbox').length;

        if (bulkSelectedCount) bulkSelectedCount.textContent = count;
        if (bulkSelectedText) {
            bulkSelectedText.textContent = count === 1 ? '1 doctor selected' : `${count} doctors selected`;
        }

        if (count > 0) {
            bulkActionsBar.classList.add('active');
        } else {
            bulkActionsBar.classList.remove('active');
        }

        // Update row highlight
        document.querySelectorAll('.doctor-checkbox').forEach(cb => {
            const tr = cb.closest('tr');
            if (tr) {
                if (cb.checked) {
                    tr.classList.add('row-selected');
                } else {
                    tr.classList.remove('row-selected');
                }
            }
        });

        // Update select all checkbox state
        if (selectAllCheckbox) {
            if (count === 0) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
            } else if (count === total && total > 0) {
                selectAllCheckbox.checked = true;
                selectAllCheckbox.indeterminate = false;
            } else {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = true;
            }
        }
    }

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function () {
            const isChecked = this.checked;
            document.querySelectorAll('.doctor-checkbox').forEach(cb => {
                cb.checked = isChecked;
            });
            updateBulkActionsState();
        });
    }

    document.querySelectorAll('.doctor-checkbox').forEach(cb => {
        cb.addEventListener('change', function () {
            updateBulkActionsState();
        });
    });

    if (btnDeselectAll) {
        btnDeselectAll.addEventListener('click', function () {
            document.querySelectorAll('.doctor-checkbox').forEach(cb => {
                cb.checked = false;
            });
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
            }
            updateBulkActionsState();
        });
    }

    if (btnBulkDelete) {
        btnBulkDelete.addEventListener('click', function () {
            const checkedList = getSelectedCheckboxes();
            const count = checkedList.length;

            if (count === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'No Selection',
                    text: 'Please select at least one doctor to delete.',
                    confirmButtonColor: '#2563EB',
                    customClass: { popup: 'swal-inter' }
                });
                return;
            }

            const doctorIds = checkedList.map(cb => cb.value);

            Swal.fire({
                title: count === 1 ? 'Delete 1 Doctor?' : `Delete ${count} Doctors?`,
                html: `Are you sure you want to permanently delete <strong>${count} selected doctor(s)</strong>?<br><br><span style="color:#DC2626;font-size:12.5px;">⚠️ All associated profiles, consultation fees, slots, and records will be permanently removed. This cannot be undone.</span>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC2626',
                cancelButtonColor: '#64748B',
                confirmButtonText: count === 1 ? 'Yes, delete doctor' : `Yes, delete ${count} doctors`,
                cancelButtonText: 'Cancel',
                customClass: { popup: 'swal-inter' }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: `Deleting ${count} doctor(s)…`,
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    fetch('/admin/doctors/bulk-delete', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Accept':       'application/json'
                        },
                        body: JSON.stringify({ doctor_ids: doctorIds })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: data.message || `Successfully deleted ${count} doctor(s).`,
                                timer: 1800,
                                showConfirmButton: false,
                                customClass: { popup: 'swal-inter' }
                            });

                            // Animate removal of selected rows
                            checkedList.forEach(cb => {
                                const tr = cb.closest('tr');
                                if (tr) {
                                    tr.style.transition = 'all 0.3s ease';
                                    tr.style.opacity    = '0';
                                    tr.style.transform  = 'scale(0.95)';
                                    setTimeout(() => tr.remove(), 320);
                                }
                            });

                            // Reset bulk action bar
                            setTimeout(() => {
                                updateBulkActionsState();
                                const remainingRows = document.querySelectorAll('.doctor-checkbox').length;
                                if (remainingRows === 0) {
                                    window.location.reload();
                                }
                            }, 350);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Bulk Delete Failed',
                                text: data.message || 'Could not delete selected doctors.',
                                confirmButtonColor: '#2563EB',
                                customClass: { popup: 'swal-inter' }
                            });
                        }
                    })
                    .catch(() => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong while deleting. Please try again.',
                            confirmButtonColor: '#2563EB',
                            customClass: { popup: 'swal-inter' }
                        });
                    });
                }
            });
        });
    }

});
</script>

<style>
    .swal-inter { font-family: 'Inter', 'Poppins', sans-serif !important; }
</style>

@include('admin.partials.send-notification-modal')

@endsection