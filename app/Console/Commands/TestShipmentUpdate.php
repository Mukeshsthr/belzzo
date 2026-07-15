<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DelhiveryService;
use App\Models\tbl_order;
use Illuminate\Support\Facades\Log;

class TestShipmentUpdate extends Command
{
    protected $signature = 'shipment:test {order_id?}';
    protected $description = 'Test shipment status update for a specific order';

    public function handle()
    {
        $orderId = $this->argument('order_id');

        if ($orderId) {
            // Test specific order
            $order = tbl_order::find($orderId);
            
            if (!$order) {
                $this->error("Order not found: {$orderId}");
                return 1;
            }

            $this->testSingleOrder($order);
        } else {
            // Show available orders
            $this->showAvailableOrders();
        }

        return 0;
    }

    private function showAvailableOrders()
    {
        $this->info('=== Available Orders for Testing ===');
        $this->newLine();

        // Active orders
        $activeOrders = tbl_order::whereNotNull('awb_no')
            ->where('awb_no', '<>', '')
            ->where('order_status', 1)
            ->where('complete_status', 0)
            ->take(10)
            ->get();

        if ($activeOrders->count() > 0) {
            $this->info('Active Orders:');
            foreach ($activeOrders as $order) {
                $this->line("  Order ID: {$order->order_id} | Order No: {$order->order_no} | AWB: {$order->awb_no} | Activity: {$order->order_activity}");
            }
        } else {
            $this->warn('No active orders found');
        }

        $this->newLine();

        // Cancelled orders
        $cancelledOrders = tbl_order::whereNotNull('awb_no')
            ->where('awb_no', '<>', '')
            ->where('order_status', 2)
            ->take(10)
            ->get();

        if ($cancelledOrders->count() > 0) {
            $this->info('Cancelled Orders:');
            foreach ($cancelledOrders as $order) {
                $this->line("  Order ID: {$order->order_id} | Order No: {$order->order_no} | AWB: {$order->awb_no} | Activity: {$order->order_activity}");
            }
        } else {
            $this->warn('No cancelled orders found');
        }

        $this->newLine();
        $this->info('To test a specific order, run: php artisan shipment:test {order_id}');
    }

    private function testSingleOrder($order)
    {
        $this->info('=== Testing Order ===');
        $this->line("Order ID: {$order->order_id}");
        $this->line("Order No: {$order->order_no}");
        $this->line("AWB: {$order->awb_no}");
        $this->line("Status: {$order->order_status}");
        $this->line("Activity: {$order->order_activity}");
        $this->line("Complete: {$order->complete_status}");
        $this->newLine();

        try {
            $delhivery = new DelhiveryService();
            $awb = trim($order->awb_no);

            $this->info("Fetching tracking data from Delhivery...");
            $shipment = $delhivery->trackShipment($awb);

            if (empty($shipment)) {
                $this->error("No tracking data returned from Delhivery");
                $this->warn("Possible reasons:");
                $this->warn("  1. AWB number is invalid");
                $this->warn("  2. Shipment not yet in Delhivery system");
                $this->warn("  3. API credentials are incorrect");
                $this->warn("  4. Network/API error");
                return;
            }

            $this->info("✓ Tracking data received!");
            $this->newLine();

            // Display tracking data
            $this->info('Tracking Data:');
            $this->line(json_encode($shipment, JSON_PRETTY_PRINT));
            $this->newLine();

            // Extract status
            $status = strtolower($shipment['Status']['Status'] ?? 'unknown');
            $statusCode = strtoupper($shipment['Status']['StatusCode'] ?? 'unknown');

            $this->info("Status: {$status}");
            $this->info("Status Code: {$statusCode}");
            $this->newLine();

            // Determine step
            $currentStepIndex = 1;
            if ($status === 'delivered') {
                $currentStepIndex = 6;
            } elseif (str_contains($status, 'out for delivery')) {
                $currentStepIndex = 5;
            } elseif (str_contains($status, 'in transit')) {
                $currentStepIndex = 4;
            } elseif ($statusCode === 'X-PPOM') {
                $currentStepIndex = 3;
            } elseif (in_array($statusCode, ['FMPUR-101', 'DTUP-203'])) {
                $currentStepIndex = 2;
            } elseif ($statusCode === 'X-UCI') {
                $currentStepIndex = 1;
            }

            $this->info("Calculated Step: {$currentStepIndex}");
            $this->newLine();

            // Ask for confirmation
            if ($this->confirm('Do you want to update this order?', true)) {
                // Update order
                $order->one_delevery_res = json_encode($shipment, JSON_PRETTY_PRINT);
                
                if ($currentStepIndex === 6) {
                    $order->order_activity = $currentStepIndex;
                    $order->complete_status = 1;
                } else {
                    $order->order_activity = $currentStepIndex;
                }
                
                $order->save();

                $this->info("✓ Order updated successfully!");
                $this->line("  Activity: {$order->order_activity}");
                $this->line("  Complete: {$order->complete_status}");
            } else {
                $this->warn('Update cancelled');
            }

        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
            $this->newLine();
            $this->error("Stack trace:");
            $this->line($e->getTraceAsString());
        }
    }
}
