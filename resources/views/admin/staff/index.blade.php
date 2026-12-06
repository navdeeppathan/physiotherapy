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
            <h1 style="font-size: 22px; font-weight: 700; color: #0F172A; margin: 0 0 3px;">Sales &amp; Telecaller Team</h1>
            <p style="font-size: 13px; color: #64748B; margin: 0;">Create logins for Field Sales Reps (PWA App) and Telecallers.</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal"
                style="border-radius: 10px; font-weight: 600; background: #2563EB; border: none; padding: 10px 18px;">
            + Add Sales / Telecaller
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
                        <option value="sales" {{ request('role') === 'sales' ? 'selected' : '' }}>Field Sales (PWA)</option>
                        <option value="telecaller" {{ request('role') === 'telecaller' ? 'selected' : '' }}>Telecaller</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm rounded-3 px-3">Filter</button>
                    <a href="{{ route('admin.staff.index') }}" class="btn btn-light btn-sm rounded-3 border">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Name</th>
                        <th>Role</th>
                        <th>Phone / Email</th>
                        <th>Assigned Hospital</th>
                        <th>Portal Login URL</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staff as $member)
                        <tr>
                            <td class="ps-4 fw-semibold text-dark">{{ $member->name }}</td>
                            <td>
                                @if($member->role === 'sales')
                                    <span class="badge rounded-pill" style="background:#EDE9FE; color:#6D28D9;">Field Sales (PWA)</span>
                                @else
                                    <span class="badge rounded-pill" style="background:#DBEAFE; color:#1D4ED8;">Telecaller</span>
                                @endif
                            </td>
                            <td>
                                <div>{{ $member->phone }}</div>
                                <div class="text-muted small">{{ $member->email }}</div>
                            </td>
                            <td>{{ $member->assigned_hospital ?: '—' }}</td>
                            <td>
                                <code class="small">{{ $member->role === 'sales' ? url('/sales') : url('/telecaller') }}</code>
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
                                        data-status="{{ $member->status }}">
                                    Edit
                                </button>
                                <form action="{{ route('admin.staff.destroy', $member->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete {{ $member->name }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-5 text-muted">No Sales or Telecaller accounts yet. Click "+ Add Sales / Telecaller" to create one.</td></tr>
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
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Add Sales / Telecaller</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.staff.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Role *</label>
                        <select name="role" id="add_staff_role" class="form-select rounded-3" required>
                            <option value="sales">Field Sales Executive (External Hospital PWA)</option>
                            <option value="telecaller">Telecaller (Follow-ups &amp; Booking)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Name *</label>
                        <input type="text" name="name" class="form-control rounded-3" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Phone *</label>
                            <input type="text" name="phone" class="form-control rounded-3" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Email *</label>
                            <input type="email" name="email" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="mb-3" id="add_hospital_wrap">
                        <label class="form-label small fw-semibold">Assigned Hospital (for Sales Rep)</label>
                        <input type="text" name="assigned_hospital" class="form-control rounded-3" placeholder="e.g. Lifeline Hospital">
                    </div>
                    <div class="mb-1">
                        <label class="form-label small fw-semibold">Password *</label>
                        <input type="password" name="password" class="form-control rounded-3" minlength="6" required>
                    </div>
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
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Staff Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editStaffForm" action="" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Role *</label>
                            <select name="role" id="edit_staff_role" class="form-select rounded-3" required>
                                <option value="sales">Field Sales</option>
                                <option value="telecaller">Telecaller</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Status *</label>
                            <select name="status" id="edit_staff_status" class="form-select rounded-3" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Name *</label>
                        <input type="text" name="name" id="edit_staff_name" class="form-control rounded-3" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Phone *</label>
                            <input type="text" name="phone" id="edit_staff_phone" class="form-control rounded-3" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Email *</label>
                            <input type="email" name="email" id="edit_staff_email" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Assigned Hospital</label>
                        <input type="text" name="assigned_hospital" id="edit_staff_hospital" class="form-control rounded-3">
                    </div>
                    <div class="mb-1">
                        <label class="form-label small fw-semibold">New Password (leave blank to keep)</label>
                        <input type="password" name="password" class="form-control rounded-3" minlength="6">
                    </div>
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
document.querySelectorAll('.btn-edit-staff').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('editStaffForm').action = this.dataset.action;
        document.getElementById('edit_staff_name').value = this.dataset.name || '';
        document.getElementById('edit_staff_email').value = this.dataset.email || '';
        document.getElementById('edit_staff_phone').value = this.dataset.phone || '';
        document.getElementById('edit_staff_role').value = this.dataset.role || 'sales';
        document.getElementById('edit_staff_hospital').value = this.dataset.hospital || '';
        document.getElementById('edit_staff_status').value = this.dataset.status || 'active';
    });
});
</script>
@endsection
