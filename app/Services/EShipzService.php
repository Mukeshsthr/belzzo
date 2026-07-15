<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\tbl_order;
use App\Models\tbl_order_details;
use App\Models\tbl_product;
use App\Models\tbl_product_sell;
use App\Models\tbl_accessory;
use Illuminate\Support\Facades\DB;

class EShipzService
{
    private $baseUrl;
    private $apiToken;
    private $timeout;

    public function __construct()
    {
        $this->baseUrl = env('ESHIPZ_BASE_URL', '');
        $this->apiToken = env('ESHIPZ_API_TOKEN', '');
        $this->timeout = 30; // 30 seconds timeout
    }

    /**
     * Check if eShipz integration is enabled
     */
    public function isEnabled(): bool
    {
        return !empty($this->baseUrl) && !empty($this->apiToken);
    }

    /**
     * Push order to eShipz after order confirmation
     * 
     * @param int|array $orderIds Single order ID or array of order IDs
     * @return array Result with success status and details
     */
    public function pushOrder($orderIds): array
    {
        if (!$this->isEnabled()) {
            Log::info('eShipz integration is disabled (missing credentials)');
            return [
                'success' => false,
                'message' => 'eShipz integration is disabled',
                'skipped' => true,
            ];
        }

        // Convert single ID to array
        if (!is_array($orderIds)) {
            $orderIds = [$orderIds];
        }

        $orderData = [];
        $errors = [];

        // Build payload for each order
        foreach ($orderIds as $orderId) {
            try {
                $order = tbl_order::where('order_id', $orderId)->first();

                if (!$order) {
                    $errors[] = "Order ID {$orderId} not found";
                    continue;
                }

                $orderPayload = $this->buildOrderPayload($order);
                
                if ($orderPayload) {
                    $orderData[] = $orderPayload;
                } else {
                    $errors[] = "Failed to build payload for order {$order->order_no}";
                }
            } catch (\Exception $e) {
                Log::error('eShipz payload build error', [
                    'order_id' => $orderId,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                $errors[] = "Error building payload for order ID {$orderId}: " . $e->getMessage();
            }
        }

        // If no valid orders, return error
        if (empty($orderData)) {
            return [
                'success' => false,
                'message' => 'No valid orders to push',
                'errors' => $errors,
            ];
        }

        // Make API call
        return $this->sendToEShipz($orderData, $errors);
    }

    /**
     * Build eShipz order payload from order record
     */
    private function buildOrderPayload(tbl_order $order): ?array
    {
        // Get order details
        $orderDetailIds = !empty($order->order_dt_id) ? explode(',', $order->order_dt_id) : [];
        
        if (empty($orderDetailIds)) {
            Log::warning('eShipz: No order details found', ['order_id' => $order->order_id]);
            return null;
        }

        // Fetch order items
        $orderItems = tbl_order_details::whereIn('order_detail_id', $orderDetailIds)->get();

        if ($orderItems->isEmpty()) {
            Log::warning('eShipz: Order items not found', ['order_id' => $order->order_id]);
            return null;
        }

        // Build items array
        $items = [];
        $totalWeight = 0;
        
        foreach ($orderItems as $item) {
            $itemData = $this->buildItemData($item, $order);
            if ($itemData) {
                $items[] = $itemData['main_item'];
                $totalWeight += $itemData['weight'];
            }
        }

        // Add PO and DN number items (metadata items with 0 quantity)
        $poNumber = $this->generatePONumber($order);
        $dnNumber = $this->generateDNNumber($order);

        $items[] = [
            'description' => $poNumber,
            'quantity' => 0,
            'weight' => [
                'unit_of_measurement' => 'kg',
                'value' => 0.0,
            ],
            'dimensions' => [
                'unit_of_measurement' => 'cms',
                'length' => 0,
                'width' => 0,
                'height' => 0,
                'irregular_parcel_girth' => '',
            ],
            'value' => [
                'currency' => 'INR',
                'amount' => 0,
            ],
            'sku' => 'PO No.',
            'hs_code' => '',
        ];

        $items[] = [
            'description' => $dnNumber,
            'quantity' => 0,
            'weight' => [
                'unit_of_measurement' => 'kg',
                'value' => 0.0,
            ],
            'dimensions' => [
                'unit_of_measurement' => 'cms',
                'length' => 0,
                'width' => 0,
                'height' => 0,
                'irregular_parcel_girth' => '',
            ],
            'value' => [
                'currency' => 'INR',
                'amount' => 0,
            ],
            'sku' => 'DN No.',
            'hs_code' => '',
        ];

        // Determine if COD and calculate correct COD amount
        $isCod = strtoupper(trim($order->payment_mode)) === 'COD';
        
        // For Partial COD: Use remaining_cod_amount (amount to collect at delivery)
        // For Traditional COD: Use final_amount (full amount to collect)
        // For Pre-paid: Use 0
        $codAmount = 0;
        if ($isCod) {
            // Check if this is a Partial COD order (payment_status = 2)
            if ($order->payment_status == 2 && !empty($order->remaining_cod_amount)) {
                // Partial COD: Customer already paid partial amount online
                // Courier should collect only the remaining amount at delivery
                $codAmount = (float) $order->remaining_cod_amount;
                
                Log::info('eShipz: Partial COD detected', [
                    'order_no' => $order->order_no,
                    'total_amount' => $order->final_amount,
                    'partial_paid' => $order->partial_cod_amount ?? 0,
                    'remaining_cod' => $codAmount,
                ]);
            } else {
                // Traditional COD: Courier collects full amount
                $codAmount = (float) $order->final_amount;
                
                Log::info('eShipz: Traditional COD', [
                    'order_no' => $order->order_no,
                    'cod_amount' => $codAmount,
                ]);
            }
        } else {
            Log::info('eShipz: Pre-paid order', [
                'order_no' => $order->order_no,
                'payment_mode' => $order->payment_mode,
            ]);
        }

        // Build parcels array (single parcel with total weight)
        $parcels = [
            [
                'quantity' => 1,
                'weight' => [
                    'unit_of_measurement' => 'kg',
                    'value' => max(0.1, round($totalWeight, 2)), // Minimum 0.1 kg
                ],
                'dimensions' => [
                    'unit_of_measurement' => 'cm',
                    'length' => 24.0,
                    'width' => 16.0,
                    'height' => 7.0,
                ],
            ],
        ];

        // Determine shipment value
        // For Partial COD: Use remaining_cod_amount (courier needs to collect this amount)
        // For Traditional COD/Pre-paid: Use full final_amount
        $shipmentValue = (float) $order->final_amount;
        if ($isCod && $order->payment_status == 2 && !empty($order->remaining_cod_amount)) {
            // Partial COD: Shipment value = remaining amount to collect
            $shipmentValue = (float) $order->remaining_cod_amount;
        }

        // Build order payload
        return [
            'order_id' => $order->order_no,
            'store_name' => 'other',
            'store_id' => 'other',
            'shopify_order_id' => '',
            'order_created_on' => $order->created_at ? date('Y-m-d H:i', strtotime($order->created_at)) : date('Y-m-d H:i'),
            'is_cod' => $isCod,
            'shipment_value' => $shipmentValue,
            'order_currency' => 'INR',
            'cod_amount' => $codAmount,
            'order_status' => 'Un-Shipped',
            'shipment_type' => 'Parcel',
            'receiver_address' => [
                'first_name' => $order->shipping_first_nm ?? '',
                'last_name' => $order->shipping_last_nm ?? '',
                'company_name' => '',
                'address' => $this->formatAddress($order),
                'city' => $order->shipping_city ?? '',
                'state' => $order->shipping_state ?? '',
                'country' => 'IN',
                'zipcode' => $order->shipping_pincode ?? '',
                'landmark' => '',
                'gst_number' => $order->customer_gst_number ?? '',
                'phone' => $order->shipping_phone ?? '',
                'email' => $order->shipping_email ?? '',
            ],
            'items' => $items,
            'is_mps' => false,
            'parcels' => $parcels,
            'invoice_number' => $order->invoice_no ?? '',
            'trip_id' => $dnNumber,
            'po_number' => $poNumber,
        ];
    }

    /**
     * Build item data for eShipz payload
     */
    private function buildItemData(tbl_order_details $item, tbl_order $order): ?array
    {
        $productName = '';
        $weight = 0.5; // Default weight in kg

        // Check if it's a product or accessory
        if (!empty($item->product_id)) {
            // Regular product
            $product = tbl_product::find($item->product_id);
            $productSell = tbl_product_sell::find($item->product_sell_id);
            
            if ($product) {
                $productName = $product->product_nm ?? 'Product';
            }
            
            if ($productSell && !empty($productSell->weight)) {
                $weight = (float) $productSell->weight; // Weight is in kg
            }
        } elseif (!empty($item->accessory_id)) {
            // Accessory
            $accessory = tbl_accessory::find($item->accessory_id);
            
            if ($accessory) {
                $productName = $accessory->accessory_nm ?? 'Accessory';
                if (!empty($accessory->weight)) {
                    // Accessory weight might be in grams, convert to kg
                    $weight = (float) $accessory->weight / 1000;
                }
            }
        }

        if (empty($productName)) {
            $productName = 'Product';
        }

        // Calculate total weight for quantity
        $totalItemWeight = $weight * (int) $item->qty;

        // Calculate item value
        // For Partial COD: Use proportional remaining_cod_amount
        // For others: Use actual product price × quantity
        $itemValue = (float) ($item->product_price * $item->qty);
        
        $isCod = strtoupper(trim($order->payment_mode)) === 'COD';
        if ($isCod && $order->payment_status == 2 && !empty($order->remaining_cod_amount) && !empty($order->final_amount)) {
            // Partial COD: Calculate proportional item value based on remaining_cod_amount
            // Formula: (item_price / order_total) × remaining_cod_amount
            $itemValue = ($itemValue / (float) $order->final_amount) * (float) $order->remaining_cod_amount;
        }

        return [
            'main_item' => [
                'description' => $productName,
                'quantity' => (int) $item->qty,
                'weight' => [
                    'unit_of_measurement' => 'kg',
                    'value' => round($weight, 2),
                ],
                'dimensions' => [
                    'unit_of_measurement' => 'cms',
                    'length' => 24,
                    'width' => 16,
                    'height' => 7,
                    'irregular_parcel_girth' => '',
                ],
                'value' => [
                    'currency' => 'INR',
                    'amount' => round($itemValue, 2),
                ],
                'sku' => '',
                'hs_code' => '',
            ],
            'weight' => $totalItemWeight,
        ];
    }

    /**
     * Format shipping address for eShipz
     */
    private function formatAddress(tbl_order $order): string
    {
        $parts = array_filter([
            $order->shipping_address_1,
            $order->shipping_address_2,
            $order->shipping_city,
            $order->shipping_state,
            $order->shipping_pincode,
            $order->shipping_country,
        ]);

        return implode(' ', $parts);
    }

    /**
     * Generate PO Number (Purchase Order Number)
     */
    private function generatePONumber(tbl_order $order): string
    {
        // Format: timestamp + random digits
        return date('YmdHis', strtotime($order->order_date ?? 'now')) . rand(1000, 9999);
    }

    /**
     * Generate DN Number (Delivery Note Number)
     */
    private function generateDNNumber(tbl_order $order): string
    {
        // Use order_no with prefix or generate one
        return '025' . str_pad($order->order_id, 7, '0', STR_PAD_LEFT);
    }

    /**
     * Send order data to eShipz API
     */
    private function sendToEShipz(array $orderData, array $buildErrors = []): array
    {
        $payload = ['data' => $orderData];

        // Log::info('eShipz API Request', [
        //     'url' => $this->baseUrl . '/api/v1/orders',
        //     'order_count' => count($orderData),
        //     'order_ids' => array_column($orderData, 'order_id'),
        //     'payload' => $payload,
        // ]);

        try {
            $response = Http::withHeaders([
                'X-API-TOKEN' => $this->apiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])
            ->timeout($this->timeout)
            ->post($this->baseUrl . '/api/v1/orders', $payload);

            $statusCode = $response->status();
            $responseBody = $response->json();

            // Log::info('eShipz API Response', [
            //     'status_code' => $statusCode,
            //     'response' => $responseBody,
            // ]);

            // Store response in database for each order
            foreach ($orderData as $orderItem) {
                $this->updateOrderWithEShipzResponse(
                    $orderItem['order_id'],
                    $statusCode,
                    $responseBody
                );
            }

            // Check if successful (HTTP 200/201 AND no error in response body)
            $isSuccess = $response->successful() && 
                         (!isset($responseBody['error']) && !isset($responseBody['status']) || 
                          (isset($responseBody['status']) && $responseBody['status'] >= 200 && $responseBody['status'] < 300));
            
            if ($isSuccess) {
                return [
                    'success' => true,
                    'message' => 'Orders pushed to eShipz successfully',
                    'order_count' => count($orderData),
                    'status_code' => $statusCode,
                    'response' => $responseBody,
                    'build_errors' => $buildErrors,
                ];
            } else {
                // Extract error message from response body
                $errorMessage = 'eShipz API returned error';
                if (isset($responseBody['error']['message'])) {
                    $errorMessage .= ': ' . $responseBody['error']['message'];
                } elseif (isset($responseBody['message'])) {
                    $errorMessage .= ': ' . $responseBody['message'];
                }
                
                return [
                    'success' => false,
                    'message' => $errorMessage,
                    'status_code' => $statusCode,
                    'inner_status' => $responseBody['status'] ?? null,
                    'response' => $responseBody,
                    'build_errors' => $buildErrors,
                ];
            }

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('eShipz API Connection Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to connect to eShipz API',
                'error' => $e->getMessage(),
                'build_errors' => $buildErrors,
            ];

        } catch (\Exception $e) {
            Log::error('eShipz API Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'eShipz API call failed',
                'error' => $e->getMessage(),
                'build_errors' => $buildErrors,
            ];
        }
    }

    /**
     * Update order with eShipz response data
     */
    private function updateOrderWithEShipzResponse(string $orderNo, int $statusCode, $responseData): void
    {
        try {
            $order = tbl_order::where('order_no', $orderNo)->first();
            
            if (!$order) {
                Log::warning('eShipz: Order not found for response update', ['order_no' => $orderNo]);
                return;
            }

            // Get existing eShipz data or create new
            $eshipzData = !empty($order->eshipz_response) 
                ? json_decode($order->eshipz_response, true) 
                : [];

            // Add new response
            $eshipzData[] = [
                'timestamp' => now()->toDateTimeString(),
                'action' => 'order_push',
                'status_code' => $statusCode,
                'response' => $responseData,
            ];

            // Determine success status - check both HTTP status and inner response status
            $isSuccess = $statusCode >= 200 && $statusCode < 300;
            
            // If HTTP was successful but response has error status, mark as failed
            if ($isSuccess && isset($responseData['status']) && $responseData['status'] >= 400) {
                $isSuccess = false;
            }
            
            if ($isSuccess && isset($responseData['error'])) {
                $isSuccess = false;
            }

            // Update order
            tbl_order::where('order_no', $orderNo)->update([
                'eshipz_response' => json_encode($eshipzData, JSON_PRETTY_PRINT),
                'eshipz_pushed_at' => now(),
                'eshipz_status' => $isSuccess ? 'success' : 'failed',
            ]);

        } catch (\Exception $e) {
            Log::error('eShipz: Failed to update order with response', [
                'order_no' => $orderNo,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Test eShipz API connection
     */
    public function testConnection(): array
    {
        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'message' => 'eShipz credentials not configured',
            ];
        }

        try {
            // Try to make a simple request to check connectivity
            $response = Http::withHeaders([
                'X-API-TOKEN' => $this->apiToken,
                'Accept' => 'application/json',
            ])
            ->timeout(10)
            ->get($this->baseUrl . '/api/v1/orders');

            return [
                'success' => true,
                'message' => 'Connection successful',
                'status_code' => $response->status(),
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Connection failed: ' . $e->getMessage(),
            ];
        }
    }
}
