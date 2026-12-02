<?php

namespace App\Services;

use App\Enums\CampaignStatus;
use App\Models\NotificationCampaign;
use App\Models\NotificationLog;
use App\Models\PushSubscription;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class WebPushService
{
    public function isConfigured(): bool
    {
        return filled(config('webpush.vapid.public_key'))
            && filled(config('webpush.vapid.private_key'));
    }

    public function subscriberCount(): int
    {
        return PushSubscription::query()
            ->whereNotNull('public_key')
            ->whereNotNull('auth_token')
            ->count();
    }

    public function makeClient(): WebPush
    {
        return new WebPush([
            'VAPID' => [
                'subject' => config('webpush.vapid.subject'),
                'publicKey' => config('webpush.vapid.public_key'),
                'privateKey' => config('webpush.vapid.private_key'),
            ],
        ]);
    }

    public function sendCampaign(NotificationCampaign $campaign): void
    {
        if (! $this->isConfigured()) {
            $campaign->update(['status' => CampaignStatus::Failed]);
            throw new \RuntimeException('VAPID-sleutels ontbreken in .env (VAPID_PUBLIC_KEY / VAPID_PRIVATE_KEY).');
        }

        $campaign->update(['status' => CampaignStatus::Sending]);

        $payload = json_encode([
            'title' => $campaign->title,
            'body' => $campaign->body,
            'url' => $campaign->url ?: url('/'),
        ], JSON_THROW_ON_ERROR);

        $subscriptions = PushSubscription::query()
            ->whereNotNull('public_key')
            ->whereNotNull('auth_token')
            ->get();

        if ($subscriptions->isEmpty()) {
            $campaign->update([
                'status' => CampaignStatus::Sent,
                'sent_at' => now(),
                'sent_count' => 0,
                'failed_count' => 0,
            ]);

            return;
        }

        $webPush = $this->makeClient();
        $byEndpoint = [];

        foreach ($subscriptions as $model) {
            try {
                $subscription = Subscription::create([
                    'endpoint' => $model->endpoint,
                    'keys' => [
                        'p256dh' => $model->public_key,
                        'auth' => $model->auth_token,
                    ],
                    'contentEncoding' => $model->content_encoding ?: 'aesgcm',
                ]);
                $webPush->queueNotification($subscription, $payload);
                $byEndpoint[$model->endpoint] = $model;
            } catch (\Throwable $e) {
                Log::warning('Push subscription skip', ['id' => $model->id, 'error' => $e->getMessage()]);
            }
        }

        $sent = 0;
        $failed = 0;
        $now = now();

        foreach ($webPush->flush() as $report) {
            $endpoint = $report->getEndpoint();
            $model = $byEndpoint[$endpoint] ?? null;

            if ($report->isSuccess()) {
                $sent++;
                if ($model) {
                    NotificationLog::query()->create([
                        'notification_campaign_id' => $campaign->id,
                        'push_subscription_id' => $model->id,
                        'success' => true,
                        'created_at' => $now,
                    ]);
                }
                continue;
            }

            $failed++;
            if ($model) {
                NotificationLog::query()->create([
                    'notification_campaign_id' => $campaign->id,
                    'push_subscription_id' => $model->id,
                    'success' => false,
                    'error_message' => $report->getReason(),
                    'created_at' => $now,
                ]);
            }

            if ($report->isSubscriptionExpired() && $model) {
                $model->delete();
            }
        }

        $campaign->update([
            'status' => CampaignStatus::Sent,
            'sent_at' => now(),
            'sent_count' => $sent,
            'failed_count' => $failed,
        ]);
    }
}