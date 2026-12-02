@extends('layouts.pwa')

@section('title', $settings->event_name.' — Agenda')

@section('header-context')
    @if ($selectedDay)
        {{ $selectedDay->label }} · {{ $selectedDay->date->format('d-m-Y') }}
    @else
        Geen programma
    @endif
@endsection

@section('initial-clock')
{{ $serverNow->format('H:i') }}
@endsection

@section('menu')
    <section>
        <h3 class="h6 text-uppercase text-muted mb-2">Dag</h3>
        @if ($days->isEmpty())
            <p class="text-muted small mb-0">Nog geen dagen beschikbaar.</p>
        @else
            <form method="get" id="day-form">
                <select name="day" id="day" class="form-select" aria-label="Kies dag">
                    @foreach ($days as $day)
                        <option value="{{ $day->id }}" @selected($selectedDay?->id === $day->id)>
                            {{ $day->label }} ({{ $day->date->format('d-m-Y') }})
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
    </section>

    <section>
        <h3 class="h6 text-uppercase text-muted mb-2">Jouw lesgroep</h3>
        <select id="lesson-group" class="form-select mb-3" aria-label="Lesgroep">
            <option value="">— Alle lessen —</option>
            @foreach ($lessonGroups as $group)
                <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->code }})</option>
            @endforeach
        </select>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="filter-mine">
            <label class="form-check-label" for="filter-mine">Alleen mijn groep + algemeen</label>
        </div>
    </section>

    <section>
        <h3 class="h6 text-uppercase text-muted mb-2">Meldingen</h3>
        <p id="push-status" class="small text-muted mb-2">Controleren…</p>
        <button type="button" id="push-enable" class="btn btn-primary w-100 mb-2" hidden>Meldingen inschakelen</button>
        <button type="button" id="push-disable" class="btn btn-outline-secondary w-100" hidden>Meldingen uitschakelen</button>
    </section>

    <section class="mt-auto pt-2 border-top">
        <h3 class="h6 text-uppercase text-muted mb-2">Meer</h3>
        <div class="d-grid gap-2">
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">Organisatie (admin)</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-secondary">Inloggen organisatie</a>
            @endauth
        </div>
    </section>
@endsection

@section('content')
    @php
        $prevDay = null;
        $nextDay = null;
        if ($selectedDay && $days->isNotEmpty()) {
            $dayIndex = $days->search(fn ($day) => $day->id === $selectedDay->id);
            if ($dayIndex !== false) {
                $prevDay = $dayIndex > 0 ? $days[$dayIndex - 1] : null;
                $nextDay = $dayIndex < $days->count() - 1 ? $days[$dayIndex + 1] : null;
            }
        }
        $isToday = $selectedDay?->date->isSameDay($serverNow) ?? false;
    @endphp

    @if ($selectedDay && $days->count() > 1)
        <nav class="d-flex gap-2 mb-3" aria-label="Dag wisselen">
            @if ($prevDay)
                <a href="{{ route('agenda.index', ['day' => $prevDay->id]) }}"
                   class="btn btn-outline-secondary btn-sm flex-grow-1 min-w-0 text-truncate">
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    <span class="ms-1">{{ $prevDay->label }}</span>
                </a>
            @else
                <button type="button" class="btn btn-outline-secondary btn-sm flex-grow-1 min-w-0 text-truncate" disabled>
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    <span class="ms-1">Vorige dag</span>
                </button>
            @endif
            @if ($nextDay)
                <a href="{{ route('agenda.index', ['day' => $nextDay->id]) }}"
                   class="btn btn-outline-secondary btn-sm flex-grow-1 min-w-0 text-truncate">
                    <span class="me-1">{{ $nextDay->label }}</span>
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                </a>
            @else
                <button type="button" class="btn btn-outline-secondary btn-sm flex-grow-1 min-w-0 text-truncate" disabled>
                    <span class="me-1">Volgende dag</span>
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                </button>
            @endif
        </nav>
    @endif

    <div id="day-status"
         class="alert alert-secondary py-2 mb-3 small @if(! $isToday) d-none @endif"
         role="status"
         @if(! $isToday) hidden @endif></div>

    <div id="group-summary" class="d-none flex-wrap gap-2 mb-3">
        <span class="badge text-bg-primary" id="group-summary-badge"></span>
        <span class="badge text-bg-light text-dark d-none" id="filter-summary-badge">Filter actief</span>
    </div>

    @if (! $selectedDay)
        <div class="alert alert-warning">Er is nog geen programma ingevoerd.</div>
    @else
        <div id="schedule"
             data-day-date="{{ $selectedDay->date->toDateString() }}"
             data-is-today="{{ $isToday ? '1' : '0' }}"
             data-timezone="{{ $settings->timezone }}">
            @foreach ($selectedDay->timeSlots as $slot)
                @php
                    $start = \Illuminate\Support\Str::substr($slot->starts_at, 0, 5);
                    $end = \Illuminate\Support\Str::substr($slot->ends_at, 0, 5);
                @endphp
                <section class="card mb-3 slot-card border-0 shadow-sm"
                         data-start="{{ $start }}"
                         data-end="{{ $end }}">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <span class="fw-semibold">{{ $start }} – {{ $end }}</span>
                        <span class="badge rounded-pill text-bg-warning slot-badge d-none">Nu</span>
                    </div>
                    <ul class="list-group list-group-flush">
                        @forelse ($slot->lessons as $lesson)
                            <li class="list-group-item lesson-item"
                                data-group-id="{{ $lesson->lesson_group_id ?? '' }}">
                                <div class="fw-semibold">{{ $lesson->title }}</div>
                                <div class="small text-muted mt-1">
                                    {{ $lesson->instructor?->name ?? '—' }}
                                    · {{ $lesson->dance_style->label() }}
                                    @if ($lesson->location)
                                        · {{ $lesson->location->name }}
                                    @endif
                                </div>
                                {{-- @if ($lesson->lessonGroup)
                                    <span class="badge text-bg-primary mt-2">{{ $lesson->lessonGroup->code }}</span>
                                @else
                                    <span class="badge text-bg-secondary mt-2">Iedereen</span>
                                @endif --}}
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Geen lessen in dit blok.</li>
                        @endforelse
                    </ul>
                </section>
            @endforeach
        </div>
    @endif
