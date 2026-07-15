@php
    $inv = $invoice;
    $billingService = app(\App\Services\InvoiceService::class);
    $billingText = $billingService->billingAddressText($inv['billing']);
    $seller = $inv['seller'] ?? [];
    $settingsModel = $inv['settings'] ?? new \App\Models\tbl_setting();
    $logoSrc = $inv['logo_url']
        ?? $billingService->resolveLogoSrc($settingsModel, true)
        ?: $billingService->resolveLogoSrc($settingsModel, false);
    $sealSrc = $inv['seal_url']
        ?? $billingService->resolveSealSrc($settingsModel, true)
        ?: $billingService->resolveSealSrc($settingsModel, false);
    $isSameState = !empty($inv['is_same_state']);
    $igstPct = number_format((float) ($inv['igst_percentage'] ?? $inv['gst_percentage'] ?? 0), 1);
    $cgstPct = number_format((float) ($inv['cgst_percentage'] ?? 0), 1);
    $sgstPct = number_format((float) ($inv['sgst_percentage'] ?? 0), 1);
    $fmt = fn($v) => number_format((float) $v, 2);
    $fmtCell = fn($v) => $v === null ? '-' : $fmt($v);
    $legalName = 'Aurixs Global LLP';
    $brandName = strtoupper($seller['brand_name'] ?? 'BELZZO');
    $sellerEmail = $seller['email'] ?? 'support@belzzo.com';
    $sellerPhone = $seller['phone'] ?? '1800 8890 876';
    $website = $seller['website'] ?? 'www.belzzo.com';
    if (!str_starts_with($website, 'www.') && !str_starts_with($website, 'http')) {
        $website = 'www.' . ltrim($website, '/');
    }
    $stampLabel = strtoupper(preg_replace('/\s+/', '<br />', $legalName));
@endphp

