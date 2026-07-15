<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\EShipzService;

class TestEShipzIntegration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'eshipz:test {orderId? : Order ID to push to eShipz}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test eShipz API integration';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $eshipzService = new EShipzService();

        $this->info('=================================================');
        $this->info('eShipz Integration Test');
        $this->info('=================================================');
        $this->newLine();

        // Check if eShipz is enabled
        if (!$eshipzService->isEnabled()) {
            $this->error('❌ eShipz integration is DISABLED');
            $this->warn('Please configure the following environment variables:');
            $this->warn('  - ESHIPZ_BASE_URL');
            $this->warn('  - ESHIPZ_API_TOKEN');
            return Command::FAILURE;
        }

        $this->info('✓ eShipz integration is ENABLED');
        $this->newLine();

        // Test connection
        $this->info('Testing API connection...');
        $connectionTest = $eshipzService->testConnection();

        if ($connectionTest['success']) {
            $this->info('✓ API connection successful');
            $this->info('  Status Code: ' . ($connectionTest['status_code'] ?? 'N/A'));
        } else {
            $this->error('❌ API connection failed');
            $this->error('  Message: ' . $connectionTest['message']);
            return Command::FAILURE;
        }

        $this->newLine();

        // If order ID provided, test order push
        $orderId = $this->argument('orderId');
        
        if ($orderId) {
            $this->info("Pushing order ID {$orderId} to eShipz...");
            $result = $eshipzService->pushOrder($orderId);

            $this->newLine();
            
            if ($result['success']) {
                $this->info('✓ Order pushed successfully');
                $this->info('  Order Count: ' . ($result['order_count'] ?? 1));
                $this->info('  Status Code: ' . ($result['status_code'] ?? 'N/A'));
                
                if (!empty($result['response'])) {
                    $this->newLine();
                    $this->line('Response:');
                    $this->line(json_encode($result['response'], JSON_PRETTY_PRINT));
                }
            } else {
                $this->error('❌ Order push failed');
                $this->error('  Message: ' . $result['message']);
                
                if (!empty($result['error'])) {
                    $this->error('  Error: ' . $result['error']);
                }
                
                if (!empty($result['response'])) {
                    $this->newLine();
                    $this->line('Response:');
                    $this->line(json_encode($result['response'], JSON_PRETTY_PRINT));
                }
                
                return Command::FAILURE;
            }
        } else {
            $this->warn('No order ID provided. Skipping order push test.');
            $this->info('Usage: php artisan eshipz:test {orderId}');
        }

        $this->newLine();
        $this->info('=================================================');
        $this->info('Test completed successfully');
        $this->info('=================================================');

        return Command::SUCCESS;
    }
}
