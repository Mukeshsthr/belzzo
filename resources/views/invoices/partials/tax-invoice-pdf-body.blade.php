@php
    $inv = $invoice;
    $billingService = app(\App\Services\InvoiceService::class);
    $billingText = $billingService->billingAddressText($inv['billing']);
    $seller = $inv['seller'] ?? [];
    $logoSrc = $inv['logo_url'] ?? '';
    $sealSrc = $inv['seal_url'] ?? null;
    $isSameState = !empty($inv['is_same_state']);
    $igstPct = number_format((float) ($inv['igst_percentage'] ?? $inv['gst_percentage'] ?? 0), 1);
    $cgstPct = number_format((float) ($inv['cgst_percentage'] ?? 0), 1);
    $sgstPct = number_format((float) ($inv['sgst_percentage'] ?? 0), 1);
    $fmt = fn($v) => number_format((float) $v, 2);
    $fmtCell = fn($v) => $v === null ? '-' : $fmt($v);
    $legalName = $seller['legal_name'] ?? 'Aurixs Global LLP';
    $brandName = strtoupper($seller['brand_name'] ?? 'BELZZO');
    $sellerEmail = $seller['email'] ?? 'support@belzzo.com';
    $sellerPhone = $seller['phone'] ?? '1800 8890 876';
    $website = $seller['website'] ?? 'www.belzzo.com';
    if (!str_starts_with($website, 'www.') && !str_starts_with($website, 'http')) {
        $website = 'www.' . ltrim($website, '/');
    }
    $brand = '#c9225f';
    $brandLight = '#f9e8ef';
    $border = '#e8b8c8';
    $tableHead = '#c82f66';
    $rupee = '&#8377;';
    $stampLines = strtoupper($legalName);
@endphp

