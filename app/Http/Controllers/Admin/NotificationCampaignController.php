<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NotificationCampaignRequest;
use App\Models\NotificationCampaign;
use App\Services\WebPushService;
use App\Enums\CampaignStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationCampaignController extends Controller
{
    public function index(WebPushService $push): View
    {
        $campaigns = NotificationCampaign::query()
            ->with('author')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.notifications.index', [
            'campaigns' => $campaigns,
            'pushConfigured' => $push->isConfigured(),
            'subscriberCount' => $push->subscriberCount(),
        ]);
    }

    public function create(): View
    {
        return view('admin.notifications.create', [
            'defaultScheduled' => now()->addDay()->setTime(8, 0)->format('Y-m-d\TH:i'),
        ]);
    }

    public function store(NotificationCampaignRequest $request, WebPushService $push): RedirectResponse
    {
        $campaign = NotificationCampaign::query()->create([
            'title' => $request->string('title'),
            'body' => $request->string('body'),
            'url' => $request->input('url') ?: url('/'),
            'scheduled_at' => $request->boolean('send_now') ? null : $request->date('scheduled_at'),
            'status' => $request->boolean('send_now') ? CampaignStatus::Draft : CampaignStatus::Scheduled,
            'created_by' => $request->user()->id,
        ]);

        if ($request->boolean('send_now')) {
            try {
                $push->sendCampaign($campaign);
            } catch (\Throwable $e) {
                return redirect()
                    ->route('admin.notifications.index')
                    ->with('error', $e->getMessage());
            }

            return redirect()
                ->route('admin.notifications.index')
                ->with('status', "Melding direct verstuurd ({$campaign->fresh()->sent_count} geslaagd, {$campaign->failed_count} mislukt).");
        }

        return redirect()
            ->route('admin.notifications.index')
            ->with('status', 'Campagne gepland voor '.$campaign->scheduled_at?->timezone(config('app.timezone'))->format('d-m-Y H:i').'.');
    }

    public function sendNow(NotificationCampaign $notificationCampaign, WebPushService $push): RedirectResponse
    {
        if ($notificationCampaign->status === CampaignStatus::Sent) {
            return back()->with('error', 'Deze campagne is al verzonden.');
        }

        try {
            $push->sendCampaign($notificationCampaign);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', "Verzonden: {$notificationCampaign->fresh()->sent_count} geslaagd.");
    }

    public function destroy(NotificationCampaign $notificationCampaign): RedirectResponse
    {
        if ($notificationCampaign->status === CampaignStatus::Sending) {
            return back()->with('error', 'Campagne wordt nog verstuurd.');
        }

        $notificationCampaign->delete();

        return back()->with('status', 'Campagne verwijderd.');
    }
}