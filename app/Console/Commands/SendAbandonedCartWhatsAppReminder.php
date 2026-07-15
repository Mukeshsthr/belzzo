<?php

namespace App\Console\Commands;

use App\Models\tbl_cart;
use App\Models\tbl_user;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendAbandonedCartWhatsAppReminder extends Command
{
    protected $signature = 'cart:send-abandoned-whatsapp-reminder';

    protected $description = 'Send WhatsApp coupon reminder for registered users with abandoned cart items';

    public function handle(WhatsAppService $whatsAppService): int
    {
        $afterMinutes = max(1, (int) config('services.whatsapp.cart_abandon_reminder_after_minutes', 1));
        $cutoff = Carbon::now()->subMinutes($afterMinutes);

        Log::info('SendAbandonedCartWhatsAppReminder: started', [
            'cutoff' => $cutoff->toDateTimeString(),
        ]);

        $userIds = tbl_cart::query()
            ->whereNotNull('user_id')
            ->whereNull('whatsapp_reminder_sent_at')
            ->where('created_at', '<=', $cutoff)
            ->distinct()
            ->pluck('user_id');

        if ($userIds->isEmpty()) {
            $this->info('No abandoned cart reminders to send.');
            Log::info('SendAbandonedCartWhatsAppReminder: nothing to send');

            return self::SUCCESS;
        }

        $sentCount = 0;
        $skippedCount = 0;
        $failedCount = 0;

        foreach ($userIds as $userId) {
            $user = tbl_user::where('user_id', $userId)
                ->where('active_sts', 1)
                ->where('delete_sts', 0)
                ->first();

            if (!$user || empty(trim((string) $user->contact_no))) {
                $skippedCount++;
                Log::warning('SendAbandonedCartWhatsAppReminder: skipped user without contact', [
                    'user_id' => $userId,
                ]);
                continue;
            }

            $pendingItems = tbl_cart::query()
                ->where('user_id', $userId)
                ->whereNull('whatsapp_reminder_sent_at')
                ->where('created_at', '<=', $cutoff)
                ->count();

            if ($pendingItems === 0) {
                $skippedCount++;
                continue;
            }

            $callbackData = 'cart_reminder_user_' . $userId;
            $result = $whatsAppService->sendAbandonedCartCouponTemplate(
                $user->contact_no,
                $callbackData
            );

            if (!($result['success'] ?? false)) {
                $failedCount++;
                $this->error("Failed for user {$userId}: " . ($result['message'] ?? 'Unknown error'));
                Log::error('SendAbandonedCartWhatsAppReminder: send failed', [
                    'user_id' => $userId,
                    'contact_no' => $user->contact_no,
                    'message' => $result['message'] ?? null,
                ]);
                continue;
            }

            tbl_cart::query()
                ->where('user_id', $userId)
                ->whereNull('whatsapp_reminder_sent_at')
                ->where('created_at', '<=', $cutoff)
                ->update([
                    'whatsapp_reminder_sent_at' => now(),
                ]);

            $sentCount++;
            $this->info("Reminder sent to user {$userId} ({$user->contact_no}) for {$pendingItems} cart item(s).");
            Log::info('SendAbandonedCartWhatsAppReminder: sent', [
                'user_id' => $userId,
                'contact_no' => $user->contact_no,
                'pending_items' => $pendingItems,
            ]);
        }

        $summary = "Done. Sent: {$sentCount}, Skipped: {$skippedCount}, Failed: {$failedCount}";
        $this->info($summary);
        Log::info('SendAbandonedCartWhatsAppReminder: finished', [
            'sent' => $sentCount,
            'skipped' => $skippedCount,
            'failed' => $failedCount,
        ]);

        return self::SUCCESS;
    }
}
