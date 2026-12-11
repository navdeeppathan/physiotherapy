@php
    $isEdit = isset($invoice);
    $items = old('items');
    if ($items === null) {
        if ($isEdit && $invoice->items->count() > 0) {
            $items = $invoice->items->map(function ($it) {
                return [
                    'description' => $it->description,
                    'sac_hsn'     => $it->sac_hsn,
                    'sessions'    => $it->sessions,
                    'rate'        => (float) $it->rate,
                    'amount'      => (float) $it->amount,
                ];
            })->toArray();
        } else {
            $items = [[
                'description' => 'Home Physiotherapy',
                'sac_hsn'     => '9993',
                'sessions'    => 10,
                'rate'        => 1500,
                'amount'      => 15000,
            ]];
        }
    }

    $billedForType = old('billed_for_type', $isEdit ? $invoice->billed_for_type : 'patient');
@endphp

<style>
    .inv-form-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 20px 22px;
        margin-bottom: 18px;
    }
    .inv-section-title {
        font-size: 14.5px;
        font-weight: 700;
        color: #0F172A;
        margin: 0 0 14px;
        padding-bottom: 8px;
        border-bottom: 1px solid #F1F5F9;
    }
    .inv-label {
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 5px;
        display: block;
    }
    .inv-input {
        border-radius: 9px !important;
        border: 1px solid #CBD5E1 !important;
        font-size: 13.5px !important;
    }
    .items-entry-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
    }
    .items-entry-table th {
        background: #F8FAFC;
        font-size: 11.5px;
        font-weight: 700;
        color: #475569;
        padding: 9px 8px;
        border: 1px solid #E2E8F0;
        text-align: left;
    }
    .items-entry-table td {
        padding: 8px;
        border: 1px solid #E2E8F0;
        vertical-align: middle;
    }
    .summary-box {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        padding: 14px 16px;
        max-width: 380px;
        margin-left: auto;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        font-size: 13.5px;
    }
    .summary-row.total {
        border-top: 1px solid #CBD5E1;
        padding-top: 10px;
        margin-top: 8px;
        margin-bottom: 0;
        font-size: 16px;
        font-weight: 800;
        color: #0F172A;
    }
</style>