@endsection

@push('scripts')
<script>
(function () {
    const apiBase = '{{ url('/api') }}';
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const daySelect = document.getElementById('day');
    const groupSelect = document.getElementById('lesson-group');
    const filterMine = document.getElementById('filter-mine');
    const clockEl = document.getElementById('live-clock');
    const dayStatus = document.getElementById('day-status');
    const schedule = document.getElementById('schedule');
    const groupSummary = document.getElementById('group-summary');
    const groupSummaryBadge = document.getElementById('group-summary-badge');
    const filterSummaryBadge = document.getElementById('filter-summary-badge');
    const menuOffcanvas = document.getElementById('tsm-menu');

    function deviceId() {
        let id = localStorage.getItem('tsm_device_uuid');
        if (!id) {
            id = crypto.randomUUID();
            localStorage.setItem('tsm_device_uuid', id);
        }
        return id;
    }

    async function registerDevice() {
        await fetch(`${apiBase}/devices`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({ uuid: deviceId() }),
        });
    }

    async function syncGroupToServer(groupId) {
        await fetch(`${apiBase}/devices/${deviceId()}/group`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({
                lesson_group_id: groupId ? Number(groupId) : null,
            }),
        });
    }

    function updateGroupSummary() {
        const groupId = groupSelect?.value || '';
        const onlyMine = filterMine?.checked;
        const label = groupSelect?.selectedOptions?.[0]?.text?.trim() || '';

        if (groupId) {
            groupSummary?.classList.remove('d-none');
            groupSummary?.classList.add('d-flex');
            if (groupSummaryBadge) groupSummaryBadge.textContent = 'Jouw groep: ' + label;
        } else {
            groupSummary?.classList.add('d-none');
            groupSummary?.classList.remove('d-flex');
            if (groupSummaryBadge) groupSummaryBadge.textContent = '';
        }

        if (filterSummaryBadge) {
            filterSummaryBadge.classList.toggle('d-none', !(onlyMine && groupId));
        }
    }

    function applyGroupFilter() {
        const groupId = groupSelect?.value || '';
        const onlyMine = filterMine?.checked;
        document.querySelectorAll('.lesson-item').forEach((el) => {
            const lessonGroup = el.dataset.groupId || '';
            let show = true;
            if (onlyMine && groupId) {
                show = !lessonGroup || lessonGroup === groupId;
            }
            el.classList.toggle('d-none', !show);
            el.classList.toggle('lesson-mine', groupId && lessonGroup === groupId);
        });
        updateGroupSummary();
    }

    daySelect?.addEventListener('change', () => {
        document.getElementById('day-form')?.submit();
    });

    const savedGroup = localStorage.getItem('tsm_lesson_group_id');
    const savedFilter = localStorage.getItem('tsm_filter_mine') === '1';
    if (savedGroup && groupSelect) groupSelect.value = savedGroup;
    if (filterMine) filterMine.checked = savedFilter;

    groupSelect?.addEventListener('change', () => {
        localStorage.setItem('tsm_lesson_group_id', groupSelect.value);
        syncGroupToServer(groupSelect.value);
        applyGroupFilter();
    });

    filterMine?.addEventListener('change', () => {
        localStorage.setItem('tsm_filter_mine', filterMine.checked ? '1' : '0');
        applyGroupFilter();
    });

    applyGroupFilter();
    registerDevice().then(() => {
        const saved = localStorage.getItem('tsm_lesson_group_id');
        if (saved) syncGroupToServer(saved);
    });

    document.querySelectorAll('#tsm-menu a, #tsm-menu button[type="submit"]').forEach((el) => {
        el.addEventListener('click', () => {
            const instance = bootstrap.Offcanvas.getInstance(menuOffcanvas);
            instance?.hide();
        });
    });

    function parseTimeToMinutes(hhmm) {
        const [h, m] = hhmm.split(':').map(Number);
        return h * 60 + m;
    }

    function tickSchedule() {
        const now = new Date();
        const formatted = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
        if (clockEl) clockEl.textContent = formatted;

        if (!schedule || schedule.dataset.isToday !== '1') {
            if (dayStatus) {
                dayStatus.textContent = '';
                dayStatus.classList.add('d-none');
                dayStatus.setAttribute('hidden', 'hidden');
            }
            document.querySelectorAll('.slot-card').forEach((card) => {
                card.classList.remove('slot-now', 'slot-past');
                card.querySelector('.slot-badge')?.classList.add('d-none');
            });
            return;
        }

        if (dayStatus) {
            dayStatus.classList.remove('d-none');
            dayStatus.removeAttribute('hidden');
        }

        const minutes = now.getHours() * 60 + now.getMinutes();
        let current = false;
        const firstStart = document.querySelector('.slot-card')?.dataset.start || '23:59';

        document.querySelectorAll('.slot-card').forEach((card) => {
            const start = parseTimeToMinutes(card.dataset.start);
            const end = parseTimeToMinutes(card.dataset.end);
            const isNow = minutes >= start && minutes < end;
            const isPast = minutes >= end;
            card.classList.toggle('slot-now', isNow);
            card.classList.toggle('slot-past', isPast);
            card.querySelector('.slot-badge')?.classList.toggle('d-none', !isNow);
            if (isNow) current = true;
        });

        if (current) {
            dayStatus.textContent = 'Je zit midden in het programma.';
        } else if (minutes < parseTimeToMinutes(firstStart)) {
            dayStatus.textContent = 'Het programma start nog.';
        } else {
            dayStatus.textContent = 'Het programma is voorbij voor vandaag.';
        }
    }

    tickSchedule();
    setInterval(tickSchedule, 15000);

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        const raw = window.atob(base64);
        const output = new Uint8Array(raw.length);
        for (let i = 0; i < raw.length; i++) output[i] = raw.charCodeAt(i);
        return output;
    }

    async function initPush() {
        const statusEl = document.getElementById('push-status');
        const enableBtn = document.getElementById('push-enable');
        const disableBtn = document.getElementById('push-disable');

        if (!('Notification' in window) || !('PushManager' in window) || !('serviceWorker' in navigator)) {
            if (statusEl) statusEl.textContent = 'Meldingen worden niet ondersteund in deze browser.';
            return;
        }

        let config;
        try {
            const res = await fetch(`${apiBase}/push/config`, { headers: { Accept: 'application/json' } });
            config = await res.json();
        } catch {
            if (statusEl) statusEl.textContent = 'Kon push-instellingen niet laden.';
            return;
        }

        if (!config.enabled || !config.public_key) {
            if (statusEl) statusEl.textContent = 'Meldingen zijn nog niet geactiveerd door de organisatie.';
            return;
        }

        const reg = await navigator.serviceWorker.ready;

        async function updateUi() {
            const permission = Notification.permission;
            const sub = await reg.pushManager.getSubscription();
            if (permission === 'granted' && sub) {
                statusEl.textContent = 'Je ontvangt meldingen van het evenement.';
                enableBtn.hidden = true;
                disableBtn.hidden = false;
            } else if (permission === 'denied') {
                statusEl.textContent = 'Meldingen zijn geblokkeerd. Pas dit aan in je browserinstellingen.';
                enableBtn.hidden = true;
                disableBtn.hidden = true;
            } else {
                statusEl.textContent = 'Ontvang o.a. een goedemorgen en belangrijke updates.';
                enableBtn.hidden = false;
                disableBtn.hidden = true;
            }
        }

        await updateUi();

        enableBtn?.addEventListener('click', async () => {
            enableBtn.disabled = true;
            try {
                await registerDevice();
                const perm = await Notification.requestPermission();
                if (perm !== 'granted') {
                    statusEl.textContent = 'Geen toestemming voor meldingen.';
                    enableBtn.disabled = false;
                    return;
                }
                const subscription = await reg.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array(config.public_key),
                });
                const json = subscription.toJSON();
                await fetch(`${apiBase}/push/subscribe`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({
                        uuid: deviceId(),
                        endpoint: json.endpoint,
                        public_key: json.keys?.p256dh,
                        auth_token: json.keys?.auth,
                        content_encoding: 'aesgcm',
                    }),
                });
                location.reload();
            } catch {
                statusEl.textContent = 'Inschakelen mislukt. Probeer opnieuw.';
                enableBtn.disabled = false;
            }
        });

        disableBtn?.addEventListener('click', async () => {
            const sub = await reg.pushManager.getSubscription();
            if (!sub) return;
            const endpoint = sub.endpoint;
            await sub.unsubscribe();
            await fetch(`${apiBase}/push/subscribe`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ uuid: deviceId(), endpoint }),
            });
            location.reload();
        });
    }

    initPush();
})();
</script>
@endpush