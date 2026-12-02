<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\EventSetting;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $settings = EventSetting::current();

        $devices = Device::query()
            ->with('lessonGroup')
            ->orderByDesc('last_seen_at')
            ->limit(50)
            ->get();

        return view('admin.dashboard', [
            'settings' => $settings,
            'deviceCount' => Device::query()->count(),
            'devices' => $devices,
        ]);
    }
}