@if($errors->any())
    <div class="alert alert-danger" style="border-radius: 10px;">
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- 1. Bill Metadata & Target (Doctor / Hospital / Patient) --}}
<div class="inv-form-card">
    <h3 class="inv-section-title">1. Invoice Target &amp; Bill Details</h3>
    <div class="row g-3">
        <div class="col-md-3">
            <label class="inv-label">Create Invoice For <span class="text-danger">*</span></label>
            <select name="billed_for_type" id="billed_for_type" class="form-select inv-input" required>
                <option value="patient" {{ $billedForType === 'patient' ? 'selected' : '' }}>Patient</option>
                <option value="doctor" {{ $billedForType === 'doctor' ? 'selected' : '' }}>Doctor</option>
                <option value="hospital" {{ $billedForType === 'hospital' ? 'selected' : '' }}>Hospital / Clinic</option>
            </select>
        </div>

        <div class="col-md-3" id="doctorSelectorWrap" style="{{ $billedForType === 'doctor' ? '' : 'display:none;' }}">
            <label class="inv-label">Select Doctor</label>
            <select name="doctor_id" id="doctor_id_select" class="form-select inv-input">
                <option value="">-- Choose Doctor --</option>
                @foreach($doctors as $doc)
                    <option value="{{ $doc->id }}"
                            data-name="{{ $doc->name }}"
                            data-phone="{{ $doc->phone }}"
                            data-email="{{ $doc->email }}"
                            data-address="{{ trim(($doc->address ? $doc->address . ', ' : '') . ($doc->city ? $doc->city . ', ' : '') . ($doc->state ?? ''), ', ') }}"
                            data-state="{{ $doc->state ?: 'Maharashtra' }}"
                            {{ (string)old('doctor_id', $isEdit ? $invoice->doctor_id : '') === (string)$doc->id ? 'selected' : '' }}>
                        Dr. {{ $doc->name }} ({{ $doc->phone }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3" id="hospitalNameWrap" style="{{ $billedForType === 'hospital' ? '' : 'display:none;' }}">
            <label class="inv-label">Hospital / Clinic Name</label>
            <input type="text" name="hospital_or_clinic_name" id="hospital_or_clinic_name"
                   value="{{ old('hospital_or_clinic_name', $isEdit ? $invoice->hospital_or_clinic_name : '') }}"
                   class="form-control inv-input" placeholder="e.g. City Care Hospital">
        </div>

        <div class="col-md-3">
            <label class="inv-label">Bill No. <span class="text-danger">*</span></label>
            <input type="text" name="bill_no"
                   value="{{ old('bill_no', $isEdit ? $invoice->bill_no : $defaultBillNo) }}"
                   class="form-control inv-input" required>
        </div>

        <div class="col-md-3">
            <label class="inv-label">Date <span class="text-danger">*</span></label>
            <input type="date" name="bill_date"
                   value="{{ old('bill_date', $isEdit && $invoice->bill_date ? $invoice->bill_date->format('Y-m-d') : date('Y-m-d')) }}"
                   class="form-control inv-input" required>
        </div>
    </div>
</div>

{{-- 2. Recipient / Patient Details --}}
<div class="inv-form-card">
    <h3 class="inv-section-title">2. Patient / Recipient Details</h3>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="inv-label">Patient / Recipient Name <span class="text-danger">*</span></label>
            <input type="text" name="patient_name" id="patient_name_input"
                   value="{{ old('patient_name', $isEdit ? $invoice->patient_name : '') }}"
                   class="form-control inv-input" placeholder="e.g. Asha Arvind Singh" required>
        </div>
        <div class="col-md-2">
            <label class="inv-label">Age / Gender</label>
            <input type="text" name="age_gender"
                   value="{{ old('age_gender', $isEdit ? $invoice->age_gender : '') }}"
                   class="form-control inv-input" placeholder="e.g. 64 Years / F">
        </div>
        <div class="col-md-3">
            <label class="inv-label">Contact</label>
            <input type="text" name="contact" id="contact_input"
                   value="{{ old('contact', $isEdit ? $invoice->contact : '') }}"
                   class="form-control inv-input" placeholder="e.g. 9403964895">
        </div>
        <div class="col-md-3">
            <label class="inv-label">Place of Supply</label>
            <input type="text" name="place_of_supply" id="place_of_supply_input"
                   value="{{ old('place_of_supply', $isEdit ? $invoice->place_of_supply : 'Maharashtra') }}"
                   class="form-control inv-input" placeholder="Maharashtra">
        </div>
        <div class="col-md-4">
            <label class="inv-label">Consultant Doctor Name</label>
            <input type="text" name="consultant_doctor_name" id="consultant_doctor_name_input"
                   value="{{ old('consultant_doctor_name', $isEdit ? $invoice->consultant_doctor_name : '') }}"
                   class="form-control inv-input" placeholder="e.g. Dr. Rahul Sharma">
        </div>
        <div class="col-md-8">
            <label class="inv-label">Address</label>
            <textarea name="address" id="address_input" rows="2" class="form-control inv-input"
                      placeholder="Full recipient / patient / hospital address...">{{ old('address', $isEdit ? $invoice->address : '') }}</textarea>
        </div>
    </div>
</div>

{{-- 3. Sessions x Rate = Total Line Items --}}
<div class="inv-form-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
        <h3 class="inv-section-title" style="margin: 0; border: none; padding: 0;">3. Service Details (Sessions &times; Rate = Total)</h3>
        <button type="button" id="btnAddItemRow" class="btn btn-sm btn-outline-primary" style="border-radius: 8px; font-weight: 600;">
            + Add Row
        </button>
    </div>

    <div class="table-responsive">
        <table class="items-entry-table" id="invoiceItemsTable">
            <thead>
                <tr>
                    <th style="width: 5%; text-align: center;">S.No.</th>
                    <th style="width: 37%;">Description of Service</th>
                    <th style="width: 12%;">SAC / HSN</th>
                    <th style="width: 12%;">Sessions</th>
                    <th style="width: 15%;">Rate (&#8377;)</th>
                    <th style="width: 14%; text-align: right;">Amount (&#8377;)</th>
                    <th style="width: 5%; text-align: center;"></th>
                </tr>
            </thead>
            <tbody id="invoiceItemsBody">
                @foreach($items as $idx => $item)
                    <tr class="item-row">
                        <td class="row-sno" style="text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                        <td>
                            <input type="text" name="items[{{ $idx }}][description]" class="form-control form-control-sm inv-input"
                                   value="{{ $item['description'] ?? 'Home Physiotherapy' }}" required>
                        </td>
                        <td>
                            <input type="text" name="items[{{ $idx }}][sac_hsn]" class="form-control form-control-sm inv-input"
                                   value="{{ $item['sac_hsn'] ?? '9993' }}">
                        </td>
                        <td>
                            <input type="number" min="1" step="1" name="items[{{ $idx }}][sessions]"
                                   class="form-control form-control-sm inv-input item-sessions"
                                   value="{{ $item['sessions'] ?? 1 }}" required>
                        </td>
                        <td>
                            <input type="number" min="0" step="0.01" name="items[{{ $idx }}][rate]"
                                   class="form-control form-control-sm inv-input item-rate"
                                   value="{{ $item['rate'] ?? 0 }}" required>
                        </td>
                        <td class="item-amount-cell" style="text-align: right; font-weight: 700;">
                            {{ number_format((float)(($item['sessions'] ?? 1) * ($item['rate'] ?? 0)), 2) }}
                        </td>
                        <td style="text-align: center;">
                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" title="Remove row">&times;</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="summary-box">
        <div class="summary-row">
            <span style="color: #475569; font-weight: 600;">Subtotal (Sessions &times; Rate)</span>
            <span id="displaySubtotal" style="font-weight: 700;">&#8377;0.00</span>
        </div>
        <div class="summary-row">
            <span style="color: #475569; font-weight: 600;">Less: Discount (&#8377;)</span>
            <input type="number" min="0" step="0.01" name="discount" id="discountInput"
                   value="{{ old('discount', $isEdit ? (float)$invoice->discount : 0) }}"
                   class="form-control form-control-sm inv-input" style="width: 130px; text-align: right;">
        </div>
        <div class="summary-row total">
            <span>Net Amount Payable</span>
            <span id="displayNetAmount" style="color: #0D679B;">&#8377;0.00</span>
        </div>
    </div>
</div>

{{-- 4. Practice / Clinic / Signatory Details --}}
<div class="inv-form-card">
    <h3 class="inv-section-title">4. Clinic / Practice &amp; Header Settings (Defaults Pre-filled)</h3>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="inv-label">Practice / Clinic Name <span class="text-danger">*</span></label>
            <input type="text" name="practice_name"
                   value="{{ old('practice_name', $isEdit ? $invoice->practice_name : 'PIISYNC HEALTHCARE PVT LTD') }}"
                   class="form-control inv-input" required>
        </div>
        <div class="col-md-4">
            <label class="inv-label">Practice Contact</label>
            <input type="text" name="practice_contact"
                   value="{{ old('practice_contact', $isEdit ? $invoice->practice_contact : '8855088426') }}"
                   class="form-control inv-input">
        </div>
        <div class="col-md-4">
            <label class="inv-label">Practice Email</label>
            <input type="text" name="practice_email"
                   value="{{ old('practice_email', $isEdit ? $invoice->practice_email : 'contact@physiopii.in') }}"
                   class="form-control inv-input">
        </div>
        <div class="col-md-4">
            <label class="inv-label">Top Header GSTRN</label>
            <input type="text" name="header_gstrn"
                   value="{{ old('header_gstrn', $isEdit ? $invoice->header_gstrn : '27AAQCM4347PIZL') }}"
                   class="form-control inv-input">
        </div>
        <div class="col-md-4">
            <label class="inv-label">Practice GSTIN Line</label>
            <input type="text" name="practice_gstin"
                   value="{{ old('practice_gstin', $isEdit ? $invoice->practice_gstin : 'Not applicable / Unregistered — exempt supplies only') }}"
                   class="form-control inv-input">
        </div>
        <div class="col-md-4">
            <label class="inv-label">Authorized Signatory Label</label>
            <input type="text" name="signatory_label"
                   value="{{ old('signatory_label', $isEdit ? $invoice->signatory_label : 'PIISYNC HEALTHCARE PVT LTD / Stamp') }}"
                   class="form-control inv-input">
        </div>
        <div class="col-12">
            <label class="inv-label">Clinic / Practice Address</label>
            <textarea name="practice_address" rows="2" class="form-control inv-input">{{ old('practice_address', $isEdit ? $invoice->practice_address : 'The Midtown, 1St Floor Plot 10/11/12/13, Virar - Nallasopara Link Rd, Sriprastha, Nalasopara West, Palghar, Nala Sopara, Nalasopara-Virar, Maharastra, India') }}</textarea>
        </div>
    </div>
</div>

{{-- 5. Signature (Draw or Upload) & Stamp Upload --}}
<div class="inv-form-card">
    <h3 class="inv-section-title">5. Authorized Signature &amp; Clinic Stamp</h3>
    <div class="row g-4">
        {{-- Signature Column --}}
        <div class="col-md-6">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                <label class="inv-label" style="margin-bottom: 0;">Signature (Draw or Upload Image)</label>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-primary active" id="btnModeDrawSig">Draw Signature</button>
                    <button type="button" class="btn btn-outline-primary" id="btnModeUploadSig">Upload Image</button>
                </div>
            </div>

            {{-- Draw Pad --}}
            <div id="drawSigWrap">
                <div style="border: 1.5px dashed #94A3B8; border-radius: 10px; background: #F8FAFC; padding: 6px; position: relative;">
                    <canvas id="signatureCanvas" width="440" height="140" style="width: 100%; height: 140px; background: #fff; border-radius: 7px; cursor: crosshair; touch-action: none; display: block;"></canvas>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px;">
                    <span style="font-size: 11.5px; color: #64748B;">Sign above with mouse or finger/stylus</span>
                    <button type="button" id="btnClearSignature" class="btn btn-sm btn-outline-secondary" style="border-radius: 7px; font-size: 12px;">
                        Clear Signature
                    </button>
                </div>
                <input type="hidden" name="signature_drawn" id="signature_drawn_input" value="">
            </div>

            {{-- Upload Input --}}
            <div id="uploadSigWrap" style="display: none;">
                <input type="file" name="signature_file" id="signature_file_input" accept="image/png,image/jpeg,image/webp" class="form-control inv-input">
                <div style="font-size: 11.5px; color: #64748B; margin-top: 5px;">Recommended: Transparent PNG (max 2MB)</div>
                <div id="signatureUploadPreviewWrap" style="display: none; margin-top: 8px;">
                    <img id="signatureUploadPreview" src="" alt="Signature preview" style="max-height: 80px; border: 1px solid #E2E8F0; border-radius: 6px; padding: 4px; background: #fff;">
                </div>
            </div>

            @if($isEdit && !empty($invoice->signature_image))
                <div style="margin-top: 10px; padding: 8px 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <img src="{{ asset($invoice->signature_image) }}" alt="Current Signature" style="max-height: 46px; background: #fff; border: 1px solid #E2E8F0; border-radius: 4px; padding: 2px;">
                        <span style="font-size: 12px; color: #475569;">Current Saved Signature</span>
                    </div>
                    <label style="font-size: 12px; color: #DC2626; cursor: pointer; display: flex; align-items: center; gap: 4px; margin: 0;">
                        <input type="checkbox" name="remove_signature" value="1"> Remove
                    </label>
                </div>
            @endif
        </div>

        {{-- Stamp Upload Column --}}
        <div class="col-md-6">
            <label class="inv-label">Clinic / Doctor Stamp (Upload Image)</label>
            <input type="file" name="stamp_file" id="stamp_file_input" accept="image/png,image/jpeg,image/webp" class="form-control inv-input">
            <div style="font-size: 11.5px; color: #64748B; margin-top: 5px;">Upload rubber stamp / seal image (PNG/JPG/WEBP, max 2MB).</div>

            <div id="stampPreviewWrap" style="display: none; margin-top: 10px;">
                <div style="font-size: 11.5px; font-weight: 600; color: #334155; margin-bottom: 4px;">New Stamp Preview:</div>
                <img id="stampUploadPreview" src="" alt="Stamp preview" style="max-height: 95px; border: 1px solid #E2E8F0; border-radius: 8px; padding: 5px; background: #fff;">
            </div>

            @if($isEdit && !empty($invoice->stamp_image))
                <div style="margin-top: 10px; padding: 8px 10px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <img src="{{ asset($invoice->stamp_image) }}" alt="Current Stamp" style="max-height: 58px; background: #fff; border: 1px solid #E2E8F0; border-radius: 4px; padding: 2px;">
                        <span style="font-size: 12px; color: #475569;">Current Saved Stamp</span>
                    </div>
                    <label style="font-size: 12px; color: #DC2626; cursor: pointer; display: flex; align-items: center; gap: 4px; margin: 0;">
                        <input type="checkbox" name="remove_stamp" value="1"> Remove
                    </label>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('billed_for_type');
    const doctorWrap = document.getElementById('doctorSelectorWrap');
    const hospitalWrap = document.getElementById('hospitalNameWrap');
    const doctorSelect = document.getElementById('doctor_id_select');

    const patientNameInput = document.getElementById('patient_name_input');
    const contactInput = document.getElementById('contact_input');
    const addressInput = document.getElementById('address_input');
    const placeInput = document.getElementById('place_of_supply_input');

    function toggleTargetFields() {
        const val = typeSelect ? typeSelect.value : 'patient';
        if (doctorWrap) doctorWrap.style.display = (val === 'doctor') ? 'block' : 'none';
        if (hospitalWrap) hospitalWrap.style.display = (val === 'hospital') ? 'block' : 'none';
    }

    if (typeSelect) {
        typeSelect.addEventListener('change', toggleTargetFields);
        toggleTargetFields();
    }

    if (doctorSelect) {
        doctorSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (!opt || !opt.value) return;
            if (patientNameInput && !patientNameInput.value.trim()) {
                patientNameInput.value = 'Dr. ' + (opt.dataset.name || '');
            }
            if (contactInput && !contactInput.value.trim()) {
                contactInput.value = opt.dataset.phone || '';
            }
            if (addressInput && !addressInput.value.trim()) {
                addressInput.value = opt.dataset.address || '';
            }
            if (placeInput && opt.dataset.state) {
                placeInput.value = opt.dataset.state;
            }
        });
    }

    const itemsBody = document.getElementById('invoiceItemsBody');
    const btnAddRow = document.getElementById('btnAddItemRow');
    const discountInput = document.getElementById('discountInput');
    const displaySubtotal = document.getElementById('displaySubtotal');
    const displayNetAmount = document.getElementById('displayNetAmount');

    function formatINR(num) {
        return Number(num || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function recalculateAll() {
        let subtotal = 0;
        const rows = itemsBody.querySelectorAll('.item-row');
        rows.forEach((row, idx) => {
            row.querySelector('.row-sno').textContent = idx + 1;
            row.querySelectorAll('input').forEach(inp => {
                const name = inp.getAttribute('name');
                if (name) {
                    inp.setAttribute('name', name.replace(/items\[\d+\]/, `items[${idx}]`));
                }
            });

            const sessions = parseFloat(row.querySelector('.item-sessions').value) || 0;
            const rate = parseFloat(row.querySelector('.item-rate').value) || 0;
            const amount = sessions * rate;
            subtotal += amount;
            row.querySelector('.item-amount-cell').textContent = formatINR(amount);
        });

        const discount = parseFloat(discountInput ? discountInput.value : 0) || 0;
        const net = Math.max(0, subtotal - discount);

        if (displaySubtotal) displaySubtotal.innerHTML = '&#8377;' + formatINR(subtotal);
        if (displayNetAmount) displayNetAmount.innerHTML = '&#8377;' + formatINR(net);
    }

    if (itemsBody) {
        itemsBody.addEventListener('input', function (e) {
            if (e.target.classList.contains('item-sessions') || e.target.classList.contains('item-rate')) {
                recalculateAll();
            }
        });

        itemsBody.addEventListener('click', function (e) {
            if (e.target.classList.contains('btn-remove-row')) {
                const rows = itemsBody.querySelectorAll('.item-row');
                if (rows.length <= 1) {
                    alert('At least one service row is required.');
                    return;
                }
                e.target.closest('.item-row').remove();
                recalculateAll();
            }
        });
    }

    if (btnAddRow) {
        btnAddRow.addEventListener('click', function () {
            const idx = itemsBody.querySelectorAll('.item-row').length;
            const tr = document.createElement('tr');
            tr.className = 'item-row';
            tr.innerHTML = `
                <td class="row-sno" style="text-align: center; font-weight: 700;">${idx + 1}</td>
                <td><input type="text" name="items[${idx}][description]" class="form-control form-control-sm inv-input" value="Home Physiotherapy" required></td>
                <td><input type="text" name="items[${idx}][sac_hsn]" class="form-control form-control-sm inv-input" value="9993"></td>
                <td><input type="number" min="1" step="1" name="items[${idx}][sessions]" class="form-control form-control-sm inv-input item-sessions" value="1" required></td>
                <td><input type="number" min="0" step="0.01" name="items[${idx}][rate]" class="form-control form-control-sm inv-input item-rate" value="1500" required></td>
                <td class="item-amount-cell" style="text-align: right; font-weight: 700;">1,500.00</td>
                <td style="text-align: center;"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" title="Remove row">&times;</button></td>
            `;
            itemsBody.appendChild(tr);
            recalculateAll();
        });
    }

    if (discountInput) {
        discountInput.addEventListener('input', recalculateAll);
    }

    recalculateAll();

    // ── Signature Mode Toggle (Draw vs Upload) ──
    const btnModeDrawSig = document.getElementById('btnModeDrawSig');
    const btnModeUploadSig = document.getElementById('btnModeUploadSig');
    const drawSigWrap = document.getElementById('drawSigWrap');
    const uploadSigWrap = document.getElementById('uploadSigWrap');
    const sigFileInput = document.getElementById('signature_file_input');
    const sigDrawnInput = document.getElementById('signature_drawn_input');

    if (btnModeDrawSig && btnModeUploadSig) {
        btnModeDrawSig.addEventListener('click', function () {
            btnModeDrawSig.classList.add('active');
            btnModeUploadSig.classList.remove('active');
            drawSigWrap.style.display = 'block';
            uploadSigWrap.style.display = 'none';
            if (sigFileInput) sigFileInput.value = '';
        });

        btnModeUploadSig.addEventListener('click', function () {
            btnModeUploadSig.classList.add('active');
            btnModeDrawSig.classList.remove('active');
            uploadSigWrap.style.display = 'block';
            drawSigWrap.style.display = 'none';
            if (sigDrawnInput) sigDrawnInput.value = '';
        });
    }

    // ── Signature Canvas Pad ──
    const canvas = document.getElementById('signatureCanvas');
    const btnClearSig = document.getElementById('btnClearSignature');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        ctx.strokeStyle = '#0F172A';
        ctx.lineWidth = 2.2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        let drawing = false;
        let hasDrawn = false;

        function getPos(e) {
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return {
                x: (clientX - rect.left) * scaleX,
                y: (clientY - rect.top) * scaleY
            };
        }

        function startDraw(e) {
            drawing = true;
            hasDrawn = true;
            const pos = getPos(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
            if (e.cancelable) e.preventDefault();
        }

        function moveDraw(e) {
            if (!drawing) return;
            const pos = getPos(e);
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
            if (e.cancelable) e.preventDefault();
        }

        function endDraw() {
            if (!drawing) return;
            drawing = false;
            if (hasDrawn && sigDrawnInput) {
                sigDrawnInput.value = canvas.toDataURL('image/png');
            }
        }

        canvas.addEventListener('mousedown', startDraw);
        canvas.addEventListener('mousemove', moveDraw);
        window.addEventListener('mouseup', endDraw);
        canvas.addEventListener('touchstart', startDraw, { passive: false });
        canvas.addEventListener('touchmove', moveDraw, { passive: false });
        window.addEventListener('touchend', endDraw);

        if (btnClearSig) {
            btnClearSig.addEventListener('click', function () {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                hasDrawn = false;
                if (sigDrawnInput) sigDrawnInput.value = '';
            });
        }
    }

    // ── Image Previews for Signature & Stamp Upload ──
    function bindPreview(inputId, previewId, wrapId) {
        const inp = document.getElementById(inputId);
        const img = document.getElementById(previewId);
        const wrap = document.getElementById(wrapId);
        if (!inp || !img || !wrap) return;
        inp.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    img.src = ev.target.result;
                    wrap.style.display = 'block';
                };
                reader.readAsDataURL(this.files[0]);
            } else {
                wrap.style.display = 'none';
            }
        });
    }
    bindPreview('signature_file_input', 'signatureUploadPreview', 'signatureUploadPreviewWrap');
    bindPreview('stamp_file_input', 'stampUploadPreview', 'stampPreviewWrap');
});
</script>
