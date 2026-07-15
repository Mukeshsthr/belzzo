<?php

namespace App\Services;

use App\Models\tbl_order;
use App\Models\tbl_setting;
use App\Models\tbl_shipping_billing_address;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
    public function build(int $orderId, bool $persistMeta = true, bool $forPdf = false): array
    {
        $order = tbl_order::where('order_id', $orderId)->firstOrFail();
        $settings = tbl_setting::where('id', 1)->first() ?? new tbl_setting();

        if ($persistMeta) {
            $this->ensureInvoiceMeta($order);
            $order->refresh();
        }

        $lineItems = $this->fetchLineItems($order);
        $billing = $this->resolveBillingAddress($order);
        $isSameState = $this->isSameState($order->shipping_state, $settings);
        $couponMeta = $this->resolveCouponMeta($order);

        $invoiceAmount = (float) $order->final_amount;
        if ($invoiceAmount <= 0) {
            $invoiceAmount = (float) ($order->final_amount_with_gst > 0 ? $order->final_amount_with_gst : 0);
            $invoiceAmount = round($invoiceAmount + (float) ($order->cod_charges ?? 0), 2);
        }
        $invoiceNo = $order->invoice_no ?: $this->generateInvoiceNumber();
        $invoiceDateRaw = $order->invoice_date ?: now()->toDateString();
        $amountInWords = $order->amount_in_words ?: AmountToWordsService::convert($invoiceAmount);

        return [
            'order' => $order,
            'settings' => $settings,
            'line_items' => $lineItems,
            'billing' => $billing,
            'shipping' => $this->formatShippingAddress($order),
            'is_same_state' => $isSameState,
            'invoice_no' => $invoiceNo,
            'invoice_date' => Carbon::parse($invoiceDateRaw)->format('d M Y'),
            'order_no' => $order->order_no,
            'order_date' => $order->order_date ? Carbon::parse($order->order_date)->format('d M Y') : '-',
            'awb_no' => $order->awb_no,
            'payment_mode' => $order->payment_mode,
            'payment_status' => (int) $order->payment_status, // ← Keep as int for logic in blade
            'payment_status_label' => $this->paymentStatusLabel((int) $order->payment_status),
            'customer_name' => trim($order->shipping_first_nm . ' ' . $order->shipping_last_nm),
            'customer_email' => $order->shipping_email,
            'customer_phone' => $order->shipping_phone,
            'customer_gst_number' => $billing->gst_number ?? $order->customer_gst_number ?? '',
            'taxable_amount' => (float) $order->taxable_amount,
            'cgst_percentage' => (float) $order->cgst_percentage,
            'cgst_amount' => (float) $order->cgst_amount,
            'sgst_percentage' => (float) $order->sgst_percentage,
            'sgst_amount' => (float) $order->sgst_amount,
            'igst_percentage' => (float) $order->igst_percentage,
            'igst_amount' => (float) $order->igst_amount,
            'gst_percentage' => (float) $order->gst_percentage,
            'gst_amount' => (float) $order->gst_amount,
            'delivery_charges' => (float) $order->delivery_charges,
            'cod_charges' => (float) ($order->cod_charges ?? 0),
            'discount_amount' => (float) $order->discount_amount,
            'coupon_code' => $couponMeta['coupon_code'],
            'coupon_discount' => $couponMeta['coupon_discount'],
            'product_total' => (float) $order->total_amount,
            'subtotal_amount' => (float) $order->total_amount,
            'grand_total' => $invoiceAmount,
            'total_invoice_amount' => $invoiceAmount,
            'amount_in_words' => $amountInWords,
			'partial_cod_amount' => (float) ($order->partial_cod_amount ?? 0),
            'remaining_cod_amount' => (float) ($order->remaining_cod_amount ?? 0),
            'seller' => $this->sellerDetails($settings),
            'for_pdf' => $forPdf,
            'logo_url' => $this->resolveLogoSrc($settings, true) ?: $this->resolveLogoSrc($settings, false),
            'signature_url' => $this->resolveAssetSrc($settings->invoice_signature ?? '', true)
                ?: $this->resolveAssetSrc($settings->invoice_signature ?? '', false),
            'seal_url' => $this->resolveSealSrc($settings, true) ?: $this->resolveSealSrc($settings, false),
            'font_base_url' => rtrim(config('app.url'), '/') . '/resources/assets/fonts/lufga-cufonfonts/',
        ];
    }

    public function resolveLogoSrc($settings, bool $forPdf = false): string
    {
        $custom = $this->resolveHeaderLogoPath($settings->header_logo ?? '');

        if ($forPdf) {
            foreach ($this->pdfLogoCandidates($custom) as $candidate) {
                $embedded = $this->imageToDataUri($candidate);
                if ($embedded) {
                    return $embedded;
                }
            }

            return '';
        }

        if ($custom !== '') {
            return $this->assetUrl($custom) ?? $this->defaultLogoUrl();
        }

        return $this->defaultLogoUrl();
    }

    private function resolveHeaderLogoPath(?string $headerLogo): string
    {
        $headerLogo = trim((string) $headerLogo);
        if ($headerLogo === '') {
            return '';
        }

        if (str_starts_with($headerLogo, 'http') || str_contains($headerLogo, '/')) {
            return $headerLogo;
        }

        return 'resources/assets/upload/logo_img/' . ltrim($headerLogo, '/');
    }

    public function resolveAssetSrc(?string $path, bool $forPdf = false): ?string
    {
        if (empty($path)) {
            return null;
        }

        if ($forPdf) {
            return $this->imageToDataUri($path);
        }

        return $this->assetUrl($path);
    }

    public function imageToDataUri($path): ?string
    {
        $file = $this->resolveLocalPath($path);
        if (!$file || !is_readable($file)) {
            return null;
        }

        $mime = mime_content_type($file) ?: 'image/png';
        if (!in_array($mime, ['image/png', 'image/jpeg', 'image/gif', 'image/webp'], true)) {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($file));
    }

    private function pdfLogoCandidates(string $customPath = ''): array
    {
        $candidates = [];

        if ($customPath !== '') {
            $candidates[] = $customPath;
        }

        $candidates = array_merge($candidates, [
            'resources/assets/images/logo/logo.png',
            'resources/assets/images/logo.png',
            'resources/assets/images/logo/logo.jpg',
            'resources/assets/images/logo/logo.jpeg',
            'resources/assets/images/logo/logo.webp',
            'resources/assets/images/logo.webp',
            resource_path('assets/images/logo/logo.png'),
            resource_path('assets/images/logo.png'),
            resource_path('assets/images/logo.webp'),
        ]);

        return array_values(array_unique(array_filter($candidates)));
    }

    private function defaultLogoUrl(): string
    {
        $base = rtrim(config('app.url'), '/');

        if (is_file(public_path('resources/assets/images/logo/logo.png')) || is_file(base_path('resources/assets/images/logo/logo.png'))) {
            return $base . '/resources/assets/images/logo/logo.png';
        }

        return $base . '/resources/assets/images/logo.svg';
    }

    private function resolveLocalPath($path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $candidates = [];

        if (is_string($path) && is_file($path)) {
            return $path;
        }

        $path = (string) $path;

        if (str_starts_with($path, 'http')) {
            $base = rtrim(config('app.url'), '/');
            if (str_starts_with($path, $base)) {
                $relative = ltrim(str_replace($base, '', $path), '/');
                $candidates[] = public_path($relative);
                $candidates[] = base_path($relative);
            }
        } else {
            $relative = ltrim($path, '/');
            $candidates[] = public_path($relative);
            $candidates[] = base_path($relative);
            $candidates[] = resource_path(str_replace('resources/', '', $relative));
        }

        $candidates[] = resource_path('assets/images/logo/logo.png');

        foreach (array_unique($candidates) as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    public function ensureInvoiceMeta(tbl_order $order): void
    {
        $updates = [];
        $invoiceAmount = (float) ($order->final_amount_with_gst > 0 ? $order->final_amount_with_gst : $order->final_amount);

        if (empty($order->invoice_no)) {
            $updates['invoice_no'] = $this->generateInvoiceNumber();
        }
        if (empty($order->invoice_date)) {
            $updates['invoice_date'] = now()->toDateString();
        }
        if (empty($order->amount_in_words)) {
            $updates['amount_in_words'] = AmountToWordsService::convert($invoiceAmount);
        }

        if (!empty($updates)) {
            tbl_order::where('order_id', $order->order_id)->update($updates);
        }
    }

    public function generateInvoiceNumber(): string
    {
        $year = date('Y');
        $last = tbl_order::whereNotNull('invoice_no')
            ->where('invoice_no', 'like', "BEL-{$year}-%")
            ->orderByDesc('order_id')
            ->value('invoice_no');

        $seq = 1;
        if ($last && preg_match('/BEL-\d{4}-(\d+)/', $last, $matches)) {
            $seq = ((int) $matches[1]) + 1;
        }

        return sprintf('BEL-%s-%06d', $year, $seq);
    }

    public function storePdf(int $orderId, string $pdfBinary): string
    {
        $order = tbl_order::where('order_id', $orderId)->firstOrFail();
        $this->ensureInvoiceMeta($order);
        $order->refresh();

        $filename = ($order->invoice_no ?: 'invoice-' . $order->order_no) . '.pdf';
        $path = 'invoices/' . $filename;

        Storage::disk('local')->put($path, $pdfBinary);
        tbl_order::where('order_id', $orderId)->update(['invoice_pdf_path' => $path]);

        return $path;
    }

    private function fetchLineItems(tbl_order $order): array
    {
        $detailIds = array_filter(array_map('trim', explode(',', (string) $order->order_dt_id)));
        if (empty($detailIds)) {
            return [];
        }

        $rows = DB::table('tbl_order_details as od')
            ->leftJoin('tbl_product as p', 'od.product_id', '=', 'p.product_id')
            ->leftJoin('tbl_product_sell as ps', 'od.product_sell_id', '=', 'ps.product_sell_id')
            ->leftJoin('tbl_color as c', 'ps.color_id', '=', 'c.color_id')
            ->leftJoin('tbl_size as s', 'ps.size_id', '=', 's.size_id')
            ->leftJoin('tbl_accessory as acc', 'od.accessory_id', '=', 'acc.accessory_id')
            ->whereIn('od.order_detail_id', $detailIds)
            ->select(
                'od.*',
                DB::raw('COALESCE(p.product_nm, acc.accessory_nm) as product_name'),
                DB::raw('COALESCE(p.product_cd, acc.accessory_id) as sku'),
                DB::raw('COALESCE(p.hsn_code, "") as hsn_code'),
                'c.color_nm',
                's.size'
            )
            ->get();

        $settings = tbl_setting::where('id', 1)->first();
        $isSameState = $this->isSameState($order->shipping_state, $settings);
        $orderLineTotal = max(0.01, (float) $order->total_amount - (float) $order->discount_amount);

        $items = [];
        $sr = 1;
        foreach ($rows as $row) {
            $lineTotal = round((float) $row->product_price * (int) $row->qty, 2);
            $share = $orderLineTotal > 0 ? ($lineTotal / $orderLineTotal) : 1;
            $lineTaxable = round((float) $order->taxable_amount * $share, 2);
            $lineCgst = round((float) $order->cgst_amount * $share, 2);
            $lineSgst = round((float) $order->sgst_amount * $share, 2);
            $lineIgst = round((float) $order->igst_amount * $share, 2);
            $lineGstTotal = round($lineCgst + $lineSgst + $lineIgst, 2);

            $variant = trim(implode(', ', array_filter([
                $row->color_nm ?? '',
                $row->size ? 'Size ' . $row->size : '',
            ])));

            $items[] = [
                'sr_no' => $sr++,
                'product_name' => $row->product_name,
                'variant' => $variant,
                'sku' => $row->sku,
                'hsn_code' => trim((string) $row->hsn_code) !== '' ? trim((string) $row->hsn_code) : '-',
                'qty' => (int) $row->qty,
                'rate' => (float) $row->product_price,
                'taxable_value' => $lineTaxable,
                'gst_rate' => (float) $order->gst_percentage,
                'cgst_amount' => $isSameState ? $lineCgst : null,
                'sgst_amount' => $isSameState ? $lineSgst : null,
                'igst_amount' => $isSameState ? null : $lineIgst,
                'line_total' => round($lineTaxable + $lineGstTotal, 2),
            ];
        }

        return $items;
    }

    private function resolveCouponMeta(tbl_order $order): array
    {
        $discount = round((float) $order->discount_amount, 2);
        $couponCode = null;

        if (!empty($order->coupon_code_id)) {
            $couponCode = DB::table('tbl_coupon_code')
                ->where('code_id', $order->coupon_code_id)
                ->value('coupon_code');
        }

        return [
            'coupon_code' => $couponCode,
            'coupon_discount' => $couponCode ? $discount : 0.0,
        ];
    }

    public function resolveSealSrc($settings, bool $forPdf = false): ?string
    {
        $candidates = array_values(array_unique(array_filter([
            $settings->company_seal ?? null,
            $settings->invoice_signature ?? null,
            'resources/assets/signature.png',
            'resources/assets/images/signature.png',
            resource_path('assets/signature.png'),
        ])));

        if ($forPdf) {
            foreach ($candidates as $candidate) {
                $embedded = $this->imageToDataUri($candidate);
                if ($embedded) {
                    return $embedded;
                }
            }

            return null;
        }

        foreach ($candidates as $candidate) {
            $url = $this->resolveAssetSrc($candidate, false);
            if ($url) {
                return $url;
            }
        }

        return rtrim(config('app.url'), '/') . '/resources/assets/signature.png';
    }

    private function sellerDetails($settings): array
    {
        return [
            'legal_name' => $settings->seller_legal_name ?? $settings->invoice_company_name ?? 'Aurixa Global LLP',
            'brand_name' => 'BELZZO',
            'address' => $settings->address ?? 'Block A GF 2, Rudram Skyview, Gota Police Station, Daskroi, Ahmedabad, Gujarat, 382481',
            'gstin' => $settings->seller_gstin ?? '24ACMFA8330R1ZU',
            'state' => $settings->seller_state ?? GstCalculationService::SELLER_STATE,
            'email' => $settings->invoice_email ?? $settings->email_1 ?? 'support@belzzo.com',
            'phone' => $settings->toll_free_number ?? $settings->invoice_phone ?? $settings->contact_1 ?? '',
            'website' => $settings->invoice_domain ?? 'www.belzzo.com',
        ];
    }

    private function resolveBillingAddress(tbl_order $order)
    {
        if (!empty($order->billing_id)) {
            $billing = tbl_shipping_billing_address::where('address_id', $order->billing_id)->first();
            if ($billing) {
                return $billing;
            }
        }

        return (object) [
            'first_name' => $order->shipping_first_nm,
            'last_name' => $order->shipping_last_nm,
            'street_address_1' => $order->shipping_address_1,
            'street_address_2' => $order->shipping_address_2,
            'city' => $order->shipping_city,
            'state' => $order->shipping_state,
            'pincode' => $order->shipping_pincode,
            'phone_no' => $order->shipping_phone,
            'gst_number' => $order->customer_gst_number ?? '',
        ];
    }

    private function formatShippingAddress(tbl_order $order): string
    {
        return trim(implode(', ', array_filter([
            trim($order->shipping_first_nm . ' ' . $order->shipping_last_nm),
            $order->shipping_address_1,
            $order->shipping_address_2,
            $order->shipping_city,
            $order->shipping_state . ' - ' . $order->shipping_pincode,
        ])));
    }

    private function formatBillingAddress($billing): string
    {
        return trim(implode(', ', array_filter([
            trim(($billing->first_name ?? '') . ' ' . ($billing->last_name ?? '')),
            $billing->street_address_1 ?? '',
            $billing->street_address_2 ?? '',
            ($billing->city ?? '') . ', ' . ($billing->state ?? '') . ' - ' . ($billing->pincode ?? ''),
        ])));
    }

    public function billingAddressText($billing): string
    {
        return $this->formatBillingAddress($billing);
    }

    private function isSameState(?string $customerState, $settings): bool
    {
        $sellerState = $settings->seller_state ?? GstCalculationService::SELLER_STATE;
        return strcasecmp(trim((string) $customerState), trim((string) $sellerState)) === 0;
    }

    private function paymentStatusLabel(int $status): string
    {
        return match ($status) {
            1 => 'Paid',
            2 => 'Failed',
            default => 'Pending',
        };
    }

    private function assetUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return rtrim(config('app.url'), '/') . '/' . ltrim($path, '/');
    }
}
