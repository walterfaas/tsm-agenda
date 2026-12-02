<?php

namespace App\Console\Commands;

use App\Enums\CampaignStatus;
use App\Models\NotificationCampaign;
use App\Services\WebPushService;
use Illuminate\Console\Command;

class SendDueNotificationCampaigns extends Command
{
    protected $signature = 'notifications:send-due';

    protected $description = 'Verstuur geplande pushcampagnes waarvan het tijdstip is bereikt';

    public function handle(WebPushService $push): int
    {
        if (! $push->isConfigured()) {
            $this->warn('VAPID niet geconfigureerd — overslaan.');

            return self::SUCCESS;
        }

        $due = NotificationCampaign::query()
            ->where('status', CampaignStatus::Scheduled)
            ->where('scheduled_at', '<=', now())
            ->orderBy('scheduled_at')
            ->get();

        foreach ($due as $campaign) {
            try {
                $push->sendCampaign($campaign);
                $this->info("Campagne #{$campaign->id} verzonden.");
            } catch (\Throwable $e) {
                $campaign->update(['status' => CampaignStatus::Failed]);
                $this->error("Campagne #{$campaign->id}: {$e->getMessage()}");
            }
        }

        return self::SUCCESS;
    }
}