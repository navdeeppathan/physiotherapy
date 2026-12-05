@extends('admin.layouts.admin')

@section('content')
<style>
    .inv-wrap { font-family: 'Inter', 'Poppins', sans-serif; padding-bottom: 40px; }
    .inv-header {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 12px; margin-bottom: 22px;
    }
    .inv-header h1 { font-size: 22px; font-weight: 700; color: #0F172A; margin: 0 0 3px; }
    .inv-header p { font-size: 13px; color: #64748B; margin: 0; }
    .btn-create-inv {
        display: inline-flex; align-items: center; gap: 7px;
        background: #2563EB; color: #fff; text-decoration: none;
        padding: 10px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 600;
        box-shadow: 0 3px 10px rgba(37,99,235,0.25); transition: background 0.15s;
    }
    .btn-create-inv:hover { background: #1D4ED8; color: #fff; }
    .inv-filter-bar {
        background: #fff; border: 1px solid #E2E8F0; border-radius: 12px;
        padding: 14px 16px; margin-bottom: 18px;
        display: flex; flex-wrap: wrap; gap: 10px; align-items: center;
    }
    .inv-card {
        background: #fff; border: 1px solid #E2E8F0; border-radius: 14px; overflow: hidden;
    }
    .inv-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .inv-table th {
        background: #F8FAFC; color: #475569; font-weight: 700; font-size: 11.5px;
        text-transform: uppercase; letter-spacing: 0.04em;
        padding: 12px 14px; border-bottom: 1px solid #E2E8F0; text-align: left;
    }
    .inv-table td {
        padding: 13px 14px; border-bottom: 1px solid #F1F5F9; vertical-align: middle; color: #1E293B;
    }
    .inv-table tr:hover td { background: #FAFBFD; }
    .badge-type {
        display: inline-block; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 700;
    }
    .badge-patient { background: #DBEAFE; color: #1D4ED8; }
    .badge-doctor { background: #EDE9FE; color: #6D28D9; }
    .badge-hospital { background: #FEF3C7; color: #B45309; }
    .act-btn {
        display: inline-flex; align-items: center; gap: 4px; padding: 5px 10px;
        border-radius: 7px; font-size: 12px; font-weight: 600; text-decoration: none;
        border: 1px solid transparent; cursor: pointer;
    }
    .act-view { background: #EFF6FF; color: #1D4ED8; border-color: #BFDBFE; }
    .act-pdf  { background: #ECFDF5; color: #047857; border-color: #A7F3D0; }
    .act-edit { background: #FFFBEB; color: #B45309; border-color: #FDE68A; }
    .act-del  { background: #FEF2F2; color: #DC2626; border-color: #FECACA; }
</style>

<div class="inv-wrap">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="inv-header">
        <div>
            <h1>Invoices (Bill of Supply)</h1>
            <p>Create, view, edit, and download PDF Bills of Supply for patients, doctors, or hospitals.</p>
        </div>
        <a href="{{ route('admin.invoices.create') }}" class="btn-create-inv">
            + Create Invoice
        </a>
    </div>

    <form method="GET" action="{{ route('admin.invoices.index') }}" class="inv-filter-bar">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
               placeholder="Search by Bill No, Patient, Hospital, Contact..."
               style="max-width: 320px; height: 38px; border-radius: 8px; font-size: 13px;">
        <select name="billed_for_type" class="form-select" style="max-width: 190px; height: 38px; border-radius: 8px; font-size: 13px;">
            <option value="">All Types</option>
            <option value="patient" {{ request('billed_for_type') === 'patient' ? 'selected' : '' }}>Patient</option>
            <option value="doctor" {{ request('billed_for_type') === 'doctor' ? 'selected' : '' }}>Doctor</option>
            <option value="hospital" {{ request('billed_for_type') === 'hospital' ? 'selected' : '' }}>Hospital / Clinic</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm" style="height: 38px; padding: 0 16px; border-radius: 8px; font-weight: 600;">
            Filter
        </button>
        @if(request('search') || request('billed_for_type'))
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-light btn-sm" style="height: 38px; display: inline-flex; align-items: center; padding: 0 14px; border-radius: 8px; border: 1px solid #CBD5E1;">
                Reset
            </a>
        @endif
    </form>

    <div class="inv-card">
        <div class="table-responsive">
            <table class="inv-table">
                <thead>
                    <tr>
                        <th>Bill No.</th>
                        <th>Date</th>
                        <th>Billed For</th>
                        <th>Recipient / Patient</th>
                        <th>Sessions &times; Rate</th>
                        <th>Discount</th>
                        <th>Net Payable</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        @php
                            $totalSessions = $inv->items->sum('sessions');
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('admin.invoices.show', $inv->id) }}" style="font-weight: 700; color: #0D679B; text-decoration: none;">
                                    {{ $inv->bill_no }}
                                </a>
                            </td>
                            <td>{{ $inv->bill_date ? $inv->bill_date->format('d-m-Y') : '-' }}</td>
                            <td>
                                <span class="badge-type badge-{{ $inv->billed_for_type }}">
                                    {{ ucfirst($inv->billed_for_type) }}
                                </span>
                                @if($inv->billed_for_type === 'doctor' && $inv->doctor)
                                    <div style="font-size: 11px; color: #64748B; margin-top: 2px;">Dr. {{ $inv->doctor->name }}</div>
                                @elseif($inv->billed_for_type === 'hospital' && $inv->hospital_or_clinic_name)
                                    <div style="font-size: 11px; color: #64748B; margin-top: 2px;">{{ $inv->hospital_or_clinic_name }}</div>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #0F172A;">{{ $inv->patient_name }}</div>
                                @if($inv->contact)
                                    <div style="font-size: 11.5px; color: #64748B;">{{ $inv->contact }}</div>
                                @endif
                            </td>
                            <td>
                                <div>{{ $totalSessions }} session(s)</div>
                                <div style="font-size: 11.5px; color: #64748B;">Subtotal: &#8377;{{ number_format((float)$inv->subtotal, 2) }}</div>
                            </td>
                            <td>&#8377;{{ number_format((float)$inv->discount, 2) }}</td>
                            <td style="font-weight: 700; color: #0F172A;">&#8377;{{ number_format((float)$inv->net_amount, 2) }}</td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('admin.invoices.show', $inv->id) }}" class="act-btn act-view">View</a>
                                <a href="{{ route('admin.invoices.download', $inv->id) }}" class="act-btn act-pdf">Download PDF</a>
                                <a href="{{ route('admin.invoices.edit', $inv->id) }}" class="act-btn act-edit">Edit</a>
                                <form action="{{ route('admin.invoices.destroy', $inv->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete invoice {{ $inv->bill_no }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="act-btn act-del">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 36px 16px; color: #64748B;">
                                No invoices created yet. Click <strong>+ Create Invoice</strong> to generate your first Bill of Supply.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($invoices->hasPages())
            <div style="padding: 14px 16px; border-top: 1px solid #F1F5F9;">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
