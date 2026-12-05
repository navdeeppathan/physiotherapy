@extends('admin.layouts.admin')

@section('content')
<style>
    .invoice-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }
    .invoice-toolbar-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn-inv {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-inv-back { background: #fff; color: #334155; border: 1px solid #CBD5E1; }
    .btn-inv-back:hover { background: #F8FAFC; color: #0F172A; }
    .btn-inv-edit { background: #F59E0B; color: #fff; }
    .btn-inv-edit:hover { background: #D97706; color: #fff; }
    .btn-inv-print { background: #0F172A; color: #fff; }
    .btn-inv-print:hover { background: #1E293B; color: #fff; }
    .btn-inv-pdf { background: linear-gradient(135deg, #0D679B 0%, #2563EB 100%); color: #fff; box-shadow: 0 3px 10px rgba(37, 99, 235, 0.25); }
    .btn-inv-pdf:hover { opacity: 0.95; color: #fff; }

    .paper-frame {
        max-width: 820px;
        margin: 0 auto 30px;
        background: #fff;
        padding: 24px 28px;
        border-radius: 12px;
        border: 1px solid #E2E8F0;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 8mm 10mm;
        }
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }
        body {
            background: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .sidebar, .topbar, header.topbar, .top-navbar, .mobile-overlay, .invoice-toolbar, .alert {
            display: none !important;
        }
        .main-content, .content-area {
            margin: 0 !important;
            margin-left: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .paper-frame {
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
        }
        .bos-sheet {
            font-size: 10px !important;
            line-height: 1.32 !important;
        }
    }
</style>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="invoice-toolbar">
    <div>
        <h1 style="font-size: 20px; font-weight: 700; color: #0F172A; margin: 0;">
            Invoice {{ $invoice->bill_no }}
        </h1>
        <p style="font-size: 13px; color: #64748B; margin: 2px 0 0;">
            Bill of Supply &middot; {{ ucfirst($invoice->billed_for_type) }} &middot; Net Payable: &#8377;{{ number_format((float)$invoice->net_amount, 2) }}
        </p>
    </div>
    <div class="invoice-toolbar-actions">
        <a href="{{ route('admin.invoices.index') }}" class="btn-inv btn-inv-back">
            &larr; All Invoices
        </a>
        <a href="{{ route('admin.invoices.edit', $invoice->id) }}" class="btn-inv btn-inv-edit">
            Edit Invoice
        </a>
        <button type="button" onclick="window.print()" class="btn-inv btn-inv-print">
            Print
        </button>
        <a href="{{ route('admin.invoices.download', $invoice->id) }}" class="btn-inv btn-inv-pdf">
            Download PDF
        </a>
    </div>
</div>

<div class="paper-frame">
    @include('admin.invoices._document', ['invoice' => $invoice, 'isPdf' => false])
</div>
@endsection