<div style="width:100%;background:#ffffff;padding:8mm 4mm;font-family:DejaVu Sans,sans-serif;color:#222222;font-size:11px;line-height:1.45;">

    {{-- Header --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:14px;">
        <tr>
            <td width="50%" valign="top">
                @if(!empty($logoSrc))
                    <img src="{{ $logoSrc }}" alt="{{ $brandName }}" style="height:70px;max-width:200px;">
                @else
                    <div style="font-size:24px;font-weight:bold;color:#333333;letter-spacing:1px;">{{ $brandName }}</div>
                @endif
            </td>
            <td width="50%" valign="top" align="right">
                <div style="color:{{ $brand }};font-size:20px;font-weight:bold;margin-bottom:8px;letter-spacing:0.5px;">TAX INVOICE</div>
                <table cellpadding="1" cellspacing="0" align="right" style="font-size:11px;">
                    <tr>
                        <td align="right" style="color:#444444;padding-right:6px;">Invoice No.</td>
                        <td align="left" style="font-weight:bold;">{{ $inv['invoice_no'] }}</td>
                    </tr>
                    <tr>
                        <td align="right" style="color:#444444;padding-right:6px;">Invoice Date</td>
                        <td align="left" style="font-weight:bold;">{{ $inv['invoice_date'] }}</td>
                    </tr>
                    <tr>
                        <td align="right" style="color:#444444;padding-right:6px;">Order No.</td>
                        <td align="left" style="font-weight:bold;">{{ $inv['order_no'] }}</td>
                    </tr>
                    <tr>
                        <td align="right" style="color:#444444;padding-right:6px;">Order Date</td>
                        <td align="left" style="font-weight:bold;">{{ $inv['order_date'] }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Seller + Contact Box --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:12px;">
        <tr>
            <td width="58%" valign="top" style="padding-right:12px;">
                <div style="color:{{ $brand }};font-size:11px;font-weight:bold;margin-bottom:4px;">Sold By (Seller)</div>
                <div style="font-size:12px;font-weight:bold;margin-bottom:2px;">{{ $legalName }}</div>
                <div style="font-size:10.5px;color:#444444;line-height:1.5;">{{ $seller['address'] ?? '' }}</div>
                <div style="margin-top:4px;font-size:10.5px;">
                    <span style="color:{{ $brand }};font-weight:bold;">GSTIN :</span> {{ $seller['gstin'] ?? '-' }}
                </div>
            </td>
            <td width="42%" valign="top">
                <table width="100%" cellpadding="10" cellspacing="0" style="border:1px solid {{ $border }};text-align:center;">
                    <tr>
                        <td align="center">
                            <div style="color:{{ $brand }};font-size:16px;font-weight:bold;letter-spacing:0.5px;">{{ $brandName }}</div>
                            <div style="font-size:9px;color:#444444;margin-bottom:8px;">A Brand of {{ $legalName }}</div>
                            <div style="border-top:1px solid {{ $border }};margin:6px 0 8px;"></div>
                            <table width="100%" cellpadding="2" cellspacing="0" style="font-size:10px;color:#444444;">
                                <tr>
                                    <td width="14" style="color:{{ $brand }};">&#9679;</td>
                                    <td align="left">{{ $website }}</td>
                                </tr>
                                <tr>
                                    <td style="color:{{ $brand }};">&#9679;</td>
                                    <td align="left">{{ $sellerEmail }}</td>
                                </tr>
                                <tr>
                                    <td style="color:{{ $brand }};">&#9679;</td>
                                    <td align="left">{{ $sellerPhone }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Billing + Shipping --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:12px;">
        <tr>
            <td width="50%" valign="top" style="padding-right:6px;">
                <table width="100%" cellpadding="10" cellspacing="0" style="border:1px solid {{ $border }};font-size:10.5px;">
                    <tr>
                        <td valign="top">
                            <div style="color:{{ $brand }};font-size:11px;font-weight:bold;margin-bottom:4px;">Billing Address</div>
                            <div style="font-weight:bold;font-size:11px;margin-bottom:2px;">{{ $inv['customer_name'] }}</div>
                            <div style="color:#444444;line-height:1.5;">{{ $billingText }}</div>
                            <div style="margin-top:4px;">
                                <span style="color:{{ $brand }};font-weight:bold;">GSTIN (if any):</span> {{ $inv['customer_gst_number'] ?: '-' }}
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
            <td width="50%" valign="top" style="padding-left:6px;">
                <table width="100%" cellpadding="10" cellspacing="0" style="border:1px solid {{ $border }};font-size:10.5px;">
                    <tr>
                        <td valign="top">
                            <div style="color:{{ $brand }};font-size:11px;font-weight:bold;margin-bottom:4px;">Shipping Address</div>
                            <div style="font-weight:bold;font-size:11px;margin-bottom:2px;">{{ $inv['customer_name'] }}</div>
                            <div style="color:#444444;line-height:1.5;">{{ $inv['shipping'] }}</div>
                            <div style="margin-top:4px;">
                                <span style="color:{{ $brand }};font-weight:bold;">Phone:</span> {{ $inv['customer_phone'] }}
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Product Table --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:10px;font-size:9.5px;">
        <thead>
            <tr bgcolor="{{ $tableHead }}" style="background-color:{{ $tableHead }};">
                <th bgcolor="{{ $tableHead }}" style="background-color:{{ $tableHead }};color:#ffffff;border:1px solid {{ $tableHead }};font-weight:bold;text-align:center;padding:0;"><div style="background-color:{{ $tableHead }};color:#ffffff;padding:7px 4px;">Sr. No.</div></th>
                <th bgcolor="{{ $tableHead }}" style="background-color:{{ $tableHead }};color:#ffffff;border:1px solid {{ $tableHead }};font-weight:bold;text-align:center;padding:0;"><div style="background-color:{{ $tableHead }};color:#ffffff;padding:7px 4px;">Product</div></th>
                <th bgcolor="{{ $tableHead }}" style="background-color:{{ $tableHead }};color:#ffffff;border:1px solid {{ $tableHead }};font-weight:bold;text-align:center;padding:0;"><div style="background-color:{{ $tableHead }};color:#ffffff;padding:7px 4px;">HSN Code</div></th>
                <th bgcolor="{{ $tableHead }}" style="background-color:{{ $tableHead }};color:#ffffff;border:1px solid {{ $tableHead }};font-weight:bold;text-align:center;padding:0;"><div style="background-color:{{ $tableHead }};color:#ffffff;padding:7px 4px;">Qty</div></th>
                <th bgcolor="{{ $tableHead }}" style="background-color:{{ $tableHead }};color:#ffffff;border:1px solid {{ $tableHead }};font-weight:bold;text-align:center;padding:0;"><div style="background-color:{{ $tableHead }};color:#ffffff;padding:7px 4px;">Rate ({!! $rupee !!})</div></th>
                <th bgcolor="{{ $tableHead }}" style="background-color:{{ $tableHead }};color:#ffffff;border:1px solid {{ $tableHead }};font-weight:bold;text-align:center;padding:0;"><div style="background-color:{{ $tableHead }};color:#ffffff;padding:7px 4px;">Taxable Value ({!! $rupee !!})</div></th>
                <th bgcolor="{{ $tableHead }}" style="background-color:{{ $tableHead }};color:#ffffff;border:1px solid {{ $tableHead }};font-weight:bold;text-align:center;padding:0;"><div style="background-color:{{ $tableHead }};color:#ffffff;padding:7px 4px;">GST Rate</div></th>
                <th bgcolor="{{ $tableHead }}" style="background-color:{{ $tableHead }};color:#ffffff;border:1px solid {{ $tableHead }};font-weight:bold;text-align:center;padding:0;"><div style="background-color:{{ $tableHead }};color:#ffffff;padding:7px 4px;">IGST ({!! $rupee !!})</div></th>
                <th bgcolor="{{ $tableHead }}" style="background-color:{{ $tableHead }};color:#ffffff;border:1px solid {{ $tableHead }};font-weight:bold;text-align:center;padding:0;"><div style="background-color:{{ $tableHead }};color:#ffffff;padding:7px 4px;">CGST ({!! $rupee !!})</div></th>
                <th bgcolor="{{ $tableHead }}" style="background-color:{{ $tableHead }};color:#ffffff;border:1px solid {{ $tableHead }};font-weight:bold;text-align:center;padding:0;"><div style="background-color:{{ $tableHead }};color:#ffffff;padding:7px 4px;">SGST ({!! $rupee !!})</div></th>
                <th bgcolor="{{ $tableHead }}" style="background-color:{{ $tableHead }};color:#ffffff;border:1px solid {{ $tableHead }};font-weight:bold;text-align:center;padding:0;"><div style="background-color:{{ $tableHead }};color:#ffffff;padding:7px 4px;">Total ({!! $rupee !!})</div></th>
            </tr>
        </thead>
        <tbody>
            @forelse($inv['line_items'] as $item)
                <tr>
                    <td style="border:1px solid #dddddd;padding:8px 4px;text-align:center;vertical-align:middle;">{{ $item['sr_no'] }}</td>
                    <td style="border:1px solid #dddddd;padding:8px 4px 8px 8px;text-align:left;vertical-align:middle;">
                        {{ $item['product_name'] }}@if(!empty($item['variant'])) ({{ $item['variant'] }})@endif
                    </td>
                    <td style="border:1px solid #dddddd;padding:8px 4px;text-align:center;vertical-align:middle;">{{ $item['hsn_code'] }}</td>
                    <td style="border:1px solid #dddddd;padding:8px 4px;text-align:center;vertical-align:middle;">{{ $item['qty'] }}</td>
                    <td style="border:1px solid #dddddd;padding:8px 4px;text-align:center;vertical-align:middle;">{{ $fmt($item['rate']) }}</td>
                    <td style="border:1px solid #dddddd;padding:8px 4px;text-align:center;vertical-align:middle;">{{ $fmt($item['taxable_value']) }}</td>
                    <td style="border:1px solid #dddddd;padding:8px 4px;text-align:center;vertical-align:middle;">{{ $item['gst_rate'] }}%</td>
                    <td style="border:1px solid #dddddd;padding:8px 4px;text-align:center;vertical-align:middle;">{{ $fmtCell($item['igst_amount']) }}</td>
                    <td style="border:1px solid #dddddd;padding:8px 4px;text-align:center;vertical-align:middle;">{{ $fmtCell($item['cgst_amount']) }}</td>
                    <td style="border:1px solid #dddddd;padding:8px 4px;text-align:center;vertical-align:middle;">{{ $fmtCell($item['sgst_amount']) }}</td>
                    <td style="border:1px solid #dddddd;padding:8px 4px;text-align:center;vertical-align:middle;">{{ $fmt($item['line_total']) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="border:1px solid #dddddd;text-align:center;padding:12px;">No line items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Totals --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:14px;">
        <tr>
            <td width="55%" valign="top" style="padding-right:12px;">
                <div style="color:{{ $brand }};font-size:11px;font-weight:bold;margin-bottom:2px;">Total Amount (in words)</div>
                <div style="font-weight:bold;font-size:11px;">{{ $inv['amount_in_words'] }}</div>
            </td>
            <td width="45%" valign="top">
                <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:10.5px;min-width:200px;">
                    <tr>
                        <td style="border:1px solid #dddddd;padding:4px 10px;color:#444444;">Total Taxable Value</td>
                        <td align="right" style="border:1px solid #dddddd;padding:4px 10px;font-weight:bold;">{!! $rupee !!} {{ $fmt($inv['taxable_amount']) }}</td>
                    </tr>
                    @if($isSameState)
                        <tr>
                            <td style="border:1px solid #dddddd;padding:4px 10px;color:#444444;">CGST @ {{ $cgstPct }}%</td>
                            <td align="right" style="border:1px solid #dddddd;padding:4px 10px;font-weight:bold;">{!! $rupee !!} {{ $fmt($inv['cgst_amount']) }}</td>
                        </tr>
                        <tr>
                            <td style="border:1px solid #dddddd;padding:4px 10px;color:#444444;">SGST @ {{ $sgstPct }}%</td>
                            <td align="right" style="border:1px solid #dddddd;padding:4px 10px;font-weight:bold;">{!! $rupee !!} {{ $fmt($inv['sgst_amount']) }}</td>
                        </tr>
                    @else
                        <tr>
                            <td style="border:1px solid #dddddd;padding:4px 10px;color:#444444;">IGST @ {{ $igstPct }}%</td>
                            <td align="right" style="border:1px solid #dddddd;padding:4px 10px;font-weight:bold;">{!! $rupee !!} {{ $fmt($inv['igst_amount']) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="border:1px solid #dddddd;padding:4px 10px;color:#444444;">Total GST</td>
                        <td align="right" style="border:1px solid #dddddd;padding:4px 10px;font-weight:bold;">{!! $rupee !!} {{ $fmt($inv['gst_amount']) }}</td>
                    </tr>
                    @if(($inv['discount_amount'] ?? 0) > 0)
                        <tr>
                            <td style="border:1px solid #dddddd;padding:4px 10px;color:#444444;">Discount</td>
                            <td align="right" style="border:1px solid #dddddd;padding:4px 10px;font-weight:bold;">- {!! $rupee !!} {{ $fmt($inv['discount_amount']) }}</td>
                        </tr>
                    @endif
                    @if(($inv['delivery_charges'] ?? 0) > 0)
                        <tr>
                            <td style="border:1px solid #dddddd;padding:4px 10px;color:#444444;">Shipping Charges</td>
                            <td align="right" style="border:1px solid #dddddd;padding:4px 10px;font-weight:bold;">{!! $rupee !!} {{ $fmt($inv['delivery_charges']) }}</td>
                        </tr>
                    @endif
                    @if(($inv['cod_charges'] ?? 0) > 0)
                        <tr>
                            <td style="border:1px solid #dddddd;padding:4px 10px;color:#444444;">COD Charges</td>
                            <td align="right" style="border:1px solid #dddddd;padding:4px 10px;font-weight:bold;">{!! $rupee !!} {{ $fmt($inv['cod_charges']) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="border:1px solid {{ $border }};padding:4px 10px;background:{{ $brandLight }};color:{{ $brand }};font-weight:bold;font-size:11px;">Total Invoice Amount</td>
                        <td align="right" style="border:1px solid {{ $border }};padding:4px 10px;background:{{ $brandLight }};color:{{ $brand }};font-weight:bold;font-size:11px;">{!! $rupee !!} {{ $fmt($inv['total_invoice_amount']) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Notes + Signature --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:14px;">
        <tr>
            <td width="62%" valign="top">
                <table width="100%" cellpadding="10" cellspacing="0" style="border:1px solid {{ $border }};background:{{ $brandLight }};font-size:9px;">
                    <tr>
                        <td>
                            <div style="color:{{ $brand }};font-size:11px;font-weight:bold;margin-bottom:8px;padding-bottom:6px;border-bottom:1px solid {{ $border }};">Notes</div>
                            <table width="100%" cellpadding="0" cellspacing="0" style="font-size:9px;color:#444444;line-height:1.6;">
                                <tr>
                                    <td width="18" valign="top" style="color:{{ $brand }};font-weight:bold;padding:2px 6px 6px 0;">1.</td>
                                    <td style="padding:2px 0 6px;">This is a computer-generated invoice and does not require a physical signature.</td>
                                </tr>
                                <tr>
                                    <td valign="top" style="color:{{ $brand }};font-weight:bold;padding:2px 6px 6px 0;">2.</td>
                                    <td style="padding:2px 0 6px;">Goods once sold will not be taken back or exchanged unless defective.</td>
                                </tr>
                                <tr>
                                    <td valign="top" style="color:{{ $brand }};font-weight:bold;padding:2px 6px 0 0;">3.</td>
                                    <td style="padding:2px 0 0;">For any queries, contact <span style="color:{{ $brand }};font-weight:bold;">{{ $sellerEmail }}</span> or call <span style="color:{{ $brand }};font-weight:bold;">{{ $sellerPhone }}</span>.</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
            <td width="38%" valign="bottom" align="center">
                <div style="font-size:10px;color:#444444;margin-bottom:6px;">For {{ $legalName }}</div>
                @if(!empty($sealSrc))
                    <img src="{{ $sealSrc }}" alt="Authorized Signatory" style="width:90px;height:90px;object-fit:contain;margin:0 auto 4px;">
                @else
                    <table cellpadding="0" cellspacing="0" align="center" style="width:90px;height:90px;border:2px solid #2b6cb0;border-radius:45px;margin-bottom:4px;">
                        <tr>
                            <td align="center" valign="middle" style="color:#2b6cb0;font-size:7px;font-weight:bold;line-height:1.3;text-align:center;">
                                {{ $stampLines }}
                            </td>
                        </tr>
                    </table>
                @endif
                <div style="font-size:9px;color:#444444;">Authorized Signatory</div>
            </td>
        </tr>
    </table>

    {{-- Thank you --}}
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding-top:6px;border-top:1px solid #eeeeee;font-size:11px;color:#444444;">
                Thank you for shopping with <span style="color:{{ $brand }};font-weight:bold;">{{ $brandName }}!</span>
            </td>
        </tr>
    </table>

</div>
