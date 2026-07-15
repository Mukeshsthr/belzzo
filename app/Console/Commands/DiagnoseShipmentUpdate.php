<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DelhiveryService;
use App\Models\tbl_order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DiagnoseShipmentUpdate extends Command
{
    protected $signature = 'shipment:diagnose';
    protected $description = 'Diagnose shipment update issues';

    public function handle()
    {
        $this->info('=== Shipment Update Diagnostics ===');
        $this->newLine();

        // 1. Check database connection
        $this->checkDatabaseConnection();

        // 2. Check table structure
        $this->checkTableStructure();

        // 3. Check for orders
        $this->checkOrders();

        // 4. Check Delhivery service
        $this->checkDelhiveryService();

        // 5. Check environment variables
        $this->checkEnvironment();

        $this->newLine();
        $this->info('=== Diagnostics Complete ===');
        
        return 0;
    }

    private function checkDatabaseConnection()
    {
        $this->info('1. Checking Database Connection...');
        
        try {
            DB::connection()->getPdo();
            $this->line('   ✓ Database connected');
            $this->line('   Database: ' . DB::connection()->getDatabaseName());
        } catch (\Exception $e) {
            $this->error('   ✗ Database connection failed: ' . $e->getMessage());
        }
        
        $this->newLine();
    }

    private function checkTableStructure()
    {
        $this->info('2. Checking Table Structure...');
        
        try {
            // Check if tbl_order exists
            if (!Schema::hasTable('tbl_order')) {
                $this->error('   ✗ Table tbl_order does not exist');
                return;
            }
            $this->line('   ✓ Table tbl_order exists');

            // Check required columns
            $requiredColumns = [
                'order_id',
                'order_no',
                'awb_no',
                'order_status',
                'order_activity',
                'complete_status',
                'one_delevery_res',
                'payment_mode',
                'razorpay_payment_id'
            ];

            foreach ($requiredColumns as $column) {
                if (Schema::hasColumn('tbl_order', $column)) {
                    $this->line("   ✓ Column '{$column}' exists");
                } else {
                    $this->error("   ✗ Column '{$column}' missing");
                }
            }

            // Check column types
            $columns = DB::select("DESCRIBE tbl_order");
            foreach ($columns as $column) {
                if ($column->Field === 'one_delevery_res') {
                    $this->line("   Column 'one_delevery_res' type: {$column->Type}");
                    if (!in_array(strtoupper($column->Type), ['TEXT', 'LONGTEXT', 'MEDIUMTEXT'])) {
                        $this->warn("   ⚠ Column type should be TEXT or LONGTEXT");
                    }
                }
            }

        } catch (\Exception $e) {
            $this->error('   ✗ Error checking table: ' . $e->getMessage());
        }
        
        $this->newLine();
    }

    private function checkOrders()
    {
        $this->info('3. Checking Orders...');
        
        try {
            // Total orders
            $totalOrders = tbl_order::count();
            $this->line("   Total orders: {$totalOrders}");

            // Orders with AWB
            $ordersWithAwb = tbl_order::whereNotNull('awb_no')
                ->where('awb_no', '<>', '')
                ->count();
            $this->line("   Orders with AWB: {$ordersWithAwb}");

            // Active orders (not delivered)
            $activeOrders = tbl_order::whereNotNull('awb_no')
                ->where('awb_no', '<>', '')
                ->where('order_status', 1)
                ->where('complete_status', 0)
                ->count();
            $this->line("   Active orders (not delivered): {$activeOrders}");

            // Cancelled orders
            $cancelledOrders = tbl_order::whereNotNull('awb_no')
                ->where('awb_no', '<>', '')
                ->where('order_status', 2)
                ->count();
            $this->line("   Cancelled orders: {$cancelledOrders}");

            if ($activeOrders === 0 && $cancelledOrders === 0) {
                $this->warn('   ⚠ No orders available for processing');
            } else {
                $this->line('   ✓ Orders available for processing');
            }

            // Show sample order
            $sampleOrder = tbl_order::whereNotNull('awb_no')
                ->where('awb_no', '<>', '')
                ->first();

            if ($sampleOrder) {
                $this->newLine();
                $this->line('   Sample Order:');
                $this->line("     ID: {$sampleOrder->order_id}");
                $this->line("     No: {$sampleOrder->order_no}");
                $this->line("     AWB: {$sampleOrder->awb_no}");
                $this->line("     Status: {$sampleOrder->order_status}");
                $this->line("     Activity: {$sampleOrder->order_activity}");
                $this->line("     Complete: {$sampleOrder->complete_status}");
            }

        } catch (\Exception $e) {
            $this->error('   ✗ Error checking orders: ' . $e->getMessage());
        }
        
        $this->newLine();
    }

    private function checkDelhiveryService()
    {
        $this->info('4. Checking Delhivery Service...');
        
        try {
            $delhivery = new DelhiveryService();
            $this->line('   ✓ DelhiveryService instantiated');

            // Try to get a sample AWB
            $sampleOrder = tbl_order::whereNotNull('awb_no')
                ->where('awb_no', '<>', '')
                ->first();

            if ($sampleOrder) {
                $this->line("   Testing with AWB: {$sampleOrder->awb_no}");
                
                $result = $delhivery->trackShipment($sampleOrder->awb_no);
                
                if (empty($result)) {
                    $this->warn('   ⚠ No tracking data returned (AWB might not be in system yet)');
                } else {
                    $this->line('   ✓ Tracking data received');
                    
                    if (isset($result['Status'])) {
                        $status = $result['Status']['Status'] ?? 'unknown';
                        $statusCode = $result['Status']['StatusCode'] ?? 'unknown';
                        $this->line("     Status: {$status}");
                        $this->line("     Code: {$statusCode}");
                    }
                }
            } else {
                $this->warn('   ⚠ No orders with AWB to test');
            }

        } catch (\Exception $e) {
            $this->error('   ✗ Delhivery service error: ' . $e->getMessage());
            $this->line('   Stack trace:');
            $this->line('   ' . $e->getTraceAsString());
        }
        
        $this->newLine();
    }

    private function checkEnvironment()
    {
        $this->info('5. Checking Environment...');
        
        // Check PHP version
        $phpVersion = PHP_VERSION;
        $this->line("   PHP Version: {$phpVersion}");
        
        if (version_compare($phpVersion, '7.4.0', '<')) {
            $this->warn('   ⚠ PHP version should be 7.4 or higher');
        } else {
            $this->line('   ✓ PHP version OK');
        }

        // Check Laravel version
        $laravelVersion = app()->version();
        $this->line("   Laravel Version: {$laravelVersion}");

        // Check environment variables
        $envVars = [
            'ONEDELIVERY_LIVE_URL' => env('ONEDELIVERY_LIVE_URL'),
            'ONEDELIVERY_SECRET' => env('ONEDELIVERY_SECRET') ? '***' . substr(env('ONEDELIVERY_SECRET'), -4) : 'NOT SET',
            'RAZORPAY_KEY' => env('RAZORPAY_KEY') ? '***' . substr(env('RAZORPAY_KEY'), -4) : 'NOT SET',
            'RAZORPAY_SECRET' => env('RAZORPAY_SECRET') ? '***' . substr(env('RAZORPAY_SECRET'), -4) : 'NOT SET',
        ];

        foreach ($envVars as $key => $value) {
            if ($value === 'NOT SET' || empty($value)) {
                $this->warn("   ⚠ {$key}: NOT SET");
            } else {
                $this->line("   ✓ {$key}: {$value}");
            }
        }

        // Check storage permissions
        $storagePath = storage_path('logs');
        if (is_writable($storagePath)) {
            $this->line('   ✓ Storage directory is writable');
        } else {
            $this->error('   ✗ Storage directory is not writable');
        }
        
        $this->newLine();
    }
}
