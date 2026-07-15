<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Sync Delhivery / OneDelivery status + detect seller cancellations every minute
        $schedule->command('shipment:update-status')
            ->everyMinute()
            ->withoutOverlapping(10)
            ->appendOutputTo(storage_path('logs/delivery-sync.log'));

        // Sync order activity steps + refunds for cancelled/return orders
        $schedule->command('order:sync-activity')
            ->everyMinute()
            ->withoutOverlapping(10)
            ->appendOutputTo(storage_path('logs/delivery-sync.log'));

        // Sync customer return and RTO tracking from Delhivery every 15 minutes
        $schedule->command('return:sync-shipments')
            ->everyFifteenMinutes()
            ->withoutOverlapping(15)
            ->appendOutputTo(storage_path('logs/return-sync.log'));
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
