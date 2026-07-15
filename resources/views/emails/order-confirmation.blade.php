<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed – {{ config('app.name') }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f8;font-family:'Segoe UI',Arial,sans-serif;">

@php
    $firstOrder    = $orders->first();
    $companyName   = ($settingData && $settingData->invoice_company_name) ? $settingData->invoice_company_name : (($settingData && $settingData->website_title) ? $settingData->website_title : config('app.name'));
    $companyEmail  = ($settingData && $settingData->invoice_email)  ? $settingData->invoice_email  : '';
    $companyPhone  = ($settingData && $settingData->invoice_phone)  ? $settingData->invoice_phone  : '';
    $companyDomain = ($settingData && $settingData->invoice_domain) ? $settingData->invoice_domain : '';
    $customerCare  = ($settingData && $settingData->invoice_customer_care) ? $settingData->invoice_customer_care : $companyPhone;
    $orderDate     = $firstOrder ? \Carbon\Carbon::parse($firstOrder->order_date)->format('d M Y') : date('d M Y');
    $fmtMoney      = fn($v) => number_format((float) $v, 2);

    $calcSubtotal   = (float) $orders->sum('total_amount');
    $calcDiscount   = (float) $orders->sum('discount_amount');
    $calcTaxable    = (float) $orders->sum('taxable_amount');
    $calcGst        = (float) $orders->sum('gst_amount');
    $calcCgst       = (float) $orders->sum('cgst_amount');
    $calcSgst       = (float) $orders->sum('sgst_amount');
    $calcIgst       = (float) $orders->sum('igst_amount');
    $calcDelivery   = (float) $orders->sum('delivery_charges');
    $calcCod        = (float) $orders->sum('cod_charges');
    $calcGrandTotal = (float) $orders->sum('final_amount');

    $cgstPct = $firstOrder ? number_format((float) ($firstOrder->cgst_percentage ?? 0), 1) : '0.0';
    $sgstPct = $firstOrder ? number_format((float) ($firstOrder->sgst_percentage ?? 0), 1) : '0.0';
    $igstPct = $firstOrder ? number_format((float) ($firstOrder->igst_percentage ?? ($firstOrder->gst_percentage ?? 0)), 1) : '0.0';
    $showIgst = $calcIgst > 0;
@endphp

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f8;padding:30px 0;">
    <tr>
        <td align="center">
            <table width="620" cellpadding="0" cellspacing="0"
                   style="max-width:620px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">

                {{-- ── Header ─────────────────────────────────────────────────── --}}
                <tr>
                    <td style="background:linear-gradient(135deg,#ff5c9f 0%,#ff8cc8 100%);padding:36px 40px;text-align:center;">
                        {{-- <img src="https://belzzo.com/BetaVersion1/resources/assets/upload/logo_img/388_20260516101627.png"
                             alt="{{ $companyName }}"
                             style="max-height:50px;max-width:160px;object-fit:contain;filter:brightness(0) invert(1);"
                             onerror="this.style.display='none'"> --}}
                        <h1 style="color:#ffffff;margin:14px 0 4px;font-size:22px;font-weight:700;letter-spacing:0.4px;">
                            Order Confirmed! 🎉
                        </h1>
                        <p style="color:rgba(255,255,255,0.92);margin:0;font-size:14px;">
                            Thank you for shopping with <strong>{{ $companyName }}</strong>
                        </p>
                    </td>
                </tr>

                {{-- ── Greeting ────────────────────────────────────────────────── --}}
                <tr>
                    <td style="padding:32px 40px 0;">
                        <p style="margin:0;color:#333;font-size:15px;line-height:1.7;">
                            Hi <strong>{{ $customerName }}</strong>,
                        </p>
                        <p style="margin:10px 0 0;color:#555;font-size:14px;line-height:1.8;">
                            Your order has been placed successfully. We're getting it ready and will notify you once it's shipped.
                        </p>
                    </td>
                </tr>

                {{-- ── Order Info Bar ──────────────────────────────────────────── --}}
                <tr>
                    <td style="padding:24px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="background:#fff8fb;border:1px solid #ffd6ea;border-radius:10px;overflow:hidden;">
                            <tr>
                                <td style="padding:16px 22px;border-right:1px solid #ffd6ea;width:50%;">
                                    <p style="margin:0;color:#999;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">Order Number</p>
                                    <p style="margin:5px 0 0;color:#ff5c9f;font-size:15px;font-weight:700;">{{ $firstOrder->order_no ?? '–' }}</p>
                                </td>
                                <td style="padding:16px 22px;width:50%;">
                                    <p style="margin:0;color:#999;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">Order Date</p>
                                    <p style="margin:5px 0 0;color:#333;font-size:15px;font-weight:600;">{{ $orderDate }}</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- ── Order Items ─────────────────────────────────────────────── --}}
                <tr>
                    <td style="padding:28px 40px 0;">
                        <p style="margin:0 0 14px;color:#333;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">
                            Order Items
                        </p>
                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="border:1px solid #ebebf0;border-radius:10px;overflow:hidden;">

                            {{-- Table Head --}}
                            <tr style="background:#f9f9fb;">
                                <td style="padding:10px 16px;color:#888;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;">Product</td>
                                <td style="padding:10px 8px;color:#888;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;text-align:center;">Color</td>
                                <td style="padding:10px 8px;color:#888;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;text-align:center;">Size</td>
                                <td style="padding:10px 8px;color:#888;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;text-align:center;">Qty</td>
                                <td style="padding:10px 16px;color:#888;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;text-align:right;">Price</td>
                            </tr>

                            @foreach($orderItems as $item)
                            <tr style="border-top:1px solid #ebebf0;">
                                <td style="padding:14px 16px;color:#333;font-size:13px;font-weight:600;">
                                    {{ $item->product_nm ?? $item->accessory_nm ?? '–' }}
                                </td>
                                <td style="padding:14px 8px;color:#555;font-size:13px;text-align:center;">
                                    {{ $item->color_nm ?? '–' }}
                                </td>
                                <td style="padding:14px 8px;color:#555;font-size:13px;text-align:center;">
                                    {{ $item->size ?? '–' }}
                                </td>
                                <td style="padding:14px 8px;color:#555;font-size:13px;text-align:center;">
                                    {{ $item->qty }}
                                </td>
                                <td style="padding:14px 16px;color:#333;font-size:13px;font-weight:600;text-align:right;">
                                    ₹ {{ number_format((float)$item->product_price * (int)$item->qty, 2) }}
                                </td>
                            </tr>
                            @endforeach

                        </table>
                    </td>
                </tr>

                {{-- ── Totals ──────────────────────────────────────────────────── --}}
                <tr>
                    <td style="padding:20px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="border:1px solid #ebebf0;border-radius:10px;overflow:hidden;background:#f9f9fb;">
                            <tr>
                                <td style="padding:12px 20px;border-bottom:1px solid #ebebf0;">
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="color:#555;font-size:13px;">Sub Total Amount</td>
                                            <td style="color:#333;font-size:13px;font-weight:600;text-align:right;">₹ {{ $fmtMoney($calcSubtotal) }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            @if($calcDiscount > 0)
                            <tr>
                                <td style="padding:12px 20px;border-bottom:1px solid #ebebf0;">
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="color:#555;font-size:13px;">Discount Amount</td>
                                            <td style="color:#28a745;font-size:13px;font-weight:600;text-align:right;">– ₹ {{ $fmtMoney($calcDiscount) }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            @endif
                            @if($calcTaxable > 0)
                            <tr>
                                <td style="padding:12px 20px;border-bottom:1px solid #ebebf0;">
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="color:#555;font-size:13px;">Taxable Value</td>
                                            <td style="color:#333;font-size:13px;font-weight:600;text-align:right;">₹ {{ $fmtMoney($calcTaxable) }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            @endif
                            @if($showIgst)
                            <tr>
                                <td style="padding:12px 20px;border-bottom:1px solid #ebebf0;">
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="color:#555;font-size:13px;">IGST @ {{ $igstPct }}%</td>
                                            <td style="color:#333;font-size:13px;font-weight:600;text-align:right;">₹ {{ $fmtMoney($calcIgst) }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            @else
                                @if($calcCgst > 0)
                                <tr>
                                    <td style="padding:12px 20px;border-bottom:1px solid #ebebf0;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="color:#555;font-size:13px;">CGST @ {{ $cgstPct }}%</td>
                                                <td style="color:#333;font-size:13px;font-weight:600;text-align:right;">₹ {{ $fmtMoney($calcCgst) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                @endif
                                @if($calcSgst > 0)
                                <tr>
                                    <td style="padding:12px 20px;border-bottom:1px solid #ebebf0;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="color:#555;font-size:13px;">SGST @ {{ $sgstPct }}%</td>
                                                <td style="color:#333;font-size:13px;font-weight:600;text-align:right;">₹ {{ $fmtMoney($calcSgst) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                @endif
                            @endif
                            @if($calcGst > 0)
                            <tr>
                                <td style="padding:12px 20px;border-bottom:1px solid #ebebf0;">
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="color:#555;font-size:13px;">Total GST</td>
                                            <td style="color:#333;font-size:13px;font-weight:600;text-align:right;">₹ {{ $fmtMoney($calcGst) }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            @endif
                            @if($calcDelivery > 0)
                            <tr>
                                <td style="padding:12px 20px;border-bottom:1px solid #ebebf0;">
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="color:#555;font-size:13px;">Delivery Charges</td>
                                            <td style="color:#333;font-size:13px;font-weight:600;text-align:right;">₹ {{ $fmtMoney($calcDelivery) }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            @endif
                            @if($calcCod > 0)
                            <tr>
                                <td style="padding:12px 20px;border-bottom:1px solid #ebebf0;">
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="color:#555;font-size:13px;">COD Charges</td>
                                            <td style="color:#333;font-size:13px;font-weight:600;text-align:right;">₹ {{ $fmtMoney($calcCod) }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td style="padding:14px 20px;background:#fff0f7;">
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="color:#333;font-size:15px;font-weight:700;">Total Amount</td>
                                            <td style="color:#ff5c9f;font-size:16px;font-weight:700;text-align:right;">₹ {{ $fmtMoney($calcGrandTotal) }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
							@php
                                $paymentStatus = $firstOrder ? (int) $firstOrder->payment_status : 0;
                                $partialCodAmount = (float) $orders->sum('partial_cod_amount');
                                $remainingCodAmount = (float) $orders->sum('remaining_cod_amount');
                                $isPartialCod = ($paymentStatus === 2 && $partialCodAmount > 0);
                            @endphp

                            @if($isPartialCod)
                                {{-- Partial COD: Show amount paid and remaining --}}
                                <tr>
                                    <td style="padding:12px 20px;background:#e8f5e9;border-top:2px solid #c8e6c9;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="color:#2e7d32;font-size:13px;font-weight:600;">
                                                    <span style="display:inline-block;width:18px;height:18px;background:#2e7d32;border-radius:50%;color:#fff;text-align:center;line-height:18px;font-size:11px;margin-right:6px;vertical-align:middle;">✓</span>
                                                    Paid (Pre-paid)
                                                </td>
                                                <td style="color:#2e7d32;font-size:14px;font-weight:700;text-align:right;">₹ {{ $fmtMoney($partialCodAmount) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 20px;background:#fff3e0;border-top:1px solid #ffcc80;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="color:#e65100;font-size:13px;font-weight:600;">Remaining Amount (COD)</td>
                                                <td style="color:#e65100;font-size:14px;font-weight:700;text-align:right;">₹ {{ $fmtMoney($remainingCodAmount) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            @elseif($paymentStatus === 1)
                                {{-- Full Pre-paid --}}
                                <tr>
                                    <td style="padding:12px 20px;background:#e8f5e9;border-top:2px solid #c8e6c9;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="color:#2e7d32;font-size:13px;font-weight:600;">
                                                    <span style="display:inline-block;width:18px;height:18px;background:#2e7d32;border-radius:50%;color:#fff;text-align:center;line-height:18px;font-size:11px;margin-right:6px;vertical-align:middle;">✓</span>
                                                    Payment Status
                                                </td>
                                                <td style="color:#2e7d32;font-size:14px;font-weight:700;text-align:right;">Paid</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            @elseif($firstOrder && strtoupper($firstOrder->payment_mode) == 'COD')
                                {{-- Traditional COD --}}
                                <tr>
                                    <td style="padding:12px 20px;background:#fff3e0;border-top:2px solid #ffcc80;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="color:#e65100;font-size:13px;font-weight:600;">Amount to Pay on Delivery</td>
                                                <td style="color:#e65100;font-size:14px;font-weight:700;text-align:right;">₹ {{ $fmtMoney($calcGrandTotal) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            @endif
                        </table>
                    </td>
                </tr>

				@if($isPartialCod)
                {{-- Partial COD Information Message --}}
                <tr>
                    <td style="padding:16px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="background:#fff8e1;border:1px solid #ffd54f;border-radius:8px;">
                            <tr>
                                <td style="padding:14px 18px;">
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="width:24px;vertical-align:top;padding-right:10px;">
                                                <span style="display:inline-block;width:20px;height:20px;background:#ff9800;border-radius:50%;color:#fff;text-align:center;line-height:20px;font-size:12px;font-weight:700;">i</span>
                                            </td>
                                            <td style="color:#555;font-size:12px;line-height:1.7;">
                                                You've successfully paid <strong style="color:#2e7d32;">₹{{ $fmtMoney($partialCodAmount) }}</strong> in advance. 
                                                Please pay the remaining <strong style="color:#e65100;">₹{{ $fmtMoney($remainingCodAmount) }}</strong> to the delivery person when your order arrives.
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                @elseif($firstOrder && strtoupper($firstOrder->payment_mode) == 'COD' && $paymentStatus !== 2)
                {{-- Traditional COD Information Message --}}
                <tr>
                    <td style="padding:16px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="background:#fff8e1;border:1px solid#ffd54f;border-radius:8px;">
                            <tr>
                                <td style="padding:14px 18px;">
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="width:24px;vertical-align:top;padding-right:10px;">
                                                <span style="display:inline-block;width:20px;height:20px;background:#ff9800;border-radius:50%;color:#fff;text-align:center;line-height:20px;font-size:12px;font-weight:700;">i</span>
                                            </td>
                                            <td style="color:#555;font-size:12px;line-height:1.7;">
                                                Please pay <strong style="color:#e65100;">₹{{ $fmtMoney($calcGrandTotal) }}</strong> to the delivery person when your order arrives.
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                @endif
				
                {{-- ── Shipping Address ────────────────────────────────────────── --}}
                @if($firstOrder && $firstOrder->shipping_address_1)
                <tr>
                    <td style="padding:24px 40px 0;">
                        <p style="margin:0 0 10px;color:#333;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">
                            Shipping Address
                        </p>
                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="background:#f9f9fb;border:1px solid #ebebf0;border-radius:10px;">
                            <tr>
                                <td style="padding:14px 20px;color:#555;font-size:13px;line-height:1.7;">
                                    <strong style="color:#333;">{{ $firstOrder->shipping_first_nm }} {{ $firstOrder->shipping_last_nm }}</strong><br>
                                    {{ $firstOrder->shipping_address_1 }}{{ $firstOrder->shipping_address_2 ? ', ' . $firstOrder->shipping_address_2 : '' }}<br>
                                    {{ $firstOrder->shipping_city }}, {{ $firstOrder->shipping_state }} – {{ $firstOrder->shipping_pincode }}<br>
                                    {{ $firstOrder->shipping_country }}<br>
                                    Mo. {{ $firstOrder->shipping_phone }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                @endif

                {{-- ── Payment Mode ────────────────────────────────────────────── --}}
                <tr>
                    <td style="padding:16px 40px 0;">
                        <p style="margin:0;color:#555;font-size:13px;">
                            <strong style="color:#333;">Payment Mode:</strong>&nbsp;
                            @if($firstOrder && $firstOrder->payment_mode == 'COD')
                                Cash on Delivery (COD)
                            @else
                                Online Payment
                            @endif
                        </p>
                    </td>
                </tr>

                {{-- ── Divider ─────────────────────────────────────────────────── --}}
                <tr>
                    <td style="padding:28px 40px 0;">
                        <hr style="border:none;border-top:1px solid #ebebf0;margin:0;">
                    </td>
                </tr>

                {{-- ── Footer Message ──────────────────────────────────────────── --}}
                <tr>
                    <td style="padding:24px 40px 32px;text-align:center;">
                        <p style="margin:0 0 6px;color:#555;font-size:13px;line-height:1.8;">
                            Need help? Reach out to us anytime. We're always here to support you and your little one's journey!
                        </p>
                        @if($customerCare)
                        <p style="margin:0 0 6px;color:#555;font-size:13px;">
                            Customer Care: <strong style="color:#ff5c9f;">{{ $customerCare }}</strong>
                        </p>
                        @endif
                        @if($companyEmail)
                        <p style="margin:0 0 14px;color:#555;font-size:13px;">
                            Email: <a href="mailto:{{ $companyEmail }}" style="color:#ff5c9f;text-decoration:none;">{{ $companyEmail }}</a>
                        </p>
                        @endif
                        <p style="margin:0;color:#aaa;font-size:12px;">
                            <strong>{{ $companyName }}</strong> – For Little Steps & Big Dreams.
                        </p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