<div class="belzzo-tax-invoice invoice" id="invoicePrintArea">
    <style>
        .belzzo-tax-invoice {
            --brand: #c9225f;
            --brand-light: #f9e8ef;
            --border: #e8b8c8;
            --text: #222;
            --text-muted: #444;
            --table-head: #c82f66;
        }

        .belzzo-tax-invoice,
        .belzzo-tax-invoice table,
        .belzzo-tax-invoice td,
        .belzzo-tax-invoice th,
        .belzzo-tax-invoice p,
        .belzzo-tax-invoice div,
        .belzzo-tax-invoice h1,
        .belzzo-tax-invoice h3 {
            font-family: Arial, Helvetica, sans-serif;
        }

        .belzzo-tax-invoice {
            width: 650px;
            max-width: 650px;
            margin: 0 auto;
            background: #fff;
            color: var(--text);
            padding: 36px 22px 32px;
            box-sizing: border-box;
            font-size: 11px;
            line-height: 1.45;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        }

        .belzzo-tax-invoice .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 14px;
        }

        .belzzo-tax-invoice .logo-block img {
            height: 100px;
            width: auto;
            max-width: 220px;
            object-fit: contain;
        }

        .belzzo-tax-invoice .logo-block .brand-name {
            font-size: 26px;
            font-weight: 700;
            color: #333;
            letter-spacing: 1px;
        }

        .belzzo-tax-invoice .invoice-meta {
            text-align: right;
        }

        .belzzo-tax-invoice .invoice-meta h1 {
            color: var(--brand);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin: 0 0 8px;
        }

        .belzzo-tax-invoice .meta-table {
            border-collapse: collapse;
            margin-left: auto;
        }

        .belzzo-tax-invoice .meta-table td {
            padding: 1px 0 1px 12px;
            font-size: 11px;
            white-space: nowrap;
        }

        .belzzo-tax-invoice .meta-table td:first-child {
            color: var(--text-muted);
            text-align: right;
            padding-right: 6px;
        }

        .belzzo-tax-invoice .meta-table td:last-child {
            font-weight: 600;
            text-align: left;
        }

        .belzzo-tax-invoice .seller-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 12px;
        }

        .belzzo-tax-invoice .sold-by h3,
        .belzzo-tax-invoice .addr-box h3,
        .belzzo-tax-invoice .words-block h3,
        .belzzo-tax-invoice .notes-block h3 {
            color: var(--brand);
            font-size: 11px;
            font-weight: 700;
            margin: 0 0 4px;
        }

        .belzzo-tax-invoice .sold-by .company {
            font-weight: 700;
            font-size: 12px;
            margin-bottom: 2px;
        }

        .belzzo-tax-invoice .sold-by p,
        .belzzo-tax-invoice .addr-box p {
            font-size: 10.5px;
            color: var(--text-muted);
            line-height: 1.5;
            margin: 0;
        }

        .belzzo-tax-invoice .label-pink {
            color: var(--brand);
            font-weight: 600;
        }

        .belzzo-tax-invoice .contact-box {
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 10px 14px;
            min-width: 210px;
            text-align: center;
        }

        .belzzo-tax-invoice .contact-box .cb-brand {
            color: var(--brand);
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .belzzo-tax-invoice .contact-box .cb-sub {
            font-size: 9px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .belzzo-tax-invoice .contact-box .cb-divider {
            border-top: 1px solid var(--border);
            margin: 6px 0 8px;
        }

        .belzzo-tax-invoice .contact-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 10px;
            color: var(--text-muted);
            margin-bottom: 5px;
            text-align: left;
        }

        .belzzo-tax-invoice .contact-item svg {
            width: 13px;
            height: 13px;
            fill: var(--brand);
            flex-shrink: 0;
        }

        .belzzo-tax-invoice .address-row {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
        }

        .belzzo-tax-invoice .addr-box {
            flex: 1;
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 10px 12px;
        }

        .belzzo-tax-invoice .addr-box .name {
            font-weight: 700;
            font-size: 11px;
            margin-bottom: 2px;
        }

        .belzzo-tax-invoice .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 9.5px;
        }

        .belzzo-tax-invoice .product-table thead tr {
            background-color: var(--table-head);
        }

        .belzzo-tax-invoice .product-table thead th {
            background-color: var(--table-head);
            color: #ffffff;
            font-weight: 600;
            padding: 0;
            text-align: center;
            border: 1px solid var(--table-head);
            white-space: nowrap;
        }

        .belzzo-tax-invoice .product-table thead th .th-inner {
            background-color: var(--table-head);
            color: #ffffff;
            font-weight: 600;
            padding: 7px 5px;
            text-align: center;
        }

        .belzzo-tax-invoice .product-table tbody td {
            padding: 8px 5px;
            text-align: center;
            border: 1px solid #ddd;
            vertical-align: middle;
        }

        .belzzo-tax-invoice .product-table tbody td:nth-child(2) {
            text-align: left;
            padding-left: 8px;
        }

        .belzzo-tax-invoice .totals-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 14px;
        }

        .belzzo-tax-invoice .words-block {
            flex: 1;
            max-width: 55%;
        }

        .belzzo-tax-invoice .words-block .amount-words {
            font-weight: 700;
            font-size: 11px;
            margin-top: 2px;
        }

        .belzzo-tax-invoice .summary-table {
            border-collapse: collapse;
            font-size: 10.5px;
            min-width: 240px;
        }

        .belzzo-tax-invoice .summary-table td {
            padding: 4px 10px;
            border: 1px solid #ddd;
        }

        .belzzo-tax-invoice .summary-table td:first-child {
            text-align: left;
            color: var(--text-muted);
        }

        .belzzo-tax-invoice .summary-table td:last-child {
            text-align: right;
            font-weight: 600;
            white-space: nowrap;
        }

        .belzzo-tax-invoice .summary-table tr.total-row td {
            background: var(--brand-light);
            color: var(--brand);
            font-weight: 700;
            font-size: 11px;
            border-color: var(--border);
        }

        .belzzo-tax-invoice .footer-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 18px;
        }

        .belzzo-tax-invoice .notes-block {
            flex: 1;
            max-width: 62%;
        }

        .belzzo-tax-invoice .notes-box {
            /* border: 1px solid var(--border); */
            /* border-radius: 4px; */
            /* background: #fdf8fa; */
            /* padding: 10px 12px; */
        }

        .belzzo-tax-invoice .notes-box .notes-title {
            color: var(--brand);
            font-size: 11px;
            font-weight: 700;
            margin: 0 0 8px;
            padding-bottom: 6px;
            border-bottom: 1px solid var(--border);
        }

        .belzzo-tax-invoice .notes-list {
            margin: 0;
            padding: 0 0 0 0;
            list-style: decimal;
            font-size: 9px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .belzzo-tax-invoice .notes-list li {
            margin-bottom: 5px;
            padding-left: 4px;
        }

        .belzzo-tax-invoice .notes-list li:last-child {
            margin-bottom: 0;
        }

        .belzzo-tax-invoice .notes-list .note-highlight {
            color: var(--brand);
            font-weight: 600;
        }

        .belzzo-tax-invoice .signature-block {
            text-align: center;
            min-width: 160px;
        }

        .belzzo-tax-invoice .signature-block .for-text {
            font-size: 10px;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .belzzo-tax-invoice .stamp {
            /* width: 90px;
            height: 90px; */
            /* border: 2px solid #2b6cb0; */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 4px;
            color: #2b6cb0;
            font-size: 7px;
            font-weight: 700;
            text-align: center;
            line-height: 1.3;
            letter-spacing: 0.3px;
            opacity: 0.85;
        }

        .belzzo-tax-invoice .stamp img {
            width: 100px;
            /* height: 86px; */
            object-fit: contain;
            border-radius: 50%;
        }

        .belzzo-tax-invoice .signature-block .signatory {
            font-size: 9px;
            color: var(--text-muted);
        }

        .belzzo-tax-invoice .thank-you {
            text-align: center;
            font-size: 11px;
            color: var(--text-muted);
            padding-top: 6px;
            border-top: 1px solid #eee;
            margin: 0;
        }

        .belzzo-tax-invoice .thank-you strong {
            color: var(--brand);
            font-weight: 700;
        }

        @page {
            size: A4 portrait;
            margin: 5mm;
        }

        @media print {
            body {
                text-align: center;
                background: #fff;
            }

            .belzzo-tax-invoice {
                display: inline-block;
                text-align: left;
                width: 650px !important;
                max-width: 650px !important;
                margin: 0 auto !important;
                box-shadow: none;
                padding: 36px 22px 32px;
            }

            .belzzo-tax-invoice .product-table thead th,
            .belzzo-tax-invoice .product-table thead th .th-inner {
                background-color: #c82f66 !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>

    <div class="header">
        <div class="logo-block">
            @if(!empty($logoSrc))
                <img src="{{ $logoSrc }}" alt="{{ $brandName }} Logo">
            @else
                <span class="brand-name">{{ $brandName }}</span>
            @endif
        </div>
        <div class="invoice-meta">
            <h1>TAX INVOICE</h1>
            <table class="meta-table">
                <tr>
                    <td>Invoice No.</td>
                    <td>{{ $inv['invoice_no'] }}</td>
                </tr>
                <tr>
                    <td>Invoice Date</td>
                    <td>{{ $inv['invoice_date'] }}</td>
                </tr>
                <tr>
                    <td>Order No.</td>
                    <td>{{ $inv['order_no'] }}</td>
                </tr>
                <tr>
                    <td>Order Date</td>
                    <td>{{ $inv['order_date'] }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="seller-row">
        <div class="sold-by">
            <h3>Sold By (Seller)</h3>
            <p class="company">{{ $legalName }}</p>
            <p>{!! nl2br(e($seller['address'] ?? '')) !!}</p>
            <p style="margin-top: 4px;"><span class="label-pink">GSTIN :</span> {{ $seller['gstin'] ?? '-' }}</p>
        </div>
        <div class="contact-box">
            <div class="cb-brand">{{ $brandName }}</div>
            <div class="cb-sub">A Brand of {{ $legalName }}</div>
            <div class="cb-divider"></div>
            <div class="contact-item">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                {{ $website }}
            </div>
            <div class="contact-item">
                <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                {{ $sellerEmail }}
            </div>
            <div class="contact-item">
                <svg viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                {{ $sellerPhone }}
            </div>
        </div>
    </div>

    <div class="address-row">
        <div class="addr-box">
            <h3>Billing Address</h3>
            <p class="name">{{ $inv['customer_name'] }}</p>
            <p>{{ $billingText }}</p>
            <p style="margin-top: 4px;"><span class="label-pink">GSTIN (if any):</span> {{ $inv['customer_gst_number'] ?: '-' }}</p>
        </div>
        <div class="addr-box">
            <h3>Shipping Address</h3>
            <p class="name">{{ $inv['customer_name'] }}</p>
            <p>{{ $inv['shipping'] }}</p>
            <p style="margin-top: 4px;"><span class="label-pink">Phone:</span> {{ $inv['customer_phone'] }}</p>
        </div>
    </div>

    <table class="product-table">
        <thead>
            <tr style="background-color:#c82f66;" bgcolor="#c82f66">
                <th bgcolor="#c82f66" style="background-color:#c82f66;border:1px solid #c82f66;"><div class="th-inner">Sr. No.</div></th>
                <th bgcolor="#c82f66" style="background-color:#c82f66;border:1px solid #c82f66;"><div class="th-inner">Product</div></th>
                <th bgcolor="#c82f66" style="background-color:#c82f66;border:1px solid #c82f66;"><div class="th-inner">HSN Code</div></th>
                <th bgcolor="#c82f66" style="background-color:#c82f66;border:1px solid #c82f66;"><div class="th-inner">Qty</div></th>
                <th bgcolor="#c82f66" style="background-color:#c82f66;border:1px solid #c82f66;"><div class="th-inner">Rate (&#8377;)</div></th>
                <th bgcolor="#c82f66" style="background-color:#c82f66;border:1px solid #c82f66;"><div class="th-inner">Taxable Value (&#8377;)</div></th>
                <th bgcolor="#c82f66" style="background-color:#c82f66;border:1px solid #c82f66;"><div class="th-inner">GST Rate</div></th>
                <th bgcolor="#c82f66" style="background-color:#c82f66;border:1px solid #c82f66;"><div class="th-inner">IGST (&#8377;)</div></th>
                <th bgcolor="#c82f66" style="background-color:#c82f66;border:1px solid #c82f66;"><div class="th-inner">CGST (&#8377;)</div></th>
                <th bgcolor="#c82f66" style="background-color:#c82f66;border:1px solid #c82f66;"><div class="th-inner">SGST (&#8377;)</div></th>
                <th bgcolor="#c82f66" style="background-color:#c82f66;border:1px solid #c82f66;"><div class="th-inner">Total (&#8377;)</div></th>
            </tr>
        </thead>
        <tbody>
            @forelse($inv['line_items'] as $item)
                <tr>
                    <td>{{ $item['sr_no'] }}</td>
                    <td>
                        {{ $item['product_name'] }}@if(!empty($item['variant'])) ({{ $item['variant'] }})@endif
                    </td>
                    <td>{{ $item['hsn_code'] }}</td>
                    <td>{{ $item['qty'] }}</td>
                    <td>{{ $fmt($item['rate']) }}</td>
                    <td>{{ $fmt($item['taxable_value']) }}</td>
                    <td>{{ $item['gst_rate'] }}%</td>
                    <td>{{ $fmtCell($item['igst_amount']) }}</td>
                    <td>{{ $fmtCell($item['cgst_amount']) }}</td>
                    <td>{{ $fmtCell($item['sgst_amount']) }}</td>
                    <td>{{ $fmt($item['line_total']) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align:center;padding:12px;">No line items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="totals-row">
        <div class="words-block">
            <h3>Total Amount (in words)</h3>
            <p class="amount-words">{{ $inv['amount_in_words'] }}</p>
        </div>
        <table class="summary-table">
            <tr>
                <td>Total Taxable Value</td>
                <td>&#8377; {{ $fmt($inv['taxable_amount']) }}</td>
            </tr>
            @if($isSameState)
                <tr>
                    <td>CGST @ {{ $cgstPct }}%</td>
                    <td>&#8377; {{ $fmt($inv['cgst_amount']) }}</td>
                </tr>
                <tr>
                    <td>SGST @ {{ $sgstPct }}%</td>
                    <td>&#8377; {{ $fmt($inv['sgst_amount']) }}</td>
                </tr>
            @else
                <tr>
                    <td>IGST @ {{ $igstPct }}%</td>
                    <td>&#8377; {{ $fmt($inv['igst_amount']) }}</td>
                </tr>
            @endif
            <tr>
                <td>Total GST</td>
                <td>&#8377; {{ $fmt($inv['gst_amount']) }}</td>
            </tr>
            @if(($inv['discount_amount'] ?? 0) > 0)
                <tr>
                    <td>Discount</td>
                    <td>- &#8377; {{ $fmt($inv['discount_amount']) }}</td>
                </tr>
            @endif
            @if(($inv['delivery_charges'] ?? 0) > 0)
                <tr>
                    <td>Shipping Charges</td>
                    <td>&#8377; {{ $fmt($inv['delivery_charges']) }}</td>
                </tr>
            @endif
            @if(($inv['cod_charges'] ?? 0) > 0)
                <tr>
                    <td>COD Charges</td>
                    <td>&#8377; {{ $fmt($inv['cod_charges']) }}</td>
                </tr>
            @endif
            <tr class="total-row">
                <td>Total Invoice Amount</td>
                <td>&#8377; {{ $fmt($inv['total_invoice_amount']) }}</td>
            </tr>
			@php
                $paymentStatus = $inv['payment_status'] ?? 0;
                $partialCodAmount = $inv['partial_cod_amount'] ?? 0;
                $remainingCodAmount = $inv['remaining_cod_amount'] ?? 0;
                $isPartialCod = ($paymentStatus == 2) && ($partialCodAmount > 0);
                $isFullyPaid = ($paymentStatus == 1);
            @endphp
            @if($isPartialCod)
                <tr style="background:#e8f5e9;">
                    <td style="color:#2e7d32;font-weight:600;">Paid (Pre-paid)</td>
                    <td style="color:#2e7d32;font-weight:600;">&#8377; {{ $fmt($partialCodAmount) }}</td>
                </tr>
                <tr class="total-row">
                    <td>Remaining Amount (COD)</td>
                    <td>&#8377; {{ $fmt($remainingCodAmount) }}</td>
                </tr>
            @elseif($isFullyPaid)
                <tr style="background:#e8f5e9;">
                    <td style="color:#2e7d32;font-weight:600;">Paid (Pre-paid)</td>
                    <td style="color:#2e7d32;font-weight:600;">&#8377; {{ $fmt($inv['total_invoice_amount']) }}</td>
                </tr>
            @endif
        </table>
    </div>

    <div class="footer-row">
        <div class="notes-block">
            <div class="notes-box">
                <div class="notes-title">Notes</div>
                <ol class="notes-list">
                    <li>This is a computer-generated invoice and does not require a physical signature.</li>
                    <li>Goods once sold will not be taken back or exchanged unless defective.</li>
                    <li>For any queries, contact <span class="note-highlight">{{ $sellerEmail }}</span> or call <span class="note-highlight">{{ $sellerPhone }}</span>.</li>
                </ol>
            </div>
        </div>
        <div class="signature-block">
            <p class="for-text">For {{ $legalName }}</p>
            <div class="stamp">
                @if(!empty($sealSrc))
                    <img src="{{ $sealSrc }}" alt="Authorized Signatory">
                @else
                    {!! $stampLabel !!}
                @endif
            </div>
            <p class="signatory">Authorized Signatory</p>
        </div>
    </div>

    <p class="thank-you">Thank you for shopping with <strong>{{ $brandName }}!</strong></p>
</div>
