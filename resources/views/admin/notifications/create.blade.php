@extends('layouts.admin')

@section('title', 'Nieuwe melding')

@section('content')
    <h1 class="h3 mb-4">Nieuwe push-melding</h1>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.notifications.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">Titel</label>
                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', 'Goedemorgen!') }}" required maxlength="120">
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="body" class="form-label">Tekst</label>
                    <textarea name="body" id="body" rows="3" class="form-control @error('body') is-invalid @enderror" required maxlength="500">{{ old('body', 'Welkom bij TripleStepMadness — bekijk je programma voor vandaag.') }}</textarea>
                    @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="url" class="form-label">Link bij tikken (optioneel)</label>
                    <input type="url" name="url" id="url" class="form-control @error('url') is-invalid @enderror"
                           value="{{ old('url', url('/')) }}" placeholder="{{ url('/') }}">
                    @error('url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="send_now" value="0">
                    <input class="form-check-input" type="checkbox" id="send_now" name="send_now" value="1" @checked(old('send_now'))>
                    <label class="form-check-label" for="send_now">Direct versturen</label>
                </div>

                <div class="mb-3" id="schedule-field">
                    <label for="scheduled_at" class="form-label">Of gepland op</label>
                    <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="form-control @error('scheduled_at') is-invalid @enderror"
                           value="{{ old('scheduled_at', $defaultScheduled) }}">
                    @error('scheduled_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">CRON moet <code>schedule:run</code> elke minuut draaien op de server.</div>
                </div>

                <button type="submit" class="btn btn-primary w-100">Opslaan</button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const sendNow = document.getElementById('send_now');
            const scheduleField = document.getElementById('schedule-field');
            function toggle() {
                scheduleField.style.display = sendNow.checked ? 'none' : 'block';
            }
            sendNow.addEventListener('change', toggle);
            toggle();
        })();
    </script>
@endsection