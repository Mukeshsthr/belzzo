<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DelhiveryService;
use App\Services\ShipmentStatusSyncService;
use App\Services\ReturnShipmentSyncService;
use App\Models\tbl_order;
use Illuminate\Support\Facades\Log;

class UpdateShipmentStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shipment:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch Delhivery tracking and update order one_delevery_res and status';

    public function handle()
    {
        // $limit = (int) $this->option('limit');

        // Log start for troubleshooting (verify scheduler or manual run)
        Log::info('UpdateShipmentStatus: started');
        $this->info('=== Shipment Status Update Started ===');
        // $this->info('Limit: ' . $limit);

        // Fetch all orders with AWB that are not yet delivered (complete_status = 0)
        $activeOrders = tbl_order::whereNotNull('awb_no')
            ->where('awb_no', '<>', '')
            ->where('order_status', 1) // Only active orders
            ->where('complete_status', 0) // Not yet delivered
            // ->take($limit)
            ->get();

        $this->info('Active orders found: ' . $activeOrders->count());

        // Fetch cancelled orders that need processing
        $cancelledOrders = tbl_order::whereNotNull('awb_no')
            ->where('awb_no', '<>', '')
            ->where('order_status', 2) // Cancelled orders
            ->whereIn('order_activity', [0, 1, 2, 3]) // Not yet fully processed (not at step 4)
            // ->take($limit)
            ->get();

        $this->info('Cancelled orders found: ' . $cancelledOrders->count());

        $orders = $activeOrders->merge($cancelledOrders);

        $delhivery = new DelhiveryService();
        $syncService = new ShipmentStatusSyncService();
        $returnSyncService = new ReturnShipmentSyncService();

        $successCount = 0;
        $errorCount = 0;

        if ($orders->isNotEmpty()) {
            $this->info('Processing ' . $orders->count() . ' active/cancelled orders...');
            $this->newLine();

            foreach ($orders as $order) {
            try {
                $awb = trim($order->awb_no);
                
                // Handle cancelled orders separately
                if ($order->order_status == 2) {
                    $this->line("Processing CANCELLED order AWB: {$awb} (Order ID: {$order->order_id})");
                    $this->processCancelledOrder($order, $delhivery);
                    $successCount++;
                    usleep(500000); // 0.5 seconds delay
                    continue;
                }

                // Handle active orders via centralized sync (includes Delhivery cancellation detection)
                $orderNo = $order->order_no ?? $order->order_id;
                $this->line("Syncing {$orderNo} AWB: {$awb} (Order ID: {$order->order_id})");
                $result = $syncService->syncForwardOrder($order->fresh());

                if (($result['status'] ?? '') === 'failed') {
                    $this->warn("No tracking data for {$orderNo} AWB {$awb}");
                    Log::warning('No tracking data', [
                        'order_no' => $orderNo,
                        'awb'      => $awb,
                        'order_id' => $order->order_id,
                    ]);
                    $errorCount++;
                    continue;
                }

                if (($result['status'] ?? '') === 'cancelled') {
                    $this->info("✓ {$orderNo} marked CANCELLED from Delhivery — {$result['reason']}");
                    Log::info('UpdateShipmentStatus: order cancelled from Delhivery', array_merge(
                        ['order_no' => $orderNo],
                        $result
                    ));
                } elseif (($result['status'] ?? '') === 'updated') {
                    $this->info("✓ Order {$order->order_id} updated to step " . ($result['step'] ?? '?'));
                } else {
                    $this->line("  → Order {$order->order_id} unchanged");
                }

                Log::info('UpdateShipmentStatus order sync', array_merge(
                    ['order_id' => $order->order_id, 'awb' => $awb],
                    $result
                ));

                $successCount++;
                usleep(500000); // 0.5 seconds delay

            } catch (\Exception $e) {
                $this->error("✗ Error processing order {$order->order_id}: " . $e->getMessage());
                Log::error('UpdateShipmentStatus error for order ' . $order->order_id, [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                $errorCount++;
            }
        }
        }

        // Sync RTO / return status for delivered orders (skipped by forward sync)
        $deliveredOrders = tbl_order::whereNotNull('awb_no')
            ->where('awb_no', '<>', '')
            ->where('order_status', 1)
            ->where('complete_status', 1)
            ->get();

        $this->info('Delivered orders for RTO sync: ' . $deliveredOrders->count());

        foreach ($deliveredOrders as $order) {
            try {
                $result = $returnSyncService->syncForwardOrder($order);
                if (($result['is_rto'] ?? false) || ($result['is_return'] ?? false)) {
                    $this->info("✓ {$order->order_no} marked as " . ($result['return_type'] ?? 'Return/RTO'));
                }
                $successCount++;
                usleep(300000);
            } catch (\Exception $e) {
                $this->error("✗ RTO sync failed for order {$order->order_id}: " . $e->getMessage());
                $errorCount++;
            }
        }

        $reverseOrders = tbl_order::where('order_status', 4)
            ->whereNotNull('pickup_awb_no')
            ->where('pickup_awb_no', '<>', '')
            ->get();

        $returnSyncService->cleanupReplacementReturnFlags();

        $this->info('Reverse pickup orders for customer return sync: ' . $reverseOrders->count());

        foreach ($reverseOrders as $order) {
            try {
                $result = $returnSyncService->syncReversePickupOrder($order);
                if ($result['is_return'] ?? false) {
                    $this->info("✓ {$order->order_no} reverse pickup synced as Customer Return");
                }
                $successCount++;
                usleep(300000);
            } catch (\Exception $e) {
                $this->error("✗ Reverse pickup sync failed for order {$order->order_id}: " . $e->getMessage());
                $errorCount++;
            }
        }

        if ($orders->isEmpty() && $deliveredOrders->isEmpty() && $reverseOrders->isEmpty()) {
            $this->info('No shipments to process.');
            Log::info('UpdateShipmentStatus: no orders found');
            return 0;
        }

        $this->info("\n=== Summary ===");
        $this->info("Success: {$successCount}");
        $this->info("Errors: {$errorCount}");
        $this->info("Total: " . ($successCount + $errorCount));
        
        Log::info('UpdateShipmentStatus: completed', [
            'success' => $successCount,
            'errors' => $errorCount,
            'ts' => now()->toDateTimeString()
        ]);

        return 0;
    }

    /**
     * Process cancelled orders
     * Steps: 1. Cancel with Delhivery, 2. Check Razorpay refund status
     */
    private function processCancelledOrder($order, $delhivery)
    {
        $awb = trim($order->awb_no);
        
        // Step 1: Cancel order with Delhivery (if not already done)
        if ($order->order_activity == 0 || empty($order->order_activity)) {
            $this->line("  → Cancelling shipment with Delhivery...");
            
            try {
                $cancelResponse = $delhivery->cancelShipment($awb);
                
                // Save cancel response (Model has 'array' cast, no need to json_encode)
                $order->one_delevery_res = $cancelResponse;
                $order->order_activity = 1; // Cancellation Requested
                $order->save();
                
                $this->info("  ✓ Shipment cancelled with Delhivery");
                Log::info('Delhivery cancellation', ['order_id' => $order->order_id, 'awb' => $awb]);
                
            } catch (\Exception $e) {
                $this->warn("  ⚠ Failed to cancel with Delhivery: " . $e->getMessage());
                // Still mark as cancellation requested
                $order->order_activity = 1;
                $order->save();
            }
        }

        // Step 2: Check if order is paid (not COD)
        if ($this->isCodPaymentMode($order->payment_mode)) {
            if ((int) $order->order_activity < 2) {
                $order->order_activity = 2;
                $order->save();
                $this->info('  ✓ COD order marked as cancelled (no refund needed)');
            }
            return;
        }

        // Step 3: Check Razorpay refund status for paid orders
        if ($order->order_activity < 4) {
            $this->line("  → Checking Razorpay refund status...");
            
            try {
                $refundStatus = $this->checkRazorpayRefund($order);
                
                if ($refundStatus === 'completed') {
                    // Refund completed
                    $order->order_activity = 3; // Refund Completed
                    $order->save();
                    $this->info("  ✓ Refund completed - Order activity set to 3");
                    
                } elseif ($refundStatus === 'processing') {
                    // Refund is processing
                    if ($order->order_activity < 2) {
                        $order->order_activity = 2; // Refund Processing
                        $order->save();
                        $this->info("  ✓ Refund processing - Order activity set to 2");
                    }
                    
                } else {
                    // No refund found or pending
                    if ($order->order_activity < 2) {
                        $order->order_activity = 2; // Refund Processing (waiting)
                        $order->save();
                        $this->warn("  ⚠ No refund found - Order activity set to 2 (waiting)");
                    }
                }
                
            } catch (\Exception $e) {
                $this->warn("  ⚠ Failed to check Razorpay refund: " . $e->getMessage());
                Log::error('Razorpay refund check failed', [
                    'order_id' => $order->order_id,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    /**
     * Check Razorpay refund status
     * Returns: 'completed', 'processing', or 'none'
     */
    private function checkRazorpayRefund($order)
    {
        // Check if refund_response_data exists
        if (!empty($order->refund_response_data)) {
            $refundData = is_array($order->refund_response_data) 
                ? $order->refund_response_data 
                : json_decode($order->refund_response_data, true);
            
            if (is_array($refundData)) {
                // Check refund status
                $status = strtolower($refundData['status'] ?? $refundData['refund_status'] ?? '');
                
                if (in_array($status, ['processed', 'success', 'completed', 'refunded', 'succeeded'])) {
                    return 'completed';
                } elseif (in_array($status, ['processing', 'pending', 'initiated'])) {
                    return 'processing';
                }
            }
        }

        // If no refund data, try to fetch from Razorpay API
        if (!empty($order->razorpay_payment_id)) {
            try {
                // Get Razorpay credentials from env
                $razorpayKey = env('RAZORPAY_KEY', 'rzp_live_SHtyD4S2cSRnDE');
                $razorpaySecret = env('RAZORPAY_SECRET', 'AF3yDHOboDsb2j85PbsMRkEX');
                
                $api = new \Razorpay\Api\Api($razorpayKey, $razorpaySecret);

                $payment = $api->payment->fetch($order->razorpay_payment_id);
                
                // Check if payment has refunds
                if (isset($payment->refunds) && count($payment->refunds) > 0) {
                    $refund = $payment->refunds[0];
                    $status = strtolower($refund->status ?? '');
                    
                    // Save refund data (Model has 'array' cast, no need to json_encode)
                    $order->refund_response_data = [
                        'id' => $refund->id ?? null,
                        'amount' => $refund->amount ?? 0,
                        'status' => $refund->status ?? 'unknown',
                        'created_at' => $refund->created_at ?? time(),
                        'updated_at' => time(),
                    ];
                    $order->save();
                    
                    if (in_array($status, ['processed', 'success', 'completed'])) {
                        return 'completed';
                    } else {
                        return 'processing';
                    }
                }
                
            } catch (\Exception $e) {
                Log::error('Razorpay API fetch failed', [
                    'order_id' => $order->order_id,
                    'payment_id' => $order->razorpay_payment_id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return 'none';
    }

    private function isCodPaymentMode(?string $paymentMode): bool
    {
        $payment = strtolower(trim((string) $paymentMode));

        return in_array($payment, ['cod', 'cash on delivery', 'cash on delevery'], true);
    }
}
