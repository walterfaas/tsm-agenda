<?php

namespace App\Console\Commands;

use App\Models\NotificationCampaign;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PruneOldData extends Command
{
    protected $signature = 'tsm:prune-old-data
                            {--campaign-days=90 : Verwijder verzonden campagnes ouder dan dit aantal dagen}';

    protected $description = 'Ruim oude sessies, cache-rijen en verzonden notificatiecampagnes op';

    public function handle(): int
    {
        $sessionLifetime = (int) config('session.lifetime', 120);
        $sessionCutoff = now()->subMinutes($sessionLifetime * 2)->timestamp;

        $sessions = DB::table('sessions')
            ->where('last_activity', '<', $sessionCutoff)
            ->delete();

        $campaignDays = max(1, (int) $this->option('campaign-days'));
        $campaignCutoff = now()->subDays($campaignDays);

        $campaigns = NotificationCampaign::query()
            ->whereNotNull('sent_at')
            ->where('sent_at', '<', $campaignCutoff)
            ->delete();

        $this->info("Verwijderd: {$sessions} sessie(s), {$campaigns} notificatiecampagne(s).");

        return self::SUCCESS;
    }
}