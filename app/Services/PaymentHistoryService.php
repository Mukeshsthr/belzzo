<?php

namespace App\Services;

use App\Models\PaymentHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class PaymentHistoryService
{
    /**
     * Store a captured Razorpay payment from website checkout.
     *
     * @param  object|array  $paymentRazor  Razorpay payment entity or array payload
     */
    public function recordCapturedPayment(
        $paymentRazor,
        int $userId,
        array $orderIds,
        ?string $primaryOrderNo,
        ?string $razorpayOrderId,
        ?string $razorpaySignature,
        string $paymentType = 'Online',
        ?float $checkoutAmount = null
    ): PaymentHistory {
        $payload = is_array($paymentRazor)
            ? $paymentRazor
            : (method_exists($paymentRazor, 'toArray') ? $paymentRazor->toArray() : (array) $paymentRazor);

        $paymentId = $payload['id'] ?? null;
        if (!$paymentId) {
            throw new \InvalidArgumentException('Razorpay payment ID missing');
        }

        $existing = PaymentHistory::where('razorpay_payment_id', $paymentId)->first();
        if ($existing) {
            return $existing;
        }

        $amountPaise = (int) ($payload['amount'] ?? 0);
        $capturedAt = null;
        if (!empty($payload['created_at'])) {
            $capturedAt = Carbon::createFromTimestamp((int) $payload['created_at']);
        }

        return PaymentHistory::create([
            'user_id'             => $userId,
            'primary_order_id'    => $orderIds[0] ?? null,
            'order_ids'           => $orderIds,
            'primary_order_no'    => $primaryOrderNo,
            'razorpay_order_id'   => $razorpayOrderId ?? ($payload['order_id'] ?? null),
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature'  => $razorpaySignature,
            'amount'              => $checkoutAmount ?? round($amountPaise / 100, 2),
            'amount_paise'        => $amountPaise,
            'currency'            => $payload['currency'] ?? 'INR',
            'status'              => $payload['status'] ?? 'captured',
            'method'              => $payload['method'] ?? null,
            'payment_mode'        => $paymentType,
            'bank'                => $payload['bank'] ?? null,
            'wallet'              => $payload['wallet'] ?? null,
            'vpa'                 => $payload['vpa'] ?? null,
            'card_id'             => $payload['card_id'] ?? null,
            'email'               => $payload['email'] ?? null,
            'contact'             => $payload['contact'] ?? null,
            'fee'                 => isset($payload['fee']) ? round($payload['fee'] / 100, 2) : null,
            'tax'                 => isset($payload['tax']) ? round($payload['tax'] / 100, 2) : null,
            'captured_at'         => $capturedAt,
            'raw_response'        => $payload,
        ]);
    }

    /**
     * Safe wrapper — logs errors without breaking checkout.
     */
    public function recordCapturedPaymentSafely(
        $paymentRazor,
        int $userId,
        array $orderIds,
        ?string $primaryOrderNo,
        ?string $razorpayOrderId,
        ?string $razorpaySignature,
        string $paymentType = 'Online',
        ?float $checkoutAmount = null
    ): ?PaymentHistory {
        try {
            return $this->recordCapturedPayment(
                $paymentRazor,
                $userId,
                $orderIds,
                $primaryOrderNo,
                $razorpayOrderId,
                $razorpaySignature,
                $paymentType,
                $checkoutAmount
            );
        } catch (\Throwable $e) {
            Log::error('Payment history save failed', [
                'error'      => $e->getMessage(),
                'user_id'    => $userId,
                'order_ids'  => $orderIds,
                'payment_id' => is_array($paymentRazor) ? ($paymentRazor['id'] ?? null) : null,
            ]);

            return null;
        }
    }
}
