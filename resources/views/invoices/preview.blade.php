<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Invoice - {{ $invoice['invoice_no'] }}</title>
    <style>
        body {
            margin: 0;
            background: #f5f7fb;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .invoice-toolbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #fff;
            border-bottom: 1px solid #e8e8e8;
            padding: 12px 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
        }

        .invoice-toolbar a,
        .invoice-toolbar button {
            background: #e45792;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .invoice-toolbar a.secondary,
        .invoice-toolbar button.secondary {
            background: #4d5f80;
        }

        .invoice-page {
            max-width: 900px;
            margin: 20px auto;
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        }

        @media print {
            body {
                background: #fff;
            }

            .invoice-toolbar {
                display: none !important;
            }

            .invoice-page {
                margin: 0;
                box-shadow: none;
                border-radius: 0;
                padding: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-toolbar no-print">
        <button type="button" onclick="downloadInvoicePdf('{{ $downloadUrl }}', '{{ $invoice['invoice_no'] }}.pdf')">Download PDF</button>
        <button type="button" onclick="window.print()">Print Invoice</button>
        @if ($isAdmin)
            <a href="javascript:history.back()" class="secondary">Back to Order</a>
        @else
            <a href="{{ config('app.url') }}dashboard/orders" class="secondary">Back to Orders</a>
        @endif
    </div>

    <div class="invoice-page">
        @include('invoices.partials.tax-invoice-web', ['invoice' => $invoice])
    </div>
    <script>
        function downloadInvoicePdf(url, filename) {
            fetch(url, { credentials: 'same-origin' })
                .then(function(res) {
                    if (!res.ok) throw new Error('Download failed');
                    return res.blob();
                })
                .then(function(blob) {
                    var link = document.createElement('a');
                    link.href = URL.createObjectURL(blob);
                    link.download = filename;
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    URL.revokeObjectURL(link.href);
                })
                .catch(function() {
                    alert('Failed to download invoice PDF.');
                });
        }
    </script>
</body>
</html>
