<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\tbl_order;
use App\Services\OneDeliveryService;

class OneDeliveryFetch extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'one_delivery:fetch {--limit=50} {--force : Fetch even if one_delevery_res is present}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch OneDelivery tracking JSON for orders and store in tbl_order.one_delevery_res';

    public function handle()
    {
        $limit = (int) $this->option('limit');
        $force = $this->option('force');
        $this->info('OneDelivery fetch starting...');

        $svc = new OneDeliveryService();

        // status=1: placed orders with forward AWB, not yet delivered
        $placedQuery = tbl_order::where('order_status', 1)
            ->whereNotNull('awb_no')
            ->where('awb_no', '<>', '')
            ->where('order_activity', '<', 6);

        // status=2: cancelled online orders, not yet fully refunded
        $cancelledQuery = tbl_order::where('order_status', 2)
            ->whereNotNull('razorpay_payment_id')
            ->where('razorpay_payment_id', '<>', '')
            ->whereRaw("LOWER(TRIM(payment_mode)) != 'cod'")
            ->where('order_activity', '<', 3);

        // status=3: replacement orders in active delivery phase
        $replacementQuery = tbl_order::where('order_status', 3)
            ->where('order_activity', '>=', 12)
            ->where('order_activity', '<', 20);

        // status=4: return orders with pickup AWB, not yet at refund stage
        $returnQuery = tbl_order::where('order_status', 4)
            ->whereNotNull('pickup_awb_no')
            ->where('pickup_awb_no', '<>', '')
            ->where('order_activity', '>=', 22)
            ->where('order_activity', '<', 25);

        $allOrders = $placedQuery->limit($limit)->get()
            ->merge($cancelledQuery->limit($limit)->get())
            ->merge($replacementQuery->limit($limit)->get())
            ->merge($returnQuery->limit($limit)->get());

        $this->info('Found ' . $allOrders->count() . ' orders to sync');

        $updated = 0;
        $skipped = 0;
        $errors  = 0;

        foreach ($allOrders as $order) {
            $this->line(sprintf(
                'Order #%d  status=%d  activity=%d',
                $order->order_id,
                $order->order_status,
                $order->order_activity
            ));

            try {
                $data = $svc->trackShipment($order);
                if ($data) {
                    $this->info('  ✔ updated order #' . $order->order_id);
                    $updated++;
                } else {
                    $this->line('  – skipped order #' . $order->order_id);
                    $skipped++;
                }
            } catch (\Throwable $e) {
                $this->error('  ✖ error for order #' . $order->order_id . ': ' . $e->getMessage());
                $errors++;
            }
        }

        $this->info("OneDelivery fetch finished. updated={$updated}  skipped={$skipped}  errors={$errors}");
        return 0;
    }
}
