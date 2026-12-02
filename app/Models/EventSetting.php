<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class EventSetting extends Model
{
    private const CACHE_KEY = 'event_settings.id';

    protected $fillable = [
        'app_active',
        'event_name',
        'timezone',
    ];

    protected function casts(): array
    {
        return [
            'app_active' => 'boolean',
        ];
    }

    public static function current(): self
    {
        $settings = once(function () {
            $id = Cache::get(self::CACHE_KEY);

            if ($id !== null) {
                $model = self::query()->find($id);
                if ($model !== null) {
                    return $model;
                }
                Cache::forget(self::CACHE_KEY);
            }

            $model = self::query()->firstOrCreate([], [
                'app_active' => true,
                'event_name' => 'TripleStepMadness',
                'timezone' => 'Europe/Amsterdam',
            ]);

            Cache::put(self::CACHE_KEY, $model->id, 60);

            return $model;
        });

        return $settings;
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
    }
}