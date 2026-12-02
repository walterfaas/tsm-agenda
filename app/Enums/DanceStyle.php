<?php

namespace App\Enums;

enum DanceStyle: string
{
    case BoogieWoogie = 'boogie_woogie';
    case LindyHop = 'lindy_hop';
    case Both = 'both';

    public function label(): string
    {
        return match ($this) {
            self::BoogieWoogie => 'Boogie Woogie',
            self::LindyHop => 'Lindy Hop',
            self::Both => 'Boogie Woogie & Lindy Hop',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}