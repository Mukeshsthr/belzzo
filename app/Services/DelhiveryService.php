<?php

namespace App\Services;

use App\Models\tbl_order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DelhiveryService
{
    private $baseUrl;
    private $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('ONEDELIVERY_LIVE_URL', 'https://track.delhivery.com'), '/') . '/';
        $this->apiKey = env('ONEDELIVERY_SECRET', 'cedd76b0ea654133c5aad191111453e01afcef29');
    }

    /**
     * Track a shipment by AWB
     */
    public function trackShipment($awb)
    {
        if (!$awb) {
            return null;
        }

        return $this->fetchShipmentPayload(['waybill' => $awb]);
    }

    /**
     * Track a shipment by order reference (order_no).
     */
    public function trackShipmentByRef(string $orderNo): ?array
    {
        $orderNo = trim($orderNo);
        if ($orderNo === '') {
            return null;
        }

        return $this->fetchShipmentPayload(['ref_nos' => $orderNo]);
    }

    /**
     * Fetch tracking for an order using AWB + order_no and merge scan history.
     */
    public function trackShipmentForOrder(?string $awb, ?string $orderNo = null): ?array
    {
        $byAwb = $this->trackShipment($awb);
        $byRef = null;

        if (!empty($orderNo)) {
            $byRef = $this->trackShipmentByRef($orderNo);
        }

        return $this->mergeShipmentPayloads($byAwb, $byRef);
    }

    private function fetchShipmentPayload(array $query): ?array
    {
        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Authorization' => 'Token ' . $this->apiKey,
                    'Accept' => 'application/json',
                ])
                ->get($this->baseUrl . 'v1/packages/json/', $query);

            if ($response->successful()) {
                $data = $response->json();
                return $data['ShipmentData'][0]['Shipment'] ?? null;
            }

            Log::warning('Delhivery Tracking HTTP error', [
                'query'  => $query,
                'status' => $response->status(),
                'body'   => substr($response->body(), 0, 300),
            ]);
        } catch (\Exception $e) {
            Log::error('Delhivery Tracking Error', ['query' => $query, 'error' => $e->getMessage()]);
        }

        return null;
    }

    /**
     * Merge two Delhivery shipment payloads, keeping the latest status and all scans.
     */
    private function mergeShipmentPayloads(?array $primary, ?array $secondary): ?array
    {
        if (empty($primary) && empty($secondary)) {
            return null;
        }

        if (empty($primary)) {
            return $secondary;
        }

        if (empty($secondary)) {
            return $primary;
        }

        $merged = $primary;
        $merged['Scans'] = $this->mergeScanHistory(
            $primary['Scans'] ?? [],
            $secondary['Scans'] ?? []
        );

        $latestStatus = $this->resolveLatestStatusBlock($merged['Scans'], $primary['Status'] ?? [], $secondary['Status'] ?? []);
        if (!empty($latestStatus)) {
            $merged['Status'] = $latestStatus;
        }

        return $merged;
    }

    private function mergeScanHistory(array $scansA, array $scansB): array
    {
        $combined = array_merge($scansA, $scansB);
        $unique   = [];

        foreach ($combined as $scan) {
            $detail = $scan['ScanDetail'] ?? [];
            $key = implode('|', [
                $detail['StatusCode'] ?? '',
                $detail['ScanDateTime'] ?? '',
                $detail['Instructions'] ?? '',
            ]);
            $unique[$key] = $scan;
        }

        $merged = array_values($unique);
        usort($merged, function ($a, $b) {
            $timeA = strtotime($a['ScanDetail']['ScanDateTime'] ?? '') ?: 0;
            $timeB = strtotime($b['ScanDetail']['ScanDateTime'] ?? '') ?: 0;
            return $timeA <=> $timeB;
        });

        return $merged;
    }

    private function resolveLatestStatusBlock(array $scans, array $statusA, array $statusB): array
    {
        $candidates = array_filter([$statusA, $statusB], fn ($s) => !empty($s));

        foreach (array_reverse($scans) as $scan) {
            $detail = $scan['ScanDetail'] ?? [];
            if (!empty($detail['StatusCode']) || !empty($detail['Scan'])) {
                return [
                    'Instructions'   => $detail['Instructions'] ?? '',
                    'RecievedBy'     => '',
                    'Status'         => $detail['Scan'] ?? '',
                    'StatusCode'     => $detail['StatusCode'] ?? '',
                    'StatusDateTime' => $detail['ScanDateTime'] ?? '',
                    'StatusLocation' => $detail['ScannedLocation'] ?? '',
                    'StatusType'     => $detail['ScanType'] ?? '',
                ];
            }
        }

        if (count($candidates) === 1) {
            return reset($candidates);
        }

        $timeA = strtotime($statusA['StatusDateTime'] ?? '') ?: 0;
        $timeB = strtotime($statusB['StatusDateTime'] ?? '') ?: 0;

        return $timeB >= $timeA ? $statusB : $statusA;
    }

    /**
     * Create a Forward Shipment (Order Place)
     */
    public function createForwardShipment($payload)
    {
        try {
            // Using the endpoint from WebsiteActionController logic
            // Note: WebsiteActionController used https://track.delhivery.com/api/cmu/create.json
            // We'll use the base URL + path for consistency if possible, or full URL
            $url = 'https://track.delhivery.com/api/cmu/create.json';

            Log::info('Delhivery Create Shipment Request', [
                'url' => $url,
                'api_key' => substr($this->apiKey, 0, 10) . '...',
                'payload' => $payload
            ]);

            $response = Http::timeout(30)
                ->asForm()
                ->withHeaders([
                    'Authorization' => 'Token ' . $this->apiKey,
                    'Accept' => 'application/json',
                ])
                ->post($url, [
                    'format' => 'json',
                    'data' => json_encode($payload)
                ]);

            Log::info('Delhivery Create Shipment Response', [
                'status' => $response->status(),
                'body' => $response->body(),
                'successful' => $response->successful()
            ]);

            if ($response->successful()) {
                return $response->json();
            } else {
                return [
                    'status' => false,
                    'error' => 'API returned status ' . $response->status(),
                    'body' => $response->body()
                ];
            }
        } catch (\Exception $e) {
            Log::error('Delhivery Create Shipment Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return ['status' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Cancel a Shipment
     */
    public function cancelShipment($awb)
    {
        try {
            $url = 'https://track.delhivery.com/api/p/edit';

            $response = Http::timeout(20)
                ->withHeaders([
                    'Authorization' => 'Token ' . $this->apiKey,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post($url, [
                    'waybill' => $awb,
                    'cancellation' => true,
                ]);

            $body = $response->body();
            Log::info('Delhivery Cancel Response', ['awb' => $awb, 'status' => $response->status(), 'body' => $body]);

            return $this->normalizeCancelApiResponse($body, $response->json());
        } catch (\Exception $e) {
            Log::error('Delhivery Cancel Exception', ['error' => $e->getMessage()]);
            return ['status' => false, 'success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Check whether Delhivery allows p/edit cancellation for the current shipment state.
     */
    public function canCancelShipment(?array $shipment): array
    {
        if (empty($shipment)) {
            return [
                'allowed' => true,
                'message' => null,
                'status' => null,
                'already_cancelled' => false,
            ];
        }

        $statusBlock = $shipment['Status'] ?? [];
        $status = strtolower(trim((string) ($statusBlock['Status'] ?? '')));
        $statusType = strtoupper(trim((string) ($statusBlock['StatusType'] ?? '')));
        $statusCode = strtoupper(trim((string) ($statusBlock['StatusCode'] ?? '')));
        $displayStatus = trim(
            ($statusBlock['Status'] ?? 'Unknown')
            . ($statusType !== '' ? ' (' . $statusType . ')' : '')
        );

        if ($this->getCancellationReason($shipment) !== null || $statusType === 'CN' || str_contains($status, 'cancel')) {
            return [
                'allowed' => true,
                'message' => null,
                'status' => $displayStatus,
                'already_cancelled' => true,
            ];
        }

        if ($status === 'delivered' || $statusType === 'DL') {
            return [
                'allowed' => false,
                'message' => 'This order has already been delivered and cannot be cancelled. Please request a return instead.',
                'status' => $displayStatus,
                'already_cancelled' => false,
            ];
        }

        if ($this->isOutForDelivery($status, $statusCode, $statusType)) {
            return [
                'allowed' => false,
                'message' => 'This order is out for delivery and cannot be cancelled on Delhivery. Please refuse delivery when the courier arrives, or contact our support team.',
                'status' => $displayStatus,
                'already_cancelled' => false,
            ];
        }

        if ($statusType === 'RT' || $status === 'rto' || $status === 'returned') {
            return [
                'allowed' => false,
                'message' => 'This shipment is already in return (RTO) and cannot be cancelled.',
                'status' => $displayStatus,
                'already_cancelled' => false,
            ];
        }

        if ($this->isLostShipment($status, $statusCode, $statusType)) {
            return [
                'allowed' => false,
                'message' => 'This shipment is marked as lost and cannot be cancelled.',
                'status' => $displayStatus,
                'already_cancelled' => false,
            ];
        }

        return [
            'allowed' => true,
            'message' => null,
            'status' => $displayStatus,
            'already_cancelled' => false,
        ];
    }

    /**
     * Live tracking pre-check, then cancel on Delhivery when allowed.
     */
    public function requestOrderCancellation(string $awb, ?string $orderNo = null): array
    {
        $awb = trim($awb);
        if ($awb === '') {
            return [
                'success' => false,
                'message' => 'Shipment AWB not found.',
                'blocked' => true,
                'response' => null,
                'shipment' => null,
            ];
        }

        $shipment = $this->trackShipmentForOrder($awb, $orderNo);
        $check = $this->canCancelShipment($shipment);

        if (!($check['allowed'] ?? false)) {
            return [
                'success' => false,
                'message' => $check['message'] ?? 'Cancellation not allowed by Delhivery.',
                'blocked' => true,
                'response' => null,
                'shipment' => $shipment,
            ];
        }

        if (!empty($check['already_cancelled'])) {
            return [
                'success' => true,
                'message' => 'Shipment already cancelled on Delhivery.',
                'blocked' => false,
                'already_cancelled' => true,
                'response' => null,
                'shipment' => $shipment,
            ];
        }

        $response = $this->cancelShipment($awb);

        if ($this->isCancelApiFailure($response)) {
            $errorMsg = $this->extractCancelError($response);

            if ($this->errorIndicatesNonCancellableStatus($errorMsg)) {
                return [
                    'success' => false,
                    'message' => $this->friendlyNonCancellableMessage($errorMsg),
                    'blocked' => true,
                    'response' => $response,
                    'shipment' => $shipment,
                ];
            }

            return [
                'success' => false,
                'message' => 'Delhivery error: ' . $errorMsg,
                'blocked' => true,
                'response' => $response,
                'shipment' => $shipment,
            ];
        }

        return [
            'success' => true,
            'message' => 'Shipment cancelled on Delhivery.',
            'blocked' => false,
            'response' => $response,
            'shipment' => $shipment,
        ];
    }

    /**
     * Sync local order_activity from a Delhivery shipment payload when tracking is ahead of DB.
     */
    public function syncForwardActivityFromShipment(int $orderId, int $currentActivity, ?array $shipment): void
    {
        if (empty($shipment)) {
            return;
        }

        $tracking = $this->resolveForwardTracking($shipment);
        $stepId = (int) ($tracking['stepId'] ?? 0);

        if ($stepId <= 0 || $stepId <= $currentActivity) {
            return;
        }

        $updateData = [
            'order_activity' => $stepId,
            'one_delevery_res' => ['ShipmentData' => [['Shipment' => $shipment]]],
        ];

        if ($stepId >= 6) {
            $updateData['complete_status'] = 1;
        }

        tbl_order::where('order_id', $orderId)->update($updateData);
    }

    private function normalizeCancelApiResponse(string $body, $json): array
    {
        $parsed = is_array($json) ? $json : [];
        if (empty($parsed)) {
            $parsed = $this->parseDelhiveryEditResponse($body);
        }

        if (!empty($parsed['error'])) {
            return [
                'success' => false,
                'status' => false,
                'error' => (string) $parsed['error'],
                'remarks' => (string) ($parsed['remark'] ?? $parsed['remarks'] ?? $parsed['error']),
            ];
        }

        if ($this->editResponseIsFailure($parsed)) {
            return [
                'success' => false,
                'status' => false,
                'error' => (string) ($parsed['remark'] ?? $parsed['remarks'] ?? 'Cancellation failed'),
                'remarks' => (string) ($parsed['remark'] ?? $parsed['remarks'] ?? 'Cancellation failed'),
            ];
        }

        if (isset($parsed['success']) && $parsed['success'] === false) {
            return [
                'success' => false,
                'status' => false,
                'error' => (string) ($parsed['remarks'] ?? $parsed['remark'] ?? 'Cancellation not allowed by Delhivery'),
                'remarks' => (string) ($parsed['remarks'] ?? $parsed['remark'] ?? 'Cancellation not allowed by Delhivery'),
            ];
        }

        if (isset($parsed['status']) && $parsed['status'] === false) {
            return [
                'success' => false,
                'status' => false,
                'error' => (string) ($parsed['remarks'] ?? $parsed['remark'] ?? $parsed['error'] ?? 'Cancellation failed'),
                'remarks' => (string) ($parsed['remarks'] ?? $parsed['remark'] ?? $parsed['error'] ?? 'Cancellation failed'),
            ];
        }

        return $parsed;
    }

    private function isCancelApiFailure(?array $response): bool
    {
        if (empty($response)) {
            return true;
        }

        if (isset($response['status']) && $response['status'] === false) {
            return true;
        }

        if (isset($response['success']) && $response['success'] === false) {
            return true;
        }

        if (!empty($response['error'])) {
            return true;
        }

        return false;
    }

    private function extractCancelError(?array $response): string
    {
        if (empty($response)) {
            return 'Unknown error';
        }

        return trim((string) ($response['error'] ?? $response['remarks'] ?? $response['remark'] ?? 'Unknown error'));
    }

    private function errorIndicatesNonCancellableStatus(string $errorMsg): bool
    {
        $errorMsg = strtolower($errorMsg);

        return str_contains($errorMsg, 'cannot be changed')
            || str_contains($errorMsg, 'dispatched')
            || str_contains($errorMsg, 'delivered')
            || str_contains($errorMsg, 'not allowed')
            || str_contains($errorMsg, 'ud dispatched');
    }

    private function friendlyNonCancellableMessage(string $errorMsg): string
    {
        $errorMsg = strtolower($errorMsg);

        if (str_contains($errorMsg, 'dispatched') || str_contains($errorMsg, 'ud dispatched')) {
            return 'This order is out for delivery and cannot be cancelled on Delhivery. Please refuse delivery when the courier arrives, or contact our support team.';
        }

        if (str_contains($errorMsg, 'delivered')) {
            return 'This order has already been delivered and cannot be cancelled. Please request a return instead.';
        }

        return 'Cancellation is not allowed for this shipment at its current stage. Please contact our support team for help.';
    }

    /**
     * Detect seller cancellation on Delhivery One even when tracking API still shows Not Picked / X-PNP.
     * Uses p/edit probe: already-cancelled shipments return status "False" with valid waybill + order_id.
     */
    public function probePortalCancellation(string $awb, ?string $orderNo = null): ?string
    {
        $awb = trim($awb);
        if ($awb === '') {
            return null;
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Authorization' => 'Token ' . $this->apiKey,
                    'Accept'        => 'application/json',
                    'Content-Type'  => 'application/json',
                ])
                ->post('https://track.delhivery.com/api/p/edit', [
                    'waybill'      => $awb,
                    'cancellation' => 'false',
                ]);

            $parsed = $this->parseDelhiveryEditResponse($response->body());

            Log::info('Delhivery portal cancellation probe', [
                'awb'      => $awb,
                'order_no' => $orderNo,
                'parsed'   => $parsed,
            ]);

            if ($this->editResponseIsFailure($parsed)) {
                return null;
            }

            $responseWaybill = trim((string) ($parsed['waybill'] ?? ''));
            if (
                $this->editResponseIndicatesAlreadyCancelled($parsed)
                && $responseWaybill !== ''
                && $responseWaybill === $awb
            ) {
                $shipment = $this->trackShipmentForOrder($awb, $orderNo ?? '');
                $reason   = $shipment ? $this->getCancellationReason($shipment) : null;

                return $reason ?? 'Cancelled on Delhivery One Delivery';
            }

            return null;
        } catch (\Exception $e) {
            Log::warning('Delhivery portal cancellation probe failed', [
                'awb'   => $awb,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function parseDelhiveryEditResponse(string $body): array
    {
        $json = json_decode($body, true);
        if (is_array($json)) {
            return $json;
        }

        $result = [];
        if (preg_match('/<status>([^<]+)<\/status>/i', $body, $m)) {
            $result['status'] = trim($m[1]);
        }
        if (preg_match('/<waybill>([^<]*)<\/waybill>/i', $body, $m)) {
            $result['waybill'] = trim($m[1]);
        }
        if (preg_match('/<order_id>([^<]*)<\/order_id>/i', $body, $m)) {
            $result['order_id'] = trim($m[1]);
        }
        if (preg_match('/<error>([^<]+)<\/error>/i', $body, $m)) {
            $result['error'] = trim($m[1]);
        }
        if (preg_match('/<remark>([^<]+)<\/remark>/i', $body, $m)) {
            $result['remark'] = trim($m[1]);
        }

        return $result;
    }

    /**
     * Delhivery p/edit returns status false (boolean or string) when shipment is already cancelled.
     */
    private function editResponseIndicatesAlreadyCancelled(array $parsed): bool
    {
        $status = $parsed['status'] ?? null;

        if ($status === false || $status === 0) {
            return true;
        }

        return in_array(strtolower(trim((string) $status)), ['false', '0'], true);
    }

    private function editResponseIsFailure(array $parsed): bool
    {
        $status = strtolower(trim((string) ($parsed['status'] ?? '')));

        return $status === 'failure' || $status === 'fail';
    }

    /**
     * Create Reverse Pickup (Return/Replacement)
     */
    public function createReversePickup($payload)
    {
        try {
            // For reverse logistics, Delhivery uses a similar endpoint but with different payload flags or a dedicated endpoint.
            // A common endpoint for reverse is also api/cmu/create.json but standard practice often uses Ref Reverse API.
            // However, based on typical custom integrations for small ops, cmu/create with shipment_type='Reverse' is often used if supported,
            // OR strictly the dedicated reverse API: "https://track.delhivery.com/api/p/edit" is for editing/cancellation.
            // "https://track.delhivery.com/api/gm/client/create_packagerequest.json" is often used for reverse.

            // Let's try the generic CMU create with correct headers if documented, but safest default for now without docs is same as forward but we need to check if user has specific reverse logic. 
            // The USER REQUEST asked for "return order and also in replacement".

            // I'll assume usage of the standard create endpoint but constructing the payload for reverse if possible, 
            // OR implementing the "Incoming/Reverse" API if I can infer it.
            // Given the lack of documentation in the context, I will create a method that essentially does the same `createForwardShipment` 
            // but the caller will handle the payload differences (swapping addresses).

            // Actually, for "Reverse", we usually swap sender/receiver.

            $url = 'https://track.delhivery.com/api/cmu/create.json';

            $response = Http::asForm()
                ->withHeaders([
                    'Authorization' => 'Token ' . $this->apiKey,
                ])
                ->post($url, [
                    'format' => 'json',
                    'data' => json_encode($payload)
                ]);

            Log::info('Delhivery Reverse Pickup Response', ['status' => $response->status(), 'body' => $response->body()]);

            return $response->json();

        } catch (\Exception $e) {
            Log::error('Delhivery Reverse Pickup Exception', ['error' => $e->getMessage()]);
            return ['status' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Calculate Shipping Charges
     */
    public function calculateShippingCharges($params)
    {
        try {
            // Required parameters:
            // - md (mode): S for Surface, E for Express
            // - ss (service type): Delivery, Pickup
            // - d_pin (destination pincode)
            // - o_pin (origin pincode)
            // - cgm (chargeable weight in grams)
            // - pt (payment type): Pre-paid or COD
            
            $url = 'https://track.delhivery.com/api/kinko/v1/invoice/charges/.json';
            
            $queryParams = [
                'md' => $params['mode'] ?? 'S', // S=Surface, E=Express
                'ss' => $params['service_type'] ?? 'Delivery',
                'd_pin' => $params['destination_pincode'],
                'o_pin' => $params['origin_pincode'] ?? '400001', // Your warehouse pincode
                'cgm' => $params['weight'] ?? 500, // Weight in grams
                'pt' => $params['payment_type'] ?? 'Pre-paid',
            ];
            
            $response = Http::timeout(15)
                ->withHeaders([
                    'Authorization' => 'Token ' . $this->apiKey,
                    'Accept' => 'application/json',
                ])
                ->get($url, $queryParams);
            
            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('Delhivery Shipping Charges Response', ['params' => $queryParams, 'data' => $data]);
                
                // Delhivery returns charges in the response
                if (isset($data[0])) {
                    $chargeData = $data[0];
                    
                    return [
                        'success' => true,
                        'total_amount' => $chargeData['total_amount'] ?? 0,
                        'freight_charge' => $chargeData['freight_charge'] ?? 0,
                        'cod_charges' => $chargeData['cod_charges'] ?? 0,
                        'other_charges' => $chargeData['other_charges'] ?? 0,
                        'gst' => $chargeData['gst'] ?? 0,
                        'currency' => 'INR',
                        'details' => $chargeData
                    ];
                }
                
                return [
                    'success' => false,
                    'message' => 'Unable to calculate shipping charges',
                    'total_amount' => 0
                ];
            }
            
            return [
                'success' => false,
                'message' => 'Shipping API error',
                'total_amount' => 0
            ];
            
        } catch (\Exception $e) {
            Log::error('Delhivery Shipping Calculation Error', ['params' => $params, 'error' => $e->getMessage()]);
            
            // Return default shipping charge on error
            return [
                'success' => false,
                'message' => 'Error calculating shipping: ' . $e->getMessage(),
                'total_amount' => 50 // Default ₹50 shipping
            ];
        }
    }

    /**
     * Check Pincode Serviceability
     */
    public function checkPincodeServiceability($pincode)
    {
        try {
            $url = 'https://track.delhivery.com/c/api/pin-codes/json/';

            $response = Http::timeout(15)
                ->withHeaders([
                    'Authorization' => 'Token ' . $this->apiKey,
                    'Accept' => 'application/json',
                ])
                ->get($url, [
                    'filter_codes' => $pincode,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // Log the response for debugging
                Log::info('Delhivery Pincode Response', ['pincode' => $pincode, 'data' => $data]);
                
                // Check if delivery_codes exists and has data
                if (isset($data['delivery_codes']) && is_array($data['delivery_codes']) && count($data['delivery_codes']) > 0) {
                    $pincodeData = $data['delivery_codes'][0];
                    
                    // Safely get values with defaults
                    $postalCode = $pincodeData['postal_code'] ?? [];

                    // Embargo detection: Delhivery sets remarks = "Embargo" for restricted pincodes
                    $remarks    = trim($postalCode['remarks'] ?? '');
                    $hasEmbargo = stripos($remarks, 'embargo') !== false;

                    if ($hasEmbargo) {
                        return [
                            'success'     => true,
                            'serviceable' => false,
                            'embargo'     => true,
                            'pincode'     => $postalCode['pin'] ?? $pincode,
                            'city'        => $postalCode['city'] ?? 'Unknown',
                            'state'       => $postalCode['state_code'] ?? '',
                            'message'     => 'This pincode has a delivery restriction (Embargo). Please use a different pincode.',
                        ];
                    }

                    return [
                        'success'          => true,
                        'serviceable'      => true,
                        'embargo'          => false,
                        'pincode'          => $postalCode['pin'] ?? $pincode,
                        'city'             => $postalCode['city'] ?? 'Unknown',
                        'state'            => $postalCode['state_code'] ?? '',
                        'district'         => $postalCode['district'] ?? '',
                        'cod_available'    => isset($postalCode['cod']) && strtoupper($postalCode['cod']) === 'Y',
                        'prepaid_available'=> isset($postalCode['pre_paid']) && strtoupper($postalCode['pre_paid']) === 'Y',
                        'pickup_available' => isset($postalCode['pickup']) && strtoupper($postalCode['pickup']) === 'Y',
                        'repl_available'   => isset($postalCode['repl']) && strtoupper($postalCode['repl']) === 'Y',
                        'cash_available'   => isset($postalCode['cash']) && strtoupper($postalCode['cash']) === 'Y',
                    ];
                }
                
                // If no delivery_codes found, it means pincode is not in their database
                // Return serviceable: false explicitly
                return [
                    'success' => true,
                    'serviceable' => false,
                    'message' => 'Pincode not found in delivery network'
                ];
            }
            
            // API call failed - return success: false so controller can decide to continue or not
            return [
                'success' => false,
                'serviceable' => null, // Unknown - let shipping calculation decide
                'message' => 'Unable to verify pincode serviceability (API error)'
            ];
            
        } catch (\Exception $e) {
            Log::error('Delhivery Pincode Check Error', ['pincode' => $pincode, 'error' => $e->getMessage()]);
            
            // Exception occurred - return success: false
            return [
                'success' => false,
                'serviceable' => null, // Unknown - let shipping calculation decide
                'message' => 'Error checking pincode: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Helper to get Bulk Waybills
     */
    public function getWaybills($count = 1)
    {
        $count = $count > 0 ? $count : 1;

        $response = Http::withHeaders([
            'Accept' => 'application/json',
        ])->get('https://track.delhivery.com/waybill/api/bulk/json/', [
                    'token' => $this->apiKey,
                    'count' => $count
                ]);

        if ($response->successful()) {
            // Delhivery gives "package_1,package_2" string
            $data = $response->json();
            // If direct string (older API) or JSON structure
            if (is_string($data)) {
                return explode(',', $data);
            }
            // Some versions return raw string body
            return explode(',', $response->body());
        }
        return [];
    }

    /**
     * Detect if Delhivery / OneDelivery marks the shipment as cancelled.
     */
    public function isShipmentCancelled(array $shipment): bool
    {
        return $this->getCancellationReason($shipment) !== null
            || $this->isCancelApiResponse($shipment);
    }

    /**
     * Delhivery cancel API response (p/edit) stored in one_delevery_res.
     */
    public function isCancelApiResponse($payload): bool
    {
        if (!is_array($payload)) {
            return false;
        }

        if (isset($payload['remark']) && $this->textIndicatesCancellation((string) $payload['remark'])) {
            return ($payload['status'] ?? $payload['success'] ?? false) !== false;
        }

        if (isset($payload['remarks']) && $this->textIndicatesCancellation((string) $payload['remarks'])) {
            return true;
        }

        return false;
    }

    /**
     * Human-readable cancellation reason from Delhivery tracking payload.
     */
    public function getCancellationReason(array $shipment): ?string
    {
        if ($this->isCancelApiResponse($shipment)) {
            return trim((string) ($shipment['remark'] ?? $shipment['remarks'] ?? 'Cancelled on Delhivery'));
        }

        $statusBlock = $shipment['Status'] ?? [];
        $reason = $this->extractCancellationReason(
            (string) ($statusBlock['Instructions'] ?? ''),
            (string) ($statusBlock['Status'] ?? ''),
            (string) ($statusBlock['StatusCode'] ?? ''),
            (string) ($statusBlock['StatusType'] ?? '')
        );
        if ($reason !== null) {
            return $reason;
        }

        if (!empty($shipment['Scans']) && is_array($shipment['Scans'])) {
            foreach (array_reverse($shipment['Scans']) as $scan) {
                $detail = $scan['ScanDetail'] ?? [];
                $reason = $this->extractCancellationReason(
                    (string) ($detail['Instructions'] ?? ''),
                    (string) ($detail['Scan'] ?? ''),
                    (string) ($detail['StatusCode'] ?? ''),
                    (string) ($detail['StatusType'] ?? '')
                );
                if ($reason !== null) {
                    return $reason;
                }
            }
        }

        return null;
    }

    /**
     * Resolve cancellation from tracking scans and Delhivery One portal (all pre-delivery stages).
     */
    public function resolveCancellationForActiveOrder(
        array $shipment,
        string $awb,
        ?string $orderNo = null,
        int $orderActivity = 0
    ): ?string {
        $reason = $this->getCancellationReason($shipment);
        if ($reason !== null) {
            return $reason;
        }

        if ($orderActivity >= 6) {
            return null;
        }

        return $this->probePortalCancellation($awb, $orderNo);
    }

    private function extractCancellationReason(
        string $instructions,
        string $status,
        string $statusCode,
        string $statusType
    ): ?string {
        $instructions = trim($instructions);
        $status       = strtolower(trim($status));
        $statusCode   = strtoupper(trim($statusCode));
        $statusType   = strtoupper(trim($statusType));

        if ($instructions !== '' && $this->textIndicatesCancellation($instructions)) {
            return $instructions;
        }

        if ($status !== '' && str_contains($status, 'cancel')) {
            return ucfirst($status);
        }

        if (in_array($status, ['closed', 'canceled', 'cancelled'], true)) {
            return $instructions !== '' ? $instructions : 'Cancelled on Delhivery';
        }

        if (in_array($statusType, ['CN', 'CL', 'CAN', 'CANCELLED'], true)) {
            return $instructions !== '' ? $instructions : 'Cancelled on Delhivery';
        }

        // In-transit / out-for-delivery seller cancel → RTO or Returned on Delhivery
        if ($statusType === 'RT' || $status === 'rto' || $status === 'returned') {
            if ($this->textIndicatesCancellation($instructions) || $this->textIndicatesSellerRecall($instructions)) {
                return $instructions !== '' ? $instructions : 'Cancelled on Delhivery (RTO)';
            }
        }

        if (
            in_array($status, ['in transit', 'dispatched', 'pending', 'scheduled'], true)
            && ($statusType === 'RT' || $this->textIndicatesSellerRecall($instructions))
        ) {
            return $instructions !== '' ? $instructions : 'Cancelled on Delhivery';
        }

        if ($this->isCancellationStatusCode($statusCode)) {
            return $instructions !== '' ? $instructions : 'Cancelled on Delhivery (' . $statusCode . ')';
        }

        return null;
    }

    private function isCancellationStatusCode(string $statusCode): bool
    {
        if ($statusCode === '') {
            return false;
        }

        $cancelCodes = [
            'DTUP-210', // Seller cancelled (Not Picked)
            'DTUP-211',
            'DTUP-212',
            'DTUP-209',
            'DTUP-213',
            'DTUP-214',
            'CL-101',
            'CL-102',
            'CL-103',
            'CL-104',
            'CL-105',
            'CN-001',
            'CN-002',
            'RT-101',
            'RT-102',
        ];

        if (in_array($statusCode, $cancelCodes, true)) {
            return true;
        }

        return str_starts_with($statusCode, 'DTUP-21')
            || str_starts_with($statusCode, 'CL-')
            || str_starts_with($statusCode, 'CN-')
            || str_starts_with($statusCode, 'RT-')
            || str_contains($statusCode, 'CANCEL');
    }

    private function textIndicatesSellerRecall(string $text): bool
    {
        $text = strtolower(trim($text));

        if ($text === '') {
            return false;
        }

        return str_contains($text, 'recall')
            || str_contains($text, 'return to origin')
            || str_contains($text, 'rto initiated')
            || str_contains($text, 'client instruction')
            || str_contains($text, 'client request')
            || str_contains($text, 'seller request')
            || str_contains($text, 'cancelled by client')
            || str_contains($text, 'canceled by client')
            || str_contains($text, 'cancelled by seller')
            || str_contains($text, 'canceled by seller')
            || str_contains($text, 'shipment recalled');
    }

    private function textIndicatesCancellation(string $text): bool
    {
        $text = strtolower(trim($text));

        if ($text === '') {
            return false;
        }

        return str_contains($text, 'cancel')
            || str_contains($text, 'cancelled')
            || str_contains($text, 'canceled')
            || str_contains($text, 'seller cancelled')
            || str_contains($text, 'seller canceled')
            || str_contains($text, 'shipment has been cancelled')
            || str_contains($text, 'shipment has been canceled')
            || $this->textIndicatesSellerRecall($text);
    }

    /**
     * Resolve forward-delivery step (order_activity 1–6) and timeline from Delhivery shipment payload.
     */
    public function resolveForwardTracking(array $shipment): array
    {
        $statusTime = [];
        $locations  = [];
        $maxStepId  = 1;

        $status     = strtolower(trim($shipment['Status']['Status'] ?? ''));
        $statusCode = strtoupper(trim($shipment['Status']['StatusCode'] ?? ''));
        $statusType = strtoupper(trim($shipment['Status']['StatusType'] ?? ''));
        $instructions = strtolower(trim($shipment['Status']['Instructions'] ?? ''));

        $statusStep = $this->mapShipmentStatusToStep($status, $statusCode, $statusType);
        if ($statusStep !== null) {
            $maxStepId = max($maxStepId, $statusStep);
        }

        if ($this->isLostShipment($status, $statusCode, $statusType, $instructions)) {
            $maxStepId = max($maxStepId, 7);
        }

        if (!empty($shipment['Scans']) && is_array($shipment['Scans'])) {
            foreach ($shipment['Scans'] as $scan) {
                $detail     = $scan['ScanDetail'] ?? [];
                $scanStatus = strtolower(trim($detail['Scan'] ?? ''));
                $scanCode   = strtoupper(trim($detail['StatusCode'] ?? ''));
                $scanType   = strtoupper(trim($detail['StatusType'] ?? ''));
                $scanTime   = $detail['ScanDateTime'] ?? null;
                $scanLoc    = $detail['ScannedLocation'] ?? null;

                $scanStep = $this->mapScanToStep($scanStatus, $scanCode, $scanType);
                if ($scanStep === null) {
                    continue;
                }

                $idx = $scanStep - 1;
                if (!empty($scanTime)) {
                    $statusTime[$idx] ??= $scanTime;
                }
                if (!empty($scanLoc)) {
                    $locations[$idx] ??= $scanLoc;
                }
                $maxStepId = max($maxStepId, $scanStep);
            }
        }

        $stepIndex = ($maxStepId === 7) ? 4 : (($maxStepId >= 6) ? 6 : ($maxStepId - 1));

        return [
            'stepId'      => $maxStepId,
            'stepIndex'   => $stepIndex,
            'isLost'      => $maxStepId === 7,
            'statusTime'  => $statusTime,
            'locations'   => $locations,
            'status'      => $status,
            'statusCode'  => $statusCode,
        ];
    }

    private function mapShipmentStatusToStep(string $status, string $statusCode, string $statusType = ''): ?int
    {
        if ($this->isLostShipment($status, $statusCode, $statusType)) {
            return 7;
        }
        if ($status === 'delivered' || $statusType === 'DL') {
            return 6;
        }
        if ($this->isOutForDelivery($status, $statusCode, $statusType)) {
            return 5;
        }
        if (str_contains($status, 'in transit') || str_starts_with($statusCode, 'X-OLL')) {
            return 4;
        }
        if ($statusCode === 'X-PPOM') {
            return 3;
        }
        if (in_array($statusCode, ['FMPUR-101', 'DTUP-203'], true)) {
            return 2;
        }
        if ($statusCode === 'X-UCI') {
            return 1;
        }

        return null;
    }

    private function mapScanToStep(string $scanStatus, string $scanCode, string $scanType = ''): ?int
    {
        if ($this->isLostShipment($scanStatus, $scanCode, $scanType)) {
            return 7;
        }
        if ($scanStatus === 'delivered') {
            return 6;
        }
        if ($this->isOutForDelivery($scanStatus, $scanCode, $scanType)) {
            return 5;
        }
        if (str_contains($scanStatus, 'in transit') || str_starts_with($scanCode, 'X-OLL')) {
            return 4;
        }
        if ($scanCode === 'X-PPOM') {
            return 3;
        }
        if ($scanStatus === 'manifested' && in_array($scanCode, ['FMPUR-101', 'DTUP-203'], true)) {
            return 2;
        }
        if ($scanStatus === 'manifested' && $scanCode === 'X-UCI') {
            return 1;
        }

        return null;
    }

    private function isOutForDelivery(string $status, string $statusCode, string $statusType = ''): bool
    {
        if (str_contains($status, 'out for delivery')) {
            return true;
        }
        if ($status === 'dispatched' || str_contains($status, 'dispatched')) {
            return true;
        }
        if ($statusType === 'OFD') {
            return true;
        }
        if (str_starts_with($statusCode, 'X-DDD')) {
            return true;
        }

        return false;
    }

    /**
     * Delhivery marks shipments as Lost (e.g. "Shipment LOST at hub").
     * Mapped to order_activity = 7 in forward tracking.
     */
    private function isLostShipment(string $status, string $statusCode = '', string $statusType = '', string $extra = ''): bool
    {
        $blob = strtolower(trim($status . ' ' . $statusCode . ' ' . $statusType . ' ' . $extra));

        if ($status === 'lost' || str_contains($blob, 'shipment lost') || str_contains($blob, ' lost at ')) {
            return true;
        }

        if (str_contains(strtoupper($statusCode), 'LOST') || $statusType === 'LT') {
            return true;
        }

        return false;
    }

    /**
     * Detect customer return / RTO from Delhivery shipment payload.
     */
    public function resolveReturnTracking(array $shipment): array
    {
        $statusBlock   = $shipment['Status'] ?? [];
        $mainStatus    = strtolower(trim($statusBlock['Status'] ?? ''));
        $statusCode    = strtoupper(trim($statusBlock['StatusCode'] ?? ''));
        $statusType    = strtoupper(trim($statusBlock['StatusType'] ?? ''));
        $instructions  = trim($statusBlock['Instructions'] ?? '');
        $remark        = trim($shipment['remark'] ?? $shipment['remarks'] ?? $instructions);

        $scanTexts = [];
        $latestScanTime = null;

        if (!empty($shipment['Scans']) && is_array($shipment['Scans'])) {
            foreach ($shipment['Scans'] as $scan) {
                $detail = $scan['ScanDetail'] ?? [];
                $scanText = strtolower(trim($detail['Scan'] ?? ''));
                if ($scanText !== '') {
                    $scanTexts[] = $scanText;
                }
                $scanTime = $detail['ScanDateTime'] ?? null;
                if ($scanTime && ($latestScanTime === null || strtotime($scanTime) > strtotime($latestScanTime))) {
                    $latestScanTime = $scanTime;
                }
            }
        }

        $statusTime = $statusBlock['StatusDateTime'] ?? $statusBlock['StatusDate'] ?? $latestScanTime;

        $returnedDate   = $shipment['ReturnedDate'] ?? null;
        $rtoStartedDate = $shipment['RTOStartedDate'] ?? null;

        $allTexts = array_filter(array_unique(array_merge(
            [$mainStatus, strtolower($instructions), strtolower($remark)],
            $scanTexts
        )));

        $isRto = $this->matchesReturnPattern($allTexts, $this->rtoStatusPatterns())
            || $statusType === 'RT'
            || $mainStatus === 'rto'
            || ($mainStatus === 'returned' && $statusType !== 'PU')
            || str_starts_with($statusCode, 'RT-')
            || str_starts_with($statusCode, 'RD-')
            || (!empty($returnedDate) && ($mainStatus === 'rto' || str_starts_with($statusCode, 'RD-')))
            || str_contains(strtolower($instructions), 'return accepted');

        $isReturn = !$isRto && $this->matchesReturnPattern($allTexts, $this->customerReturnStatusPatterns());

        // Reverse pickup AWB scans may indicate customer return
        if (!$isRto && !$isReturn && str_contains($mainStatus, 'return') && !str_contains($mainStatus, 'origin')) {
            $isReturn = true;
        }

        $returnType = null;
        if ($isRto) {
            $returnType = 'RTO';
        } elseif ($isReturn) {
            $returnType = 'Customer Return';
        }

        $normalizedStatus = $this->normalizeReturnStatus(
            $allTexts,
            $isRto,
            $mainStatus,
            $statusType,
            $statusCode,
            $shipment
        );

        $reason = $instructions !== '' ? $instructions : $remark;
        if ($reason === '' && $mainStatus !== '') {
            $reason = ucfirst($mainStatus);
        }

        return [
            'is_return'            => $isReturn,
            'is_rto'               => $isRto,
            'return_type'          => $returnType,
            'return_status'        => $normalizedStatus,
            'return_reason'        => $isReturn ? $reason : null,
            'rto_reason'           => $isRto ? $reason : null,
            'return_requested_at'  => $isReturn ? $this->findEarliestScanTime($shipment, $this->customerReturnStatusPatterns()) : null,
            'return_completed_at'  => ($isReturn && $normalizedStatus === 'Completed') ? $statusTime : null,
            'rto_date'             => $isRto ? ($returnedDate ?? $statusTime ?? now()->toDateTimeString()) : null,
            'shipment_status'      => ucfirst($mainStatus !== '' ? $mainStatus : ($statusBlock['Status'] ?? '')),
            'shipment_status_code' => $statusCode,
            'shipment_remark'      => $remark !== '' ? $remark : $instructions,
            'last_tracking_status' => ucfirst($mainStatus !== '' ? $mainStatus : ($instructions !== '' ? $instructions : 'Unknown')),
            'last_tracking_time'   => $statusTime,
        ];
    }

    /**
     * Resolve customer return from Delhivery reverse-pickup (pickup_awb_no) shipment.
     */
    public function resolveReversePickupTracking(array $shipment): array
    {
        $statusBlock   = $shipment['Status'] ?? [];
        $mainStatus    = strtolower(trim($statusBlock['Status'] ?? ''));
        $statusCode    = strtoupper(trim($statusBlock['StatusCode'] ?? ''));
        $statusType    = strtoupper(trim($statusBlock['StatusType'] ?? ''));
        $instructions  = trim($statusBlock['Instructions'] ?? '');
        $remark        = trim($shipment['remark'] ?? $shipment['remarks'] ?? $instructions);
        $statusTime    = $statusBlock['StatusDateTime'] ?? $statusBlock['StatusDate'] ?? null;

        $scanTexts = [];
        if (!empty($shipment['Scans']) && is_array($shipment['Scans'])) {
            foreach ($shipment['Scans'] as $scan) {
                $detail = $scan['ScanDetail'] ?? [];
                $scanText = strtolower(trim($detail['Scan'] ?? ''));
                if ($scanText !== '') {
                    $scanTexts[] = $scanText;
                }
                $scanTime = $detail['ScanDateTime'] ?? null;
                if ($scanTime && ($statusTime === null || strtotime($scanTime) > strtotime($statusTime))) {
                    $statusTime = $scanTime;
                }
            }
        }

        $haystack = implode(' ', array_merge([$mainStatus, strtolower($instructions)], $scanTexts));
        $normalizedStatus = 'Return Requested';

        if ($statusType === 'DL' || str_contains($haystack, 'delivered')) {
            $normalizedStatus = 'Received';
        } elseif ($statusType === 'PU' || str_contains($haystack, 'picked up')) {
            $normalizedStatus = 'Picked Up';
        } elseif ($statusType === 'IT' || str_contains($haystack, 'in transit') || $mainStatus === 'in transit') {
            $normalizedStatus = 'In Transit';
        } elseif ($statusType === 'OFP' || str_contains($haystack, 'out for pickup') || str_contains($haystack, 'pickup scheduled')) {
            $normalizedStatus = 'Pickup Scheduled';
        } elseif (str_contains($haystack, 'received at facility') || str_contains($haystack, 'received')) {
            $normalizedStatus = 'Received';
        }

        $reason = $instructions !== '' ? $instructions : $remark;
        if ($reason === '' && $mainStatus !== '') {
            $reason = ucfirst($mainStatus);
        }

        return [
            'is_return'            => true,
            'is_rto'               => false,
            'return_type'          => 'Customer Return',
            'return_status'        => $normalizedStatus,
            'return_reason'        => $reason,
            'rto_reason'           => null,
            'return_requested_at'  => $shipment['PickUpDate'] ?? $statusTime,
            'return_completed_at'  => ($normalizedStatus === 'Received') ? $statusTime : null,
            'rto_date'             => null,
            'shipment_status'      => ucfirst($mainStatus !== '' ? $mainStatus : ($statusBlock['Status'] ?? '')),
            'shipment_status_code' => $statusCode,
            'shipment_remark'      => $remark !== '' ? $remark : $instructions,
            'last_tracking_status' => ucfirst($mainStatus !== '' ? $mainStatus : ($instructions !== '' ? $instructions : 'Unknown')),
            'last_tracking_time'   => $statusTime,
        ];
    }

    private function customerReturnStatusPatterns(): array
    {
        return [
            'return initiated',
            'return requested',
            'return pickup scheduled',
            'return picked up',
            'return in transit',
            'return received',
            'return completed',
        ];
    }

    private function rtoStatusPatterns(): array
    {
        return [
            'rto initiated',
            'rto in transit',
            'rto received',
            'rto delivered',
            'rto returned',
            'rto - returned',
            'return accepted',
            'return to origin',
            'shipment returned to seller',
            'undelivered - returning',
            'undelivered-returning',
        ];
    }

    private function matchesReturnPattern(array $texts, array $patterns): bool
    {
        foreach ($texts as $text) {
            foreach ($patterns as $pattern) {
                if (str_contains($text, $pattern)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function normalizeReturnStatus(
        array $texts,
        bool $isRto,
        string $mainStatus,
        string $statusType,
        string $statusCode = '',
        array $shipment = []
    ): ?string {
        $haystack = implode(' ', $texts);
        $returnedDate = $shipment['ReturnedDate'] ?? null;

        if ($isRto) {
            if (
                !empty($returnedDate)
                || $statusCode === 'RD-AC'
                || str_contains($haystack, 'return accepted')
                || str_contains($haystack, 'rto delivered')
                || str_contains($haystack, 'rto returned')
                || ($mainStatus === 'rto' && $statusType === 'DL')
            ) {
                return 'RTO Delivered';
            }
            if (str_contains($haystack, 'rto in transit')) {
                return 'RTO In Transit';
            }
            if (str_contains($haystack, 'rto received') || str_contains($haystack, 'return accepted')) {
                return 'Received';
            }
            if (
                str_contains($haystack, 'rto initiated')
                || str_contains($haystack, 'return to origin')
                || $statusType === 'RT'
                || !empty($shipment['RTOStartedDate'] ?? null)
            ) {
                return 'RTO Initiated';
            }

            return 'RTO Initiated';
        }

        $map = [
            'return completed'          => 'Completed',
            'return received'           => 'Received',
            'return in transit'       => 'In Transit',
            'return picked up'          => 'Picked Up',
            'return pickup scheduled'   => 'Pickup Scheduled',
            'return requested'          => 'Return Requested',
            'return initiated'          => 'Return Requested',
        ];

        foreach ($map as $needle => $label) {
            if (str_contains($haystack, $needle)) {
                return $label;
            }
        }

        return null;
    }

    private function findEarliestScanTime(array $shipment, array $patterns): ?string
    {
        $earliest = null;

        if (empty($shipment['Scans']) || !is_array($shipment['Scans'])) {
            return $shipment['Status']['StatusDateTime'] ?? $shipment['Status']['StatusDate'] ?? null;
        }

        foreach ($shipment['Scans'] as $scan) {
            $detail = $scan['ScanDetail'] ?? [];
            $scanText = strtolower(trim($detail['Scan'] ?? ''));
            $matched = false;

            foreach ($patterns as $pattern) {
                if (str_contains($scanText, $pattern)) {
                    $matched = true;
                    break;
                }
            }

            if (!$matched) {
                continue;
            }

            $scanTime = $detail['ScanDateTime'] ?? null;
            if ($scanTime && ($earliest === null || strtotime($scanTime) < strtotime($earliest))) {
                $earliest = $scanTime;
            }
        }

        return $earliest ?? ($shipment['Status']['StatusDateTime'] ?? null);
    }
}
