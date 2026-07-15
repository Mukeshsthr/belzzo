<?php

namespace App\Services;

class GstCalculationService
{
    public const SELLER_STATE = 'Gujarat';

    public const SLAB_THRESHOLD = 2500;

    public const RATE_LOW = 5.0;

    public const RATE_HIGH = 18.0;

    /**
     * Calculate GST breakup from tax-inclusive order amount.
     * Product prices include GST; tax is extracted for display and invoice.
     *
     * @param  float  $orderAmountInclusive  Product subtotal after discount (GST included in price)
     * @param  string $customerState         Shipping state from checkout
     * @param  float  $shippingCharges       Delivery charges (excluded from GST slab)
     */
    public function calculate(float $orderAmountInclusive, string $customerState, float $shippingCharges = 0): array
    {
        $orderAmountInclusive = max(0, round($orderAmountInclusive, 2));
        $shippingCharges = max(0, round($shippingCharges, 2));
        $customerState = trim($customerState);

        if ($customerState === '' || $orderAmountInclusive <= 0) {
            return $this->emptyResult($shippingCharges);
        }

        $taxableAtLowRate = round($orderAmountInclusive / (1 + self::RATE_LOW / 100), 2);
        $gstPercentage = $taxableAtLowRate < self::SLAB_THRESHOLD ? self::RATE_LOW : self::RATE_HIGH;
        $taxableAmount = round($orderAmountInclusive / (1 + $gstPercentage / 100), 2);
        $gstAmount = round($orderAmountInclusive - $taxableAmount, 2);

        $isSameState = strcasecmp($customerState, self::SELLER_STATE) === 0;
        $gstType = $isSameState ? 'CGST+SGST' : 'IGST';

        $cgstPercentage = 0.0;
        $sgstPercentage = 0.0;
        $igstPercentage = 0.0;
        $cgstAmount = 0.0;
        $sgstAmount = 0.0;
        $igstAmount = 0.0;

        if ($isSameState) {
            $halfRate = $gstPercentage / 2;
            $cgstPercentage = $halfRate;
            $sgstPercentage = $halfRate;
            $cgstAmount = round($taxableAmount * ($halfRate / 100), 2);
            $sgstAmount = round($taxableAmount * ($halfRate / 100), 2);
            $roundingDiff = round($gstAmount - ($cgstAmount + $sgstAmount), 2);
            if ($roundingDiff !== 0.0) {
                $cgstAmount = round($cgstAmount + $roundingDiff, 2);
            }
        } else {
            $igstPercentage = $gstPercentage;
            $igstAmount = $gstAmount;
        }

        $finalAmountWithGst = round($orderAmountInclusive + $shippingCharges, 2);

        return [
            'gst_type' => $gstType,
            'is_same_state' => $isSameState,
            'inclusive_amount' => $orderAmountInclusive,
            'taxable_amount' => $taxableAmount,
            'cgst_percentage' => $cgstPercentage,
            'cgst_amount' => $cgstAmount,
            'sgst_percentage' => $sgstPercentage,
            'sgst_amount' => $sgstAmount,
            'igst_percentage' => $igstPercentage,
            'igst_amount' => $igstAmount,
            'gst_percentage' => $gstPercentage,
            'gst_amount' => $gstAmount,
            'shipping_charges' => $shippingCharges,
            'final_amount_with_gst' => $finalAmountWithGst,
            'grand_total' => $finalAmountWithGst,
        ];
    }

    /** Map service output to tbl_order columns. */
    public function toOrderColumns(array $gst): array
    {
        return [
            'taxable_amount' => $gst['taxable_amount'] ?? 0,
            'cgst_percentage' => $gst['cgst_percentage'] ?? 0,
            'cgst_amount' => $gst['cgst_amount'] ?? 0,
            'sgst_percentage' => $gst['sgst_percentage'] ?? 0,
            'sgst_amount' => $gst['sgst_amount'] ?? 0,
            'igst_percentage' => $gst['igst_percentage'] ?? 0,
            'igst_amount' => $gst['igst_amount'] ?? 0,
            'gst_percentage' => $gst['gst_percentage'] ?? 0,
            'gst_amount' => $gst['gst_amount'] ?? 0,
            'final_amount_with_gst' => $gst['final_amount_with_gst'] ?? 0,
        ];
    }

    private function emptyResult(float $shippingCharges = 0): array
    {
        return [
            'gst_type' => null,
            'is_same_state' => false,
            'taxable_amount' => 0,
            'cgst_percentage' => 0,
            'cgst_amount' => 0,
            'sgst_percentage' => 0,
            'sgst_amount' => 0,
            'igst_percentage' => 0,
            'igst_amount' => 0,
            'gst_percentage' => 0,
            'gst_amount' => 0,
            'shipping_charges' => round($shippingCharges, 2),
            'final_amount_with_gst' => round($shippingCharges, 2),
            'grand_total' => round($shippingCharges, 2),
        ];
    }
}
