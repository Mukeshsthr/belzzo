<?php

namespace App\Console\Commands;

use App\Services\ReturnShipmentSyncService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncReturnShipments extends Command
{
    protected $signature = 'return:sync-shipments {--limit=0 : Max orders to process (0 = all)}';

    protected $description = 'Sync customer return and RTO shipment status from Delhivery One API';

    public function handle(ReturnShipmentSyncService $service): int
    {
        $limit = (int) $this->option('limit');
        Log::info('return:sync-shipments started', ['limit' => $limit]);
        $this->info('=== Return / RTO Shipment Sync Started ===');

        $summary = $service->syncAllOrders($limit > 0 ? $limit : null);

        $this->info('Processed: ' . ($summary['processed'] ?? 0));
        $this->info('Updated: ' . ($summary['updated'] ?? 0));
        $this->info('Customer Returns detected: ' . ($summary['returns'] ?? 0));
        $this->info('RTO detected: ' . ($summary['rto'] ?? 0));
        $this->info('Failed: ' . ($summary['failed'] ?? 0));

        Log::info('return:sync-shipments completed', $summary);

        return 0;
    }
}
