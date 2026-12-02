<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => EventSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_name' => ['required', 'string', 'max:255'],
            'timezone' => ['required', 'timezone:all'],
        ]);

        $settings = EventSetting::current();
        $settings->fill([
            ...$validated,
            'app_active' => $request->boolean('app_active'),
        ]);
        $settings->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Instellingen opgeslagen.');
    }
}