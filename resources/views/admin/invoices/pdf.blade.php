<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bill of Supply - {{ $invoice->bill_no }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14px 18px;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            background: #ffffff;
        }
    </style>
</head>
<body>
    @include('admin.invoices._document', [
        'invoice' => $invoice,
        'logoBase64' => $logoBase64,
        'signatureBase64' => $signatureBase64 ?? null,
        'stampBase64' => $stampBase64 ?? null,
        'isPdf' => true
    ])
</body>
</html>
