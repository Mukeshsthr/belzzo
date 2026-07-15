<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Tax Invoice - {{ $invoice['invoice_no'] ?? '' }}</title>
    <style>
        @page {
            margin: 5mm 4mm;
            size: A4 portrait;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            background: #ffffff;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333333;
            line-height: 1.45;
        }

        table {
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        thead {
            display: table-header-group;
        }

        tfoot {
            display: table-footer-group;
        }
    </style>
</head>
<body>
    @include('invoices.partials.tax-invoice-pdf-body', ['invoice' => $invoice])
</body>
</html>
