@extends('admin.layouts.admin')

@section('content')
<div style="font-family: 'Inter', 'Poppins', sans-serif; padding-bottom: 40px;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 700; color: #0F172A; margin: 0 0 3px;">Edit Invoice {{ $invoice->bill_no }}</h1>
            <p style="font-size: 13px; color: #64748B; margin: 0;">Update sessions, rate, discount, or recipient details.</p>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('admin.invoices.show', $invoice->id) }}" class="btn btn-light" style="border-radius: 9px; border: 1px solid #CBD5E1; font-size: 13px; font-weight: 600;">
                View Invoice
            </a>
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-light" style="border-radius: 9px; border: 1px solid #CBD5E1; font-size: 13px; font-weight: 600;">
                &larr; All Invoices
            </a>
        </div>
    </div>

    <form action="{{ route('admin.invoices.update', $invoice->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.invoices._form')

        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <a href="{{ route('admin.invoices.show', $invoice->id) }}" class="btn btn-light" style="border-radius: 10px; border: 1px solid #CBD5E1; padding: 10px 20px; font-weight: 600;">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary" style="border-radius: 10px; padding: 10px 24px; font-weight: 600; background: #2563EB; border: none;">
                Update Invoice
            </button>
        </div>
    </form>
</div>
@endsection
