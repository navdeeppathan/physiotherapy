@php
    $isPdf = $isPdf ?? false;
    $logoSrc = $logoBase64 ?? null;
    if (!$logoSrc) {
        foreach (['logo.png', 'logo-sm.png', 'assets/img/logo.png'] as $rel) {
            if (file_exists(public_path($rel))) {
                $logoSrc = asset($rel);
                break;
            }
        }
    }
    $billDateFormatted = $invoice->bill_date ? $invoice->bill_date->format('d-m-Y') : date('d-m-Y');
    $headerGstrn = $invoice->header_gstrn ?: '27AAQCM4347PIZL';
    $rawPracticeName = trim((string) ($invoice->practice_name ?? ''));
    $practiceName = ($rawPracticeName === '' || strcasecmp($rawPracticeName, 'Book My Rehab') === 0)
        ? 'PIISYNC HEALTHCARE PVT LTD'
        : $rawPracticeName;
    $practiceAddress = $invoice->practice_address ?: 'The Midtown, 1St Floor Plot 10/11/12/13, Virar - Nallasopara Link Rd, Sriprastha, Nalasopara West, Palghar, Nala Sopara, Nalasopara-Virar, Maharastra, India';
    $practiceContact = $invoice->practice_contact ?: '8855088426';
    $practiceEmail = $invoice->practice_email ?: 'contact@physiopii.in';
    $practiceGstin = $invoice->practice_gstin ?: 'Not applicable / Unregistered — exempt supplies only';
    $rawSignatory = trim((string) ($invoice->signatory_label ?? ''));
    $signatoryLabel = ($rawSignatory === '' || strcasecmp($rawSignatory, 'Book My Rehab / Stamp') === 0)
        ? 'PIISYNC HEALTHCARE PVT LTD / Stamp'
        : $rawSignatory;
@endphp

