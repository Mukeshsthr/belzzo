<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Services\OrderActivityService;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SyncOrderActivity extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'order:sync-activity';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync order activity from Delhivery and Razorpay and update tbl_order.order_activity';

    public function handle()
    {
        $this->info('order:sync-activity started');
        Log::info('order:sync-activity started', ['ts' => Carbon::now('Asia/Kolkata')->toDateTimeString()]);

        $service = new OrderActivityService();

        $processed = 0;
        $errors    = 0;

        Order::whereIn('order_status', [1, 2, 3, 4])->chunk(200, function ($orders) use ($service, &$processed, &$errors) {
            foreach ($orders as $order) {
                try {
                    Log::info('order:sync-activity processing', [
                        'order_id'       => $order->order_id,
                        'order_status'   => $order->order_status,
                        'order_activity' => $order->order_activity,
                        'awb_no'         => $order->awb_no ?? null,
                    ]);

                    switch ((int) $order->order_status) {
                        case 1:
                            $service->syncStatus1($order);
                            break;
                        case 2:
                            $service->syncStatus2($order);
                            break;
                        case 3:
                            $service->syncStatus3($order);
                            break;
                        case 4:
                            $service->syncStatus4($order);
                            break;
                    }

                    $processed++;
                } catch (\Exception $e) {
                    $errors++;
                    Log::error('order:sync-activity order error', [
                        'order_id' => $order->order_id,
                        'error'    => $e->getMessage(),
                    ]);
                }
            }
        });

        $this->info("Processed: {$processed}, Errors: {$errors}");
        Log::info('order:sync-activity summary', ['processed' => $processed, 'errors' => $errors]);

        $this->info('order:sync-activity completed');
        Log::info('order:sync-activity completed', ['ts' => Carbon::now('Asia/Kolkata')->toDateTimeString()]);

        return 0;
    }
}
