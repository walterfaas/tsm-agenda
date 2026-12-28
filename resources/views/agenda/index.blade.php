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
                <option value="{{ $group->id }}" data-name="{{ $group->name }}">{{ $group->name }}</option>
            @endforeach
        </select>
        <div class="form-check form-switch d-flex align-items-center gap-2">
            <input class="form-check-input flex-shrink-0 mt-0" type="checkbox" id="filter-mine" role="switch">
            <label class="form-check-label mb-0" for="filter-mine">Alleen mijn groep + algemeen</label>
        </div>
    </section>

    <section>
        <h3 class="h6 text-uppercase text-muted mb-2">Meldingen</h3>
        <p id="push-status" class="small text-muted mb-2">Controleren…</p>
        <button type="button" id="push-enable" class="btn tsm-btn-green w-100 mb-2" hidden>Meldingen inschakelen</button>
        <button type="button" id="push-disable" class="btn btn-outline-secondary w-100" hidden>Meldingen uitschakelen</button>
    </section>
@endsection

@push('menu-footer')
    <section class="mt-auto pt-2">
        <div class="d-grid gap-2">
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="btn tsm-btn-green">Organisatie (admin)</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-secondary">Inloggen organisatie</a>
            @endauth
        </div>
    </section>
@endpush

@push('styles')
    <style>
        .agenda-swipe-viewport {
            --agenda-slide-gap: 0.75rem;
            --agenda-shadow-inset: 4px;
            margin-inline: calc(-1 * var(--agenda-shadow-inset));
            padding-inline: var(--agenda-shadow-inset);
            padding-bottom: 0.65rem;
            overflow-x: hidden;
            overflow-y: hidden;
            touch-action: pan-y pinch-zoom;
            transition: height 0.28s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-sizing: border-box;
        }

        .agenda-swipe-track {
            display: flex;
            align-items: flex-start;
            gap: var(--agenda-slide-gap);
            will-change: transform;
        }

        .agenda-swipe-track.agenda-swipe-animating {
            transition: transform 0.28s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .agenda-day-panel {
            flex: 0 0 100%;
            align-self: flex-start;
            width: 100%;
            min-width: 0;
            padding-inline: 1px;
            padding-bottom: 2px;
        }

        .agenda-day-panel .slot-card {
            overflow: visible;
        }

        @media (prefers-reduced-motion: reduce) {
            .agenda-swipe-track.agenda-swipe-animating,
            .agenda-swipe-viewport {
                transition-duration: 0.01ms;
            }
        }
    </style>
@endpush

@section('content')
    <div id="group-summary" class="d-none flex-wrap align-items-center gap-2 mb-3">
        <span class="badge" id="group-summary-badge"></span>
        <button type="button"
                class="badge border-0 d-none d-inline-flex align-items-center gap-1"
                id="group-summary-clear"
                aria-label="Toon alle groepen">
            <i class="bi bi-hand-index-thumb lesson-group-label-icon" aria-hidden="true"></i>
            <span>Alle groepen</span>
        </button>
        <span class="badge text-bg-light text-dark d-none" id="filter-summary-badge">Filter actief</span>
    </div>

    @if ($days->isEmpty())
        <div class="alert alert-warning">Er is nog geen programma ingevoerd.</div>
    @else
        @if ($days->count() > 1)
            <nav id="day-nav" class="d-flex gap-2 mb-3" aria-label="Dag wisselen">
                <button type="button" id="day-nav-prev" class="btn btn-sm flex-grow-1 min-w-0 text-truncate">
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    <span class="ms-1" id="day-nav-prev-label">Vorige dag</span>
                </button>
                <button type="button" id="day-nav-next" class="btn btn-sm flex-grow-1 min-w-0 text-truncate">
                    <span class="me-1" id="day-nav-next-label">Volgende dag</span>
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                </button>
            </nav>
        @endif

        <div id="agenda-swipe-viewport"
             class="agenda-swipe-viewport"
             data-swipe-enabled="{{ $days->count() > 1 ? '1' : '0' }}"
             data-initial-index="{{ $selectedDayIndex }}">
            <div id="agenda-swipe-track" class="agenda-swipe-track">
                @foreach ($days as $dayIndex => $day)
                    @include('agenda.partials.day-panel', [
                        'day' => $day,
                        'dayIndex' => $dayIndex,
                        'settings' => $settings,
                        'serverNow' => $serverNow,
                    ])
                @endforeach
            </div>
        </div>
    @endif

    <script type="application/json" id="agenda-days-meta">@json($daysMeta)</script>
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
    const headerContextEl = document.getElementById('header-context');
    const groupSummary = document.getElementById('group-summary');
    const viewport = document.getElementById('agenda-swipe-viewport');
    const track = document.getElementById('agenda-swipe-track');
    const dayNavPrev = document.getElementById('day-nav-prev');
    const dayNavNext = document.getElementById('day-nav-next');
    const dayNavPrevLabel = document.getElementById('day-nav-prev-label');
    const dayNavNextLabel = document.getElementById('day-nav-next-label');
    const daysMetaEl = document.getElementById('agenda-days-meta');
    const daysMeta = daysMetaEl ? JSON.parse(daysMetaEl.textContent) : [];
    let currentDayIndex = viewport ? Number(viewport.dataset.initialIndex || 0) : 0;
    const groupSummaryBadge = document.getElementById('group-summary-badge');
    const groupSummaryClear = document.getElementById('group-summary-clear');
    const filterSummaryBadge = document.getElementById('filter-summary-badge');
    const menuOffcanvas = document.getElementById('tsm-menu');

    function initInstructorTooltips(root) {
        if (typeof bootstrap === 'undefined' || !bootstrap.Tooltip) {
            return;
        }
        (root || document).querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
            bootstrap.Tooltip.getOrCreateInstance(el, {
                trigger: 'hover focus click',
            });
        });
    }

    initInstructorTooltips();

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
        const selectedGroup = groupSelect?.selectedOptions?.[0];
        const groupName = selectedGroup?.dataset?.name
            || selectedGroup?.text?.replace(/\s*\([^)]*\)\s*$/, '').trim()
            || '';

        if (groupId) {
            groupSummary?.classList.remove('d-none');
            groupSummary?.classList.add('d-flex');
            if (groupSummaryBadge) groupSummaryBadge.textContent = 'Jouw groep: ' + groupName;
            groupSummaryClear?.classList.remove('d-none');
        } else {
            groupSummary?.classList.add('d-none');
            groupSummary?.classList.remove('d-flex');
            if (groupSummaryBadge) groupSummaryBadge.textContent = '';
            groupSummaryClear?.classList.add('d-none');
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
        updateLessonGroupLabels();
        requestAnimationFrame(() => {
            syncAgendaViewportHeight();
            observeActivePanelHeight();
        });
    }

    function updateLessonGroupLabels() {
        const show = !(groupSelect?.value || '');
        document.querySelectorAll('.lesson-group-label').forEach((el) => {
            el.classList.toggle('d-none', !show);
        });
    }

    function getActivePanel() {
        return document.querySelector(`.agenda-day-panel[data-day-index="${currentDayIndex}"]`);
    }

    let activePanelHeightObserver = null;

    function syncAgendaViewportHeight() {
        if (!viewport) {
            return;
        }
        const panel = getActivePanel();
        if (!panel) {
            viewport.style.height = '';
            if (track) {
                track.style.height = '';
            }

            return;
        }
        const height = Math.ceil(panel.getBoundingClientRect().height);
        viewport.style.height = `${height}px`;
        if (track) {
            track.style.height = `${height}px`;
        }
    }

    function observeActivePanelHeight() {
        activePanelHeightObserver?.disconnect();
        const panel = getActivePanel();
        if (!panel) {
            return;
        }
        activePanelHeightObserver = new ResizeObserver(() => {
            syncAgendaViewportHeight();
        });
        activePanelHeightObserver.observe(panel);
    }

    function updateDayChrome() {
        const current = daysMeta[currentDayIndex];
        if (!current) {
            return;
        }

        if (headerContextEl) {
            headerContextEl.textContent = current.header;
        }
        if (daySelect) {
            daySelect.value = String(current.id);
        }

        const prev = daysMeta[currentDayIndex - 1];
        const next = daysMeta[currentDayIndex + 1];

        if (dayNavPrev) {
            dayNavPrev.disabled = !prev;
            if (dayNavPrevLabel) {
                dayNavPrevLabel.textContent = prev ? prev.label : 'Vorige dag';
            }
        }
        if (dayNavNext) {
            dayNavNext.disabled = !next;
            if (dayNavNextLabel) {
                dayNavNextLabel.textContent = next ? next.label : 'Volgende dag';
            }
        }

        const url = new URL(window.location.href);
        url.searchParams.set('day', String(current.id));
        history.replaceState({ dayIndex: currentDayIndex }, '', url);
    }

    daySelect?.addEventListener('change', () => {
        const index = daysMeta.findIndex((day) => String(day.id) === String(daySelect.value));
        if (index >= 0) {
            goToDayIndex(index, { animate: false });
        }
    });

    const savedGroup = localStorage.getItem('tsm_lesson_group_id');
    const savedFilter = localStorage.getItem('tsm_filter_mine') === '1';
    if (savedGroup && groupSelect) groupSelect.value = savedGroup;
    if (filterMine) filterMine.checked = savedFilter;

    function setLessonGroup(groupId) {
        if (!groupSelect) {
            return;
        }
        groupSelect.value = groupId ? String(groupId) : '';
        localStorage.setItem('tsm_lesson_group_id', groupSelect.value);
        syncGroupToServer(groupSelect.value);
        applyGroupFilter();
    }

    groupSelect?.addEventListener('change', () => {
        setLessonGroup(groupSelect.value);
    });

    groupSummaryClear?.addEventListener('click', () => {
        setLessonGroup('');
    });

    document.addEventListener('click', (event) => {
        const pick = event.target.closest('.lesson-group-label[data-pick-group-id]');
        if (!pick || pick.classList.contains('d-none')) {
            return;
        }
        setLessonGroup(pick.dataset.pickGroupId || '');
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

        document.querySelectorAll('.agenda-day-panel').forEach((panel) => {
            const panelStatus = panel.querySelector('.day-status');
            const isActive = Number(panel.dataset.dayIndex) === currentDayIndex;
            const isToday = panel.dataset.isToday === '1';

            if (!isToday) {
                panelStatus?.classList.add('d-none');
                panelStatus?.setAttribute('hidden', 'hidden');
                panelStatus && (panelStatus.textContent = '');
            }

            panel.querySelectorAll('.slot-card').forEach((card) => {
                if (!isActive || !isToday) {
                    card.classList.remove('slot-now', 'slot-past');
                    card.querySelector('.slot-badge')?.classList.add('d-none');

                    return;
                }

                const minutes = now.getHours() * 60 + now.getMinutes();
                const start = parseTimeToMinutes(card.dataset.start);
                const end = parseTimeToMinutes(card.dataset.end);
                const isNow = minutes >= start && minutes < end;
                const isPast = minutes >= end;
                card.classList.toggle('slot-now', isNow);
                card.classList.toggle('slot-past', isPast);
                card.querySelector('.slot-badge')?.classList.toggle('d-none', !isNow);
            });
        });

        const panel = getActivePanel();
        const dayStatus = panel?.querySelector('.day-status');
        if (!panel || panel.dataset.isToday !== '1' || !dayStatus) {
            return;
        }

        dayStatus.classList.remove('d-none');
        dayStatus.removeAttribute('hidden');

        const minutes = now.getHours() * 60 + now.getMinutes();
        let current = false;
        const firstStart = panel.querySelector('.slot-card')?.dataset.start || '23:59';

        panel.querySelectorAll('.slot-card').forEach((card) => {
            const start = parseTimeToMinutes(card.dataset.start);
            const end = parseTimeToMinutes(card.dataset.end);
            if (minutes >= start && minutes < end) {
                current = true;
            }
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
                statusEl.textContent = 'Ontvang belangrijke updates.';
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

    function getSlideStep() {
        const panel = track?.querySelector('.agenda-day-panel');
        const styles = track ? getComputedStyle(track) : null;
        const gap = styles
            ? parseFloat(styles.columnGap) || parseFloat(styles.gap) || 0
            : 0;

        return (panel?.offsetWidth || viewport?.clientWidth || 0) + gap;
    }

    function trackOffsetForIndex(index) {
        return -(index * getSlideStep());
    }

    function setTrackPosition(pixels, animate) {
        if (!track) {
            return;
        }
        track.classList.toggle('agenda-swipe-animating', Boolean(animate));
        track.style.transform = `translate3d(${pixels}px, 0, 0)`;
        if (!animate) {
            track.classList.remove('agenda-swipe-animating');
        }
    }

    function goToDayIndex(index, options = {}) {
        if (!viewport || !track || index < 0 || index >= daysMeta.length) {
            return;
        }

        const animate = options.animate !== false;
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        currentDayIndex = index;
        setTrackPosition(trackOffsetForIndex(index), animate && !reduceMotion);
        updateDayChrome();
        applyGroupFilter();
        tickSchedule();
        requestAnimationFrame(() => {
            syncAgendaViewportHeight();
            observeActivePanelHeight();
        });
    }

    function initDaySwipe() {
        if (!viewport || !track || viewport.dataset.swipeEnabled !== '1') {
            setTrackPosition(trackOffsetForIndex(currentDayIndex), false);
            updateDayChrome();
            requestAnimationFrame(() => {
                syncAgendaViewportHeight();
                observeActivePanelHeight();
            });

            return;
        }

        const threshold = 72;
        const edgeResistance = 0.28;
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        let startX = 0;
        let startY = 0;
        let dragging = false;
        let axis = null;
        let dragDelta = 0;

        setTrackPosition(trackOffsetForIndex(currentDayIndex), false);
        updateDayChrome();
        requestAnimationFrame(() => {
            syncAgendaViewportHeight();
            observeActivePanelHeight();
        });

        dayNavPrev?.addEventListener('click', () => goToDayIndex(currentDayIndex - 1));
        dayNavNext?.addEventListener('click', () => goToDayIndex(currentDayIndex + 1));

        window.addEventListener('resize', () => {
            setTrackPosition(trackOffsetForIndex(currentDayIndex), false);
            syncAgendaViewportHeight();
            observeActivePanelHeight();
        });

        function withResistance(dx) {
            if (dx > 0 && currentDayIndex === 0) {
                return dx * edgeResistance;
            }
            if (dx < 0 && currentDayIndex >= daysMeta.length - 1) {
                return dx * edgeResistance;
            }

            return dx;
        }

        viewport.addEventListener('touchstart', (event) => {
            if (event.touches.length !== 1) {
                return;
            }
            dragging = true;
            axis = null;
            startX = event.touches[0].clientX;
            startY = event.touches[0].clientY;
            dragDelta = 0;
            track.classList.remove('agenda-swipe-animating');
        }, { passive: true });

        viewport.addEventListener('touchmove', (event) => {
            if (!dragging) {
                return;
            }
            const touch = event.touches[0];
            const dx = touch.clientX - startX;
            const dy = touch.clientY - startY;

            if (axis === null) {
                if (Math.abs(dx) < 10 && Math.abs(dy) < 10) {
                    return;
                }
                axis = Math.abs(dx) > Math.abs(dy) ? 'x' : 'y';
                if (axis === 'y') {
                    dragging = false;

                    return;
                }
            }
            if (axis !== 'x') {
                return;
            }

            event.preventDefault();
            dragDelta = withResistance(dx);
            setTrackPosition(trackOffsetForIndex(currentDayIndex) + dragDelta, false);
        }, { passive: false });

        function finishSwipe() {
            if (!dragging && axis !== 'x') {
                return;
            }
            dragging = false;

            if (axis !== 'x') {
                axis = null;

                return;
            }
            axis = null;

            if (dragDelta <= -threshold && currentDayIndex < daysMeta.length - 1) {
                goToDayIndex(currentDayIndex + 1, { animate: !reduceMotion });
            } else if (dragDelta >= threshold && currentDayIndex > 0) {
                goToDayIndex(currentDayIndex - 1, { animate: !reduceMotion });
            } else {
                setTrackPosition(trackOffsetForIndex(currentDayIndex), !reduceMotion);
            }
            dragDelta = 0;
        }

        viewport.addEventListener('touchend', finishSwipe, { passive: true });
        viewport.addEventListener('touchcancel', () => {
            dragging = false;
            axis = null;
            setTrackPosition(trackOffsetForIndex(currentDayIndex), !reduceMotion);
            dragDelta = 0;
        }, { passive: true });
    }

    initDaySwipe();
})();
</script>
@endpush