<div class="bos-sheet" style="font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif; color: #111827; background: #ffffff; font-size: 11px; line-height: 1.4;">

    {{-- Top GSTRN line --}}
    <div style="text-align: right; font-size: 9.5px; font-weight: 700; color: #1F2937; margin-bottom: 4px; letter-spacing: 0.2px;">
        GSTRN: {{ $headerGstrn }}
    </div>

    {{-- Top Brand Banner --}}
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 6px;">
        <tr>
            <td style="width: 12px; background-color: #133B5C; padding: 0;">&nbsp;</td>
            <td style="width: 310px; padding: 4px 10px 4px 10px; vertical-align: middle;">
                <table style="border-collapse: collapse;">
                    <tr>
                        @if($logoSrc)
                            <td style="padding-right: 10px; vertical-align: middle;">
                                <img src="{{ $logoSrc }}" alt="PhysioPii Logo" style="height: 46px; width: auto; display: block;">
                            </td>
                        @endif
                        <td style="vertical-align: middle;">
                            <div style="font-size: 20px; font-weight: 800; color: #111827; letter-spacing: 0.5px; line-height: 1.1;">
                                PhysioPii
                            </div>
                            <div style="font-size: 8.5px; color: #0E7490; letter-spacing: 1.2px; font-weight: 600; margin-top: 2px;">
                                MOVE BETTER. LIVE BETTER.
                            </div>
                        </td>
                    </tr>
                </table>
                <div style="font-size: 11px; font-weight: 700; color: #1E3A8A; margin-top: 3px;">
                    PIISYNC HEALTHCARE PVT LTD
                </div>
            </td>
            <td style="background-color: #F59E0B; height: 34px; vertical-align: middle; padding: 0;">&nbsp;</td>
        </tr>
    </table>

    {{-- Clinic Location Line --}}
    <div style="text-align: center; font-size: 10px; color: #374151; padding: 4px 18px 8px; border-bottom: 3px solid #F59E0B;">
        <span style="color: #D97706; font-weight: 700;">&#9679;</span>
        <strong>PIISYNC HEALTHCARE PVT LTD (PhysioPii),</strong> The Midtown, 1st Floor plot 10/11/12/13, Virar - Nallasopara Link Rd,<br>
        Sriprastha, Nalasopara West, Palghar, Maharashtra 401203
    </div>

    {{-- Document Title --}}
    <div style="text-align: center; margin-top: 10px; margin-bottom: 10px;">
        <div style="font-size: 17px; font-weight: 800; color: #111827; letter-spacing: 0.6px;">
            BILL OF SUPPLY
        </div>
        <div style="font-size: 10px; font-style: italic; color: #374151; margin-top: 2px;">
            (Issued for exempt supply of healthcare services &nbsp; no tax invoice raised as no GST is chargeable)
        </div>
    </div>

    {{-- Practice / Doctor / Hospital Box --}}
    <div style="border: 1px solid #374151; border-radius: 4px; padding: 8px 12px; margin-bottom: 10px; background: #FFFFFF;">
        <div style="font-size: 13px; font-weight: 700; color: #111827; margin-bottom: 3px;">
            {{ $practiceName }}
            @if($invoice->billed_for_type === 'hospital' && $invoice->hospital_or_clinic_name)
                <span style="font-size: 10.5px; font-weight: 600; color: #374151;"> — {{ $invoice->hospital_or_clinic_name }}</span>
            @elseif($invoice->billed_for_type === 'doctor' && $invoice->doctor)
                <span style="font-size: 10.5px; font-weight: 600; color: #374151;"> — Dr. {{ $invoice->doctor->name }}</span>
            @endif
        </div>
        <div style="font-size: 10px; color: #1F2937; margin-bottom: 2px;">
            Clinic / Practice Address: {{ $practiceAddress }}
        </div>
        <div style="font-size: 10px; color: #1F2937; margin-bottom: 2px;">
            Contact: {{ $practiceContact }} &nbsp;&nbsp;&nbsp; Email: {{ $practiceEmail }}
        </div>
        <div style="font-size: 10px; color: #1F2937;">
            GSTIN: {{ $practiceGstin }}
        </div>
    </div>

    {{-- Bill & Patient / Recipient Metadata Table --}}
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 10.5px;">
        <tr>
            <td style="width: 18%; border: 1px solid #374151; padding: 5px 8px; font-weight: 700;">Bill No.</td>
            <td style="width: 32%; border: 1px solid #374151; padding: 5px 8px;">{{ $invoice->bill_no }}</td>
            <td style="width: 18%; border: 1px solid #374151; padding: 5px 8px; font-weight: 700;">Date</td>
            <td style="width: 32%; border: 1px solid #374151; padding: 5px 8px;">{{ $billDateFormatted }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #374151; padding: 5px 8px; font-weight: 700;">
                {{ $invoice->billed_for_type === 'hospital' ? 'Hospital / Patient' : ($invoice->billed_for_type === 'doctor' ? 'Doctor / Patient' : 'Patient Name') }}
            </td>
            <td style="border: 1px solid #374151; padding: 5px 8px;">{{ $invoice->patient_name }}</td>
            <td style="border: 1px solid #374151; padding: 5px 8px; font-weight: 700;">Age / Gender</td>
            <td style="border: 1px solid #374151; padding: 5px 8px;">{{ $invoice->age_gender ?: '-' }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #374151; padding: 5px 8px; font-weight: 700;">Contact</td>
            <td style="border: 1px solid #374151; padding: 5px 8px;">{{ $invoice->contact ?: '-' }}</td>
            <td style="border: 1px solid #374151; padding: 5px 8px; font-weight: 700;">Place of Supply</td>
            <td style="border: 1px solid #374151; padding: 5px 8px;">{{ $invoice->place_of_supply ?: 'Maharashtra' }}</td>
        </tr>
        @if(!empty($invoice->consultant_doctor_name))
        <tr>
            <td style="border: 1px solid #374151; padding: 5px 8px; font-weight: 700;">Consultant Doctor</td>
            <td colspan="3" style="border: 1px solid #374151; padding: 5px 8px;">{{ $invoice->consultant_doctor_name }}</td>
        </tr>
        @endif
        <tr>
            <td style="border: 1px solid #374151; padding: 5px 8px; font-weight: 700; vertical-align: top;">Address</td>
            <td colspan="3" style="border: 1px solid #374151; padding: 5px 8px;">{{ $invoice->address ?: '-' }}</td>
        </tr>
    </table>

    {{-- Services / Sessions Table --}}
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 10.5px;">
        <thead>
            <tr style="background-color: #F9FAFB;">
                <th style="width: 8%; border: 1px solid #374151; padding: 6px 6px; text-align: center; font-weight: 700;">S.No.</th>
                <th style="width: 38%; border: 1px solid #374151; padding: 6px 8px; text-align: center; font-weight: 700;">Description of Service</th>
                <th style="width: 13%; border: 1px solid #374151; padding: 6px 6px; text-align: center; font-weight: 700;">SAC / HSN</th>
                <th style="width: 12%; border: 1px solid #374151; padding: 6px 6px; text-align: center; font-weight: 700;">Sessions</th>
                <th style="width: 14%; border: 1px solid #374151; padding: 6px 8px; text-align: center; font-weight: 700;">Rate (&#8377;)</th>
                <th style="width: 15%; border: 1px solid #374151; padding: 6px 8px; text-align: center; font-weight: 700;">Amount (&#8377;)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $idx => $item)
                <tr>
                    <td style="border: 1px solid #374151; padding: 6px 6px; text-align: center;">{{ $idx + 1 }}</td>
                    <td style="border: 1px solid #374151; padding: 6px 8px;">{{ $item->description }}</td>
                    <td style="border: 1px solid #374151; padding: 6px 6px; text-align: center;">{{ $item->sac_hsn ?: '9993' }}</td>
                    <td style="border: 1px solid #374151; padding: 6px 6px; text-align: center;">{{ $item->sessions }}</td>
                    <td style="border: 1px solid #374151; padding: 6px 8px; text-align: right;">{{ number_format((float)$item->rate, 2) }}</td>
                    <td style="border: 1px solid #374151; padding: 6px 8px; text-align: right;">{{ number_format((float)$item->amount, 2) }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" style="border: 1px solid #374151; padding: 5px 10px; text-align: right; font-weight: 700;">
                    Less: Discount
                </td>
                <td style="border: 1px solid #374151; padding: 5px 8px;"></td>
                <td style="border: 1px solid #374151; padding: 5px 8px; text-align: right;">
                    ({{ number_format((float)$invoice->discount, 2) }})
                </td>
            </tr>
            <tr>
                <td colspan="4" style="border: 1px solid #374151; padding: 6px 10px; text-align: right; font-weight: 800;">
                    Net Amount Payable
                </td>
                <td style="border: 1px solid #374151; padding: 6px 8px;"></td>
                <td style="border: 1px solid #374151; padding: 6px 8px; text-align: right; font-weight: 800;">
                    {{ number_format((float)$invoice->net_amount, 2) }}
                </td>
            </tr>
        </tbody>
    </table>

    {{-- Amount in words --}}
    <div style="font-size: 10.5px; font-style: italic; color: #111827; margin-bottom: 10px;">
        Amount in words: {{ $invoice->amount_in_words }}
    </div>

    {{-- GST Treatment --}}
    <div style="margin-bottom: 16px;">
        <div style="font-size: 11px; font-weight: 700; color: #111827; margin-bottom: 4px;">
            GST Treatment
        </div>
        <div style="font-size: 10px; color: #1F2937; text-align: justify; margin-bottom: 6px; line-height: 1.45;">
            Healthcare services rendered by an authorised medical practitioner (falling under SAC 9993) are exempt from GST vide Sl. No. 74 of Notification No. 12/2017-Central Tax (Rate) dated 28.06.2017 (as amended), read with the corresponding State GST notification. As the service is rendered directly by the practitioner and not through a clinical establishment, no GST is charged on this supply.
        </div>
        <div style="font-size: 10px; color: #1F2937; text-align: justify; line-height: 1.45;">
            As the supply is wholly exempt, this document is issued as a Bill of Supply under Section 31(3)(c) of the CGST Act, 2017 read with Rule 49 of the CGST Rules, 2017, and not as a tax invoice. No amount towards CGST/SGST/IGST has been collected.
        </div>
    </div>

    {{-- Authorized Signatory & Stamp --}}
    @php
        $sigSrc = $signatureBase64 ?? (!empty($invoice->signature_image) ? asset($invoice->signature_image) : null);
        $stpSrc = $stampBase64 ?? (!empty($invoice->stamp_image) ? asset($invoice->stamp_image) : null);
    @endphp
    <div style="text-align: right; margin-top: 14px; margin-bottom: 10px;">
        <div style="display: inline-block; text-align: center; min-width: 200px; border-bottom: 1px solid #374151; padding-bottom: 4px;">
            @if($sigSrc || $stpSrc)
                <table style="margin: 0 auto 4px; border-collapse: collapse;">
                    <tr>
                        @if($stpSrc)
                            <td style="padding: 0 6px; vertical-align: middle;">
                                <img src="{{ $stpSrc }}" alt="Stamp" style="max-height: 58px; max-width: 90px; display: block;">
                            </td>
                        @endif
                        @if($sigSrc)
                            <td style="padding: 0 6px; vertical-align: middle;">
                                <img src="{{ $sigSrc }}" alt="Signature" style="max-height: 48px; max-width: 130px; display: block;">
                            </td>
                        @endif
                    </tr>
                </table>
            @else
                <div style="height: 22px;"></div>
            @endif
            <div style="font-size: 10.5px; font-weight: 700; color: #111827;">( Authorized Signatory )</div>
            <div style="font-size: 10.5px; font-weight: 700; color: #111827; margin-top: 2px;">{{ $signatoryLabel }}</div>
        </div>
        <div style="font-size: 9.5px; color: #374151; margin-top: 3px;">
            Powered by physiopii.in
        </div>
    </div>

    {{-- Blue Footer Banner --}}
    <table style="width: 100%; border-collapse: collapse; background-color: #0D679B; color: #FFFFFF; margin-top: 8px;">
        <tr>
            <td style="width: 44%; padding: 12px 12px; vertical-align: middle; font-size: 9.5px; line-height: 1.45;">
                <div style="font-weight: 700; font-size: 10px; margin-bottom: 3px;">PIISYNC HEALTHCARE PVT LTD</div>
                <div>B/302, Gokul Park Building, Opposite D-Mart,</div>
                <div>Vrindavan Township, Thane, Maharashtra, India - 401303</div>
                <div style="margin-top: 2px;">Brand: PhysioPii</div>
            </td>
            <td style="width: 39%; padding: 12px 10px; vertical-align: middle; font-size: 9px; line-height: 1.4;">
                <div style="font-weight: 700; font-size: 9.5px; margin-bottom: 3px;">Terms &amp; Conditions:</div>
                <div>1. Only 15 days additional grace period allowed to complete the enrolled sessions</div>
                <div>2. The session enrolled is non transferable.</div>
                <div>3. Amount Paid Is Non Refundable (Please Visit Our Website For Refund Policy)</div>
            </td>
            <td style="width: 17%; padding: 8px 10px; text-align: right; vertical-align: middle;">
                <div style="display: inline-block; background: #FFFFFF; padding: 4px; border-radius: 4px;">
                    <svg width="64" height="64" viewBox="0 0 21 21" xmlns="http://www.w3.org/2000/svg">
                        <rect width="21" height="21" fill="#ffffff"/>
                        <path fill="#111827" d="M1,1 h6 v6 h-6 z M2,2 v4 h4 v-4 z M3,3 h2 v2 h-2 z
                            M14,1 h6 v6 h-6 z M15,2 v4 h4 v-4 z M16,3 h2 v2 h-2 z
                            M1,14 h6 v6 h-6 z M2,15 v4 h4 v-4 z M3,16 h2 v2 h-2 z
                            M8,1 h2 v1 h-2 z M11,1 h2 v2 h-2 z M8,3 h1 v2 h-1 z M10,4 h2 v1 h-2 z
                            M8,6 h3 v1 h-3 z M12,6 h1 v2 h-1 z
                            M1,8 h2 v1 h-2 z M4,8 h3 v2 h-3 z M8,8 h2 v2 h-2 z M11,8 h3 v1 h-3 z M15,8 h2 v1 h-2 z M18,8 h2 v2 h-2 z
                            M2,10 h1 v3 h-1 z M5,11 h2 v2 h-2 z M8,11 h4 v2 h-4 z M13,10 h2 v3 h-2 z M16,11 h3 v2 h-3 z
                            M8,14 h2 v2 h-2 z M11,14 h2 v1 h-2 z M14,14 h2 v2 h-2 z M17,14 h3 v2 h-3 z
                            M8,17 h1 v3 h-1 z M10,16 h3 v2 h-3 z M14,17 h2 v3 h-2 z M17,17 h1 v2 h-1 z M19,18 h1 v2 h-1 z"/>
                    </svg>
                </div>
            </td>
        </tr>
    </table>

    {{-- Bottom Contact Strip --}}
    <table style="width: 100%; border-collapse: collapse; margin-top: 6px; font-size: 9.5px; color: #374151;">
        <tr>
            <td style="text-align: center; padding: 4px 0;">
                <span style="margin: 0 12px;">&#9993; contact@physiopii.in</span>
                <span style="margin: 0 12px;">&#9742; +91 88550 88426</span>
                <span style="margin: 0 12px;">&#127760; physiopii.in</span>
            </td>
        </tr>
    </table>
</div>
