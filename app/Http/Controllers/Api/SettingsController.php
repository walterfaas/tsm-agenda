<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventSetting;
use Illuminate\Http\JsonResponse;

class SettingsController extends Controller
{
    public function show(): JsonResponse
    {
        $settings = EventSetting::current();

        return response()->json([
            'app_active' => $settings->app_active,
            'event_name' => $settings->event_name,
            'timezone' => $settings->timezone,
            'server_time' => now($settings->timezone)->toIso8601String(),
        ]);
    }
}