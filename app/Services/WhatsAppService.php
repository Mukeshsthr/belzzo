<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Send the order_detail WhatsApp template to a customer.
     */
    public function sendOrderDetailTemplate(string $to, string $orderNo, ?string $callbackData = null): array
    {
        $phoneNumberId = trim((string) config('services.whatsapp.phone_number_id'));
        $accessToken = trim((string) config('services.whatsapp.access_token'));

        if ($phoneNumberId === '' || $accessToken === '') {
            Log::warning('WhatsApp credentials not configured; order notification skipped.', [
                'phone_number_id_set' => $phoneNumberId !== '',
                'access_token_set' => $accessToken !== '',
            ]);

            return [
                'success' => false,
                'message' => 'WhatsApp not configured. Set WHATSAPP_PHONE_NUMBER_ID and WHATSAPP_ACCESS_TOKEN in .env, then run: php artisan config:clear',
            ];
        }

        if (str_starts_with($accessToken, 'EAA') === false && strlen($accessToken) < 20) {
            Log::warning('WhatsApp access token looks too short or empty after trim.');
        }

        $to = $this->formatPhoneNumber($to);
        if (strlen($to) < 12) {
            return [
                'success' => false,
                'message' => 'Invalid phone number: ' . $to,
            ];
        }

        $orderNo = $this->sanitizeTemplateParameter($orderNo);

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $to,
            'type' => 'template',
            'template' => [
                'name' => config('services.whatsapp.template_name', 'order_detail'),
                'language' => [
                    'code' => config('services.whatsapp.template_lang', 'en'),
                ],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => [
                            [
                                'type' => 'text',
                                'text' => $orderNo,
                            ],
                        ],
                    ],
                ],
            ],
        ];

        if ($callbackData !== null && $callbackData !== '') {
            $payload['biz_opaque_callback_data'] = (string) $callbackData;
        }

        try {
            $apiVersion = config('services.whatsapp.api_version', 'v21.0');
            $apiBase = rtrim((string) config('services.whatsapp.api_base_url', 'https://graph.facebook.com'), '/');
            $url = "{$apiBase}/{$apiVersion}/{$phoneNumberId}/messages";

            Log::info('WhatsApp send request', [
                'url' => $url,
                'to' => $to,
                'order_no' => $orderNo,
                'template' => config('services.whatsapp.template_name', 'order_detail'),
            ]);

            $response = Http::timeout(30)
                ->withToken($accessToken)
                ->acceptJson()
                ->post($url, $payload);

            if ($response->successful()) {
                Log::info('WhatsApp order notification sent', [
                    'to' => $to,
                    'response' => $response->json(),
                ]);

                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            $errorBody = $response->json();
            $errorMessage = $errorBody['error']['message'] ?? $response->body();

            Log::error('WhatsApp API error', [
                'to' => $to,
                'status' => $response->status(),
                'error' => $errorMessage,
                'body' => $response->body(),
            ]);

            if ($response->status() === 401) {
                $errorMessage = 'WhatsApp Authentication Error — use a valid Meta access token (starts with EAA...) from Meta Business Suite → WhatsApp → API Setup.';
            }

            return [
                'success' => false,
                'message' => $errorMessage,
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('WhatsApp send failed: ' . $e->getMessage(), [
                'to' => $to,
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function formatPhoneNumber(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        if (strlen($digits) === 10) {
            return '91' . $digits;
        }

        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            return '91' . substr($digits, 1);
        }

        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            return $digits;
        }

        return $digits;
    }

    /**
     * Meta template body parameters must not contain newlines/tabs or 5+ spaces.
     */
    private function sanitizeTemplateParameter(string $text): string
    {
        $text = preg_replace('/[\n\r\t]+/', ' ', $text) ?? $text;
        $text = preg_replace('/ {5,}/', '    ', $text) ?? $text;

        return trim($text);
    }
}
