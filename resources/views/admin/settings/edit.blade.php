@extends('layouts.admin')

@section('title', 'Instellingen')

@section('content')
    <h1 class="h3 mb-4">Instellingen</h1>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3 form-check form-switch">
                    <input type="hidden" name="app_active" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="app_active" name="app_active" value="1" @checked(old('app_active', $settings->app_active))>
                    <label class="form-check-label" for="app_active">Publieke app actief</label>
                    <div class="form-text">Uitgeschakeld = deelnemers zien onderhoud, admins kunnen gewoon inloggen.</div>
                </div>

                <div class="mb-3">
                    <label for="event_name" class="form-label">Evenementnaam</label>
                    <input type="text" class="form-control @error('event_name') is-invalid @enderror" id="event_name" name="event_name" value="{{ old('event_name', $settings->event_name) }}" required>
                    @error('event_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="timezone" class="form-label">Tijdzone</label>
                    <input type="text" class="form-control @error('timezone') is-invalid @enderror" id="timezone" name="timezone" value="{{ old('timezone', $settings->timezone) }}" required>
                    @error('timezone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary">Opslaan</button>
            </form>
        </div>
    </div>
@endsection