<?php

namespace App\Enums;

enum CampaignStatus: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Sending = 'sending';
    case Sent = 'sent';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Concept',
            self::Scheduled => 'Gepland',
            self::Sending => 'Verzenden…',
            self::Sent => 'Verzonden',
            self::Failed => 'Mislukt',
        };
    }
}