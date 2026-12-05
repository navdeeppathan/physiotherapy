<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Validation\Rule;

class AdminInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureTablesExist();

        $query = Invoice::with(['items', 'doctor'])->latest('id');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('bill_no', 'like', "%{$search}%")
                    ->orWhere('patient_name', 'like', "%{$search}%")
                    ->orWhere('hospital_or_clinic_name', 'like', "%{$search}%")
                    ->orWhere('contact', 'like', "%{$search}%")
                    ->orWhere('practice_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('billed_for_type') && in_array($request->billed_for_type, ['patient', 'doctor', 'hospital'])) {
            $query->where('billed_for_type', $request->billed_for_type);
        }

        $invoices = $query->paginate(15)->withQueryString();

        return view('admin.invoices.index', compact('invoices'));
    }

    public function create()
    {
        $this->ensureTablesExist();

        $doctors = User::where('role', 'doctor')
            ->orderBy('name')
            ->get(['id', 'name', 'phone', 'email', 'address', 'city', 'state']);

        $nextNumber = (Invoice::max('id') ?? 0) + 2159;
        $defaultBillNo = 'OPD-' . $nextNumber;

        return view('admin.invoices.create', compact('doctors', 'defaultBillNo'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateInvoice($request);

        $invoice = DB::transaction(function () use ($validated) {
            $totals = $this->calculateTotals($validated['items'], (float) ($validated['discount'] ?? 0));

            $invoice = Invoice::create([
                'bill_no'                 => $validated['bill_no'],
                'bill_date'               => $validated['bill_date'],
                'billed_for_type'         => $validated['billed_for_type'],
                'doctor_id'               => $validated['billed_for_type'] === 'doctor' ? ($validated['doctor_id'] ?? null) : null,
                'hospital_or_clinic_name' => $validated['hospital_or_clinic_name'] ?? null,
                'practice_name'           => $validated['practice_name'],
                'practice_address'        => $validated['practice_address'] ?? null,
                'practice_contact'        => $validated['practice_contact'] ?? null,
                'practice_email'          => $validated['practice_email'] ?? null,
                'practice_gstin'          => $validated['practice_gstin'] ?? 'Not applicable / Unregistered — exempt supplies only',
                'header_gstrn'            => $validated['header_gstrn'] ?? '27AAQCM4347PIZL',
                'patient_name'            => $validated['patient_name'],
                'age_gender'              => $validated['age_gender'] ?? null,
                'contact'                 => $validated['contact'] ?? null,
                'place_of_supply'         => $validated['place_of_supply'] ?? 'Maharashtra',
                'address'                 => $validated['address'] ?? null,
                'subtotal'                => $totals['subtotal'],
                'discount'                => $totals['discount'],
                'net_amount'              => $totals['net_amount'],
                'signatory_label'         => $validated['signatory_label'] ?? 'Book My Rehab / Stamp',
                'notes'                   => $validated['notes'] ?? null,
                'created_by'              => Auth::id(),
            ]);

            foreach ($totals['items'] as $index => $item) {
                $invoice->items()->create([
                    'sort_order'  => $index + 1,
                    'description' => $item['description'],
                    'sac_hsn'     => $item['sac_hsn'],
                    'sessions'    => $item['sessions'],
                    'rate'        => $item['rate'],
                    'amount'      => $item['amount'],
                ]);
            }

            return $invoice;
        });

        return redirect()
            ->route('admin.invoices.show', $invoice->id)
            ->with('success', "Invoice {$invoice->bill_no} created successfully.");
    }

    public function show($id)
    {
        $invoice = Invoice::with(['items', 'doctor'])->findOrFail($id);

        return view('admin.invoices.show', compact('invoice'));
    }

    public function edit($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);
        $doctors = User::where('role', 'doctor')
            ->orderBy('name')
            ->get(['id', 'name', 'phone', 'email', 'address', 'city', 'state']);

        return view('admin.invoices.edit', compact('invoice', 'doctors'));
    }

    public function update(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);
        $validated = $this->validateInvoice($request, $invoice->id);

        DB::transaction(function () use ($invoice, $validated) {
            $totals = $this->calculateTotals($validated['items'], (float) ($validated['discount'] ?? 0));

            $invoice->update([
                'bill_no'                 => $validated['bill_no'],
                'bill_date'               => $validated['bill_date'],
                'billed_for_type'         => $validated['billed_for_type'],
                'doctor_id'               => $validated['billed_for_type'] === 'doctor' ? ($validated['doctor_id'] ?? null) : null,
                'hospital_or_clinic_name' => $validated['hospital_or_clinic_name'] ?? null,
                'practice_name'           => $validated['practice_name'],
                'practice_address'        => $validated['practice_address'] ?? null,
                'practice_contact'        => $validated['practice_contact'] ?? null,
                'practice_email'          => $validated['practice_email'] ?? null,
                'practice_gstin'          => $validated['practice_gstin'] ?? 'Not applicable / Unregistered — exempt supplies only',
                'header_gstrn'            => $validated['header_gstrn'] ?? '27AAQCM4347PIZL',
                'patient_name'            => $validated['patient_name'],
                'age_gender'              => $validated['age_gender'] ?? null,
                'contact'                 => $validated['contact'] ?? null,
                'place_of_supply'         => $validated['place_of_supply'] ?? 'Maharashtra',
                'address'                 => $validated['address'] ?? null,
                'subtotal'                => $totals['subtotal'],
                'discount'                => $totals['discount'],
                'net_amount'              => $totals['net_amount'],
                'signatory_label'         => $validated['signatory_label'] ?? 'Book My Rehab / Stamp',
                'notes'                   => $validated['notes'] ?? null,
            ]);

            $invoice->items()->delete();
            foreach ($totals['items'] as $index => $item) {
                $invoice->items()->create([
                    'sort_order'  => $index + 1,
                    'description' => $item['description'],
                    'sac_hsn'     => $item['sac_hsn'],
                    'sessions'    => $item['sessions'],
                    'rate'        => $item['rate'],
                    'amount'      => $item['amount'],
                ]);
            }
        });

        return redirect()
            ->route('admin.invoices.show', $invoice->id)
            ->with('success', "Invoice {$invoice->bill_no} updated successfully.");
    }

    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        $billNo = $invoice->bill_no;
        $invoice->delete();

        return redirect()
            ->route('admin.invoices.index')
            ->with('success', "Invoice {$billNo} deleted successfully.");
    }

    public function downloadPdf($id)
    {
        $invoice = Invoice::with(['items', 'doctor'])->findOrFail($id);
        $logoBase64 = $this->getLogoBase64();

        $pdf = Pdf::loadView('admin.invoices.pdf', [
            'invoice'    => $invoice,
            'logoBase64' => $logoBase64,
        ])->setPaper('a4', 'portrait')
          ->setOptions([
              'isHtml5ParserEnabled' => true,
              'isRemoteEnabled'      => true,
              'defaultFont'          => 'DejaVu Sans',
          ]);

        $safeFileName = preg_replace('/[^A-Za-z0-9\-_]/', '_', $invoice->bill_no) . '_Bill_of_Supply.pdf';

        return $pdf->download($safeFileName);
    }

    private function validateInvoice(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'bill_no'                 => ['required', 'string', 'max:50', Rule::unique('invoices', 'bill_no')->ignore($ignoreId)],
            'bill_date'               => ['required', 'date'],
            'billed_for_type'         => ['required', 'in:patient,doctor,hospital'],
            'doctor_id'               => ['nullable', 'exists:users,id'],
            'hospital_or_clinic_name' => ['nullable', 'string', 'max:191'],
            'practice_name'           => ['required', 'string', 'max:191'],
            'practice_address'        => ['nullable', 'string', 'max:500'],
            'practice_contact'        => ['nullable', 'string', 'max:50'],
            'practice_email'          => ['nullable', 'string', 'max:120'],
            'practice_gstin'          => ['nullable', 'string', 'max:191'],
            'header_gstrn'            => ['nullable', 'string', 'max:50'],
            'patient_name'            => ['required', 'string', 'max:191'],
            'age_gender'              => ['nullable', 'string', 'max:50'],
            'contact'                 => ['nullable', 'string', 'max:50'],
            'place_of_supply'         => ['nullable', 'string', 'max:100'],
            'address'                 => ['nullable', 'string', 'max:500'],
            'discount'                => ['nullable', 'numeric', 'min:0'],
            'signatory_label'         => ['nullable', 'string', 'max:191'],
            'notes'                   => ['nullable', 'string', 'max:1000'],
            'items'                   => ['required', 'array', 'min:1'],
            'items.*.description'     => ['required', 'string', 'max:255'],
            'items.*.sac_hsn'         => ['nullable', 'string', 'max:30'],
            'items.*.sessions'        => ['required', 'integer', 'min:1'],
            'items.*.rate'            => ['required', 'numeric', 'min:0'],
        ]);
    }

    private function calculateTotals(array $rawItems, float $discount): array
    {
        $items = [];
        $subtotal = 0.0;

        foreach ($rawItems as $row) {
            $sessions = max(1, (int) $row['sessions']);
            $rate = round((float) $row['rate'], 2);
            $amount = round($sessions * $rate, 2);
            $subtotal += $amount;

            $items[] = [
                'description' => trim($row['description']),
                'sac_hsn'     => trim($row['sac_hsn'] ?? '9993') ?: '9993',
                'sessions'    => $sessions,
                'rate'        => $rate,
                'amount'      => $amount,
            ];
        }

        $discount = round(max(0, $discount), 2);
        $netAmount = round(max(0, $subtotal - $discount), 2);

        return [
            'items'      => $items,
            'subtotal'   => round($subtotal, 2),
            'discount'   => $discount,
            'net_amount' => $netAmount,
        ];
    }

    private function getLogoBase64(): ?string
    {
        foreach (['logos.png', 'logo.png', 'assets/img/logo.png'] as $rel) {
            $path = public_path($rel);
            if (file_exists($path)) {
                $mime = mime_content_type($path) ?: 'image/png';
                return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
            }
        }
        return null;
    }

    private function ensureTablesExist(): void
    {
        if (!Schema::hasTable('invoices')) {
            Schema::create('invoices', function (Blueprint $table) {
                $table->id();
                $table->string('bill_no')->unique();
                $table->date('bill_date');
                $table->enum('billed_for_type', ['patient', 'doctor', 'hospital'])->default('patient');
                $table->unsignedBigInteger('doctor_id')->nullable();
                $table->string('hospital_or_clinic_name')->nullable();
                $table->string('practice_name')->default('Book My Rehab');
                $table->text('practice_address')->nullable();
                $table->string('practice_contact')->nullable();
                $table->string('practice_email')->nullable();
                $table->string('practice_gstin')->default('Not applicable / Unregistered — exempt supplies only');
                $table->string('header_gstrn')->default('27AAQCM4347PIZL');
                $table->string('patient_name');
                $table->string('age_gender')->nullable();
                $table->string('contact')->nullable();
                $table->string('place_of_supply')->default('Maharashtra');
                $table->text('address')->nullable();
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->decimal('discount', 12, 2)->default(0);
                $table->decimal('net_amount', 12, 2)->default(0);
                $table->string('signatory_label')->default('Book My Rehab / Stamp');
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->index('doctor_id');
                $table->index('bill_date');
            });
        }

        if (!Schema::hasTable('invoice_items')) {
            Schema::create('invoice_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
                $table->integer('sort_order')->default(1);
                $table->string('description');
                $table->string('sac_hsn')->default('9993');
                $table->integer('sessions')->default(1);
                $table->decimal('rate', 12, 2)->default(0);
                $table->decimal('amount', 12, 2)->default(0);
                $table->timestamps();
            });
        }
    }
}
