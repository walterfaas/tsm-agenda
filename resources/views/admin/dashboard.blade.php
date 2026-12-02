@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Dashboard</h1>
        <span class="badge {{ $settings->app_active ? 'text-bg-success' : 'text-bg-warning' }}">
            {{ $settings->app_active ? 'App actief' : 'App inactief voor deelnemers' }}
        </span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Geregistreerde apparaten</div>
                    <div class="display-6">{{ $deviceCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h6">Beheer</h2>
                    <ul class="mb-0 small">
                        <li><a href="{{ route('admin.days.index') }}">Evenementdagen &amp; programma</a></li>
                        <li><a href="{{ route('admin.lesson-groups.index') }}">Lesgroepen</a></li>
                        <li><a href="{{ route('admin.instructors.index') }}">Docenten</a></li>
                        <li><a href="{{ route('admin.locations.index') }}">Locaties</a></li>
                        <li><a href="{{ route('admin.notifications.index') }}">Push-meldingen</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h2 class="h6 mb-0">Recente PWA-bezoekers</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>Laatst gezien</th>
                        <th>UUID</th>
                        <th>Groep</th>
                        <th>User agent</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($devices as $device)
                        <tr>
                            <td>{{ $device->last_seen_at?->timezone($settings->timezone)->format('d-m-Y H:i') }}</td>
                            <td class="font-monospace small">{{ \Illuminate\Support\Str::limit($device->uuid, 13) }}</td>
                            <td>{{ $device->lessonGroup?->code ?? '—' }}</td>
                            <td class="small text-muted">{{ \Illuminate\Support\Str::limit($device->user_agent, 48) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Nog geen bezoekers geregistreerd.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection