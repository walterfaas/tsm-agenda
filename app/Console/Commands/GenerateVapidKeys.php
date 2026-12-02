<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Minishlink\WebPush\VAPID;

class GenerateVapidKeys extends Command
{
    protected $signature = 'tsm:vapid';

    protected $description = 'Genereer VAPID-sleutelpaar voor Web Push (zet in .env)';

    public function handle(): int
    {
        $keys = VAPID::createVapidKeys();

        $this->line('Voeg toe aan je .env:');
        $this->newLine();
        $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);
        $this->line('VAPID_PRIVATE_KEY='.$keys['privateKey']);
        $this->line('VAPID_SUBJECT=mailto:'.config('mail.from.address', 'admin@example.com'));
        $this->newLine();

        return self::SUCCESS;
    }
}