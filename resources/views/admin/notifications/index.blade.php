@extends('layouts.admin')

@section('title', 'Meldingen')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Push-meldingen</h1>
        <a href="{{ route('admin.notifications.create') }}" class="btn btn-primary btn-sm">Nieuwe melding</a>
    </div>

    @if (! $pushConfigured)
        <div class="alert alert-warning">
            VAPID-sleutels ontbreken. Voer <code>php artisan tsm:vapid</code> uit en zet de sleutels in <code>.env</code>.
        </div>
    @else
        <p class="text-muted small mb-3">{{ $subscriberCount }} actieve push-abonnees.</p>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Titel</th>
                        <th>Status</th>
                        <th>Gepland / verzonden</th>
                        <th>Resultaat</th>
                        <th class="text-end">Acties</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($campaigns as $campaign)
                        <tr>
                            <td>
                                <strong>{{ $campaign->title }}</strong>
                                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($campaign->body, 60) }}</div>
                            </td>
                            <td><span class="badge text-bg-secondary">{{ $campaign->status->label() }}</span></td>
                            <td class="small">
                                @if ($campaign->sent_at)
                                    {{ $campaign->sent_at->format('d-m-Y H:i') }}
                                @elseif ($campaign->scheduled_at)
                                    {{ $campaign->scheduled_at->format('d-m-Y H:i') }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="small">
                                @if ($campaign->status === \App\Enums\CampaignStatus::Sent)
                                    {{ $campaign->sent_count }} ok
                                    @if ($campaign->failed_count)
                                        , {{ $campaign->failed_count }} fout
                                    @endif
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($campaign->status === \App\Enums\CampaignStatus::Scheduled)
                                    <form method="POST" action="{{ route('admin.notifications.send', $campaign) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Nu versturen</button>
                                    </form>
                                @endif
                                @if ($campaign->status !== \App\Enums\CampaignStatus::Sending)
                                    <form method="POST" action="{{ route('admin.notifications.destroy', $campaign) }}" class="d-inline" onsubmit="return confirm('Verwijderen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Verwijder</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">Nog geen campagnes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($campaigns->hasPages())
            <div class="card-footer bg-white">{{ $campaigns->links() }}</div>
        @endif
    </div>
@endsection