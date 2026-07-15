<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use App\Models\RefundTransaction;

class RazorpayRefundService
{
    private string $key;
    private string $secret;

    public function __construct()
    {
        $this->key    = env('RAZORPAY_KEY',    'rzp_live_SHtyD4S2cSRnDE');
        $this->secret = env('RAZORPAY_SECRET', 'AF3yDHOboDsb2j85PbsMRkEX');
    }

    /**
     * Create a full refund for a given Razorpay payment ID.
     *
     * @param  string $paymentId   Razorpay payment ID (pay_xxx)
     * @param  float  $amount      Amount in INR (will be converted to paise)
     * @param  array  $notes       Optional notes
     * @return array               ['status' => 'initiated'|'failed', 'refund' => [...], 'error' => '...']
     */
    public function createRefund(string $paymentId, float $amount, array $notes = []): array
    {
        try {
            $amountInPaise = (int) round($amount * 100);

            // Use HTTP API directly — more reliable than SDK for refunds
            $response = Http::withBasicAuth($this->key, $this->secret)
                ->timeout(30)
                ->post("https://api.razorpay.com/v1/payments/{$paymentId}/refund", [
                    'amount' => $amountInPaise,
                    'speed'  => 'normal',
                    'notes'  => $notes,
                ]);

            $body = $response->json();

            Log::info('Razorpay Refund Response', [
                'payment_id' => $paymentId,
                'status'     => $response->status(),
                'body'       => $body,
            ]);

            if ($response->successful() && !empty($body['id'])) {
                return [
                    'status' => 'initiated',
                    'refund' => $body,
                ];
            }

            $errDesc = $body['error']['description'] ?? ($body['description'] ?? 'Refund failed');
            return [
                'status' => 'failed',
                'error'  => $errDesc,
                'body'   => $body,
            ];
        } catch (\Exception $e) {
            Log::error('Razorpay Refund Exception', ['error' => $e->getMessage()]);
            return ['status' => 'failed', 'error' => $e->getMessage()];
        }
    }

    /**
     * Create a Razorpay Order (for collecting replacement price difference)
     *
     * @param  float  $amount   Amount in INR
     * @param  string $receipt  Unique receipt ID
     * @param  array  $notes
     * @return array
     */
    public function createOrder(float $amount, string $receipt, array $notes = []): array
    {
        try {
            $amountInPaise = (int) round($amount * 100);

            $response = Http::withBasicAuth($this->key, $this->secret)
                ->timeout(30)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount'   => $amountInPaise,
                    'currency' => 'INR',
                    'receipt'  => $receipt,
                    'notes'    => $notes,
                ]);

            $body = $response->json();

            if ($response->successful() && !empty($body['id'])) {
                return ['status' => 'created', 'order' => $body];
            }

            return ['status' => 'failed', 'error' => $body['error']['description'] ?? 'Order creation failed', 'body' => $body];
        } catch (\Exception $e) {
            Log::error('Razorpay Create Order Exception', ['error' => $e->getMessage()]);
            return ['status' => 'failed', 'error' => $e->getMessage()];
        }
    }

    /**
     * Verify Razorpay payment signature
     *
     * @param  string $orderId    Razorpay order ID
     * @param  string $paymentId  Razorpay payment ID
     * @param  string $signature  Razorpay signature
     * @return bool
     */
    public function verifySignature(string $orderId, string $paymentId, string $signature): bool
    {
        try {
            $api = new Api($this->key, $this->secret);
            $attributes = [
                'razorpay_order_id'   => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature'  => $signature,
            ];
            $api->utility->verifyPaymentSignature($attributes);
            return true;
        } catch (\Exception $e) {
            Log::warning('Razorpay Signature Verification Failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Fetch payment details from Razorpay
     */
    public function fetchPayment(string $paymentId): ?array
    {
        try {
            $response = Http::withBasicAuth($this->key, $this->secret)
                ->timeout(20)
                ->get("https://api.razorpay.com/v1/payments/{$paymentId}");

            return $response->successful() ? $response->json() : null;
        } catch (\Exception $e) {
            Log::error('Razorpay Fetch Payment Exception', ['error' => $e->getMessage()]);
            return null;
        }
    }
}
