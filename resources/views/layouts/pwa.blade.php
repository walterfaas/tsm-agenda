<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#deb346">
    <meta name="theme-color" content="#000000" media="(display-mode: standalone)">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.favicon')
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <title>@yield('title', $settings->event_name ?? 'TSM Agenda')</title>
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    @stack('styles')
    <style>
        :root {
            --tsm-gold: #deb346;
            --tsm-gold-dark: #c9a02f;
            --tsm-purple: #5c2d91;
            --tsm-purple-light: #7b3fb8;
        }

        html {
            background-color: var(--tsm-gold);
        }

        body.tsm-body {
            background-color: var(--tsm-gold);
            padding-bottom: env(safe-area-inset-bottom, 0px);
            min-height: 100%;
            min-height: 100dvh;
        }

        .tsm-app-bar {
            background: #000;
            color: #fff;
            padding-top: env(safe-area-inset-top, 0px);
            padding-left: env(safe-area-inset-left, 0px);
            padding-right: env(safe-area-inset-right, 0px);
        }

        .tsm-header-logo {
            width: 2.75rem;
            height: 2.75rem;
            flex-shrink: 0;
            border-radius: 0.5rem;
            object-fit: cover;
        }

        .tsm-btn-icon {
            min-width: 2.75rem;
            min-height: 2.75rem;
            padding: 0;
            color: #fff;
            background-color: #2a6267;
            border: none;
            border-radius: 0;
            text-decoration: none;
            box-shadow: none;
        }

        .tsm-btn-icon:hover,
        .tsm-btn-icon:focus-visible {
            color: #fff;
            background-color: #24565a;
        }

        .tsm-offcanvas {
            --bs-offcanvas-width: min(20rem, 88vw);
            --bs-offcanvas-bg: var(--tsm-gold);
            top: env(safe-area-inset-top, 0px) !important;
            right: env(safe-area-inset-right, 0px) !important;
            bottom: env(safe-area-inset-bottom, 0px) !important;
            height: auto !important;
            max-height: none;
        }

        .tsm-offcanvas .offcanvas-header {
            background: #000;
            color: #fff;
            border-bottom: none;
            gap: 0.5rem;
            padding-top: 0.75rem;
        }

        .tsm-offcanvas .offcanvas-title {
            color: #fff;
        }

        .tsm-offcanvas .offcanvas-body {
            background-color: var(--tsm-gold);
        }

        .tsm-offcanvas .form-select,
        .tsm-offcanvas .btn {
            min-height: 2.75rem;
        }

        .tsm-offcanvas .form-switch .form-check-input {
            min-height: 1.5rem;
            width: 2.75rem;
        }

        .tsm-offcanvas .form-switch .form-check-input:checked {
            background-color: #2a6267;
            border-color: #2a6267;
        }

        .tsm-offcanvas .form-switch .form-check-input:focus {
            border-color: #3d7a80;
            box-shadow: 0 0 0 0.25rem rgba(42, 98, 103, 0.35);
        }

        .tsm-main {
            max-width: 36rem;
            margin-left: auto;
            margin-right: auto;
            padding-left: max(0.75rem, env(safe-area-inset-left));
            padding-right: max(0.75rem, env(safe-area-inset-right));
        }

        .slot-card {
            background-color: rgba(255, 255, 255, 0.6) !important;
            overflow: visible;
        }

        .slot-card .card-header {
            background-color: #2a6267 !important;
            color: #fff;
            border-bottom: none;
        }

        .slot-card .list-group {
            overflow: visible;
        }

        .slot-card .list-group-item {
            background-color: transparent;
            --bs-list-group-border-color: #2a6267;
            border-color: #2a6267;
        }

        .day-status.alert {
            background-color: rgba(255, 255, 255, 0.6) !important;
            border: none;
            color: #212529;
        }

        .slot-now {
            border-left: 4px solid #000 !important;
            background-color: rgba(255, 255, 255, 0.82) !important;
        }

        .slot-past { opacity: .72; }

        .slot-card .list-group-item.lesson-mine {
            position: relative;
            z-index: 2;
            background-color: #7f779e !important;
            color: #fff;
            -webkit-box-shadow: 0 0 6px 0 rgba(0, 0, 0, 0.6);
            box-shadow: 0 0 6px 0 rgba(0, 0, 0, 0.6);
        }

        .slot-card .list-group-item.lesson-mine .text-muted {
            color: rgba(255, 255, 255, 0.88) !important;
        }

        #install-banner-slot { display: none; }

        #install-banner {
            width: 100%;
            margin-bottom: 0;
        }

        .lesson-item { padding-top: 0.875rem; padding-bottom: 0.875rem; }

        .instructor-avatars .instructor-avatar {
            border: 2px solid rgba(42, 98, 103, 0.35);
            box-sizing: border-box;
        }

        .instructor-avatars .instructor-avatar + .instructor-avatar {
            margin-left: -0.4rem;
        }

        .slot-card .list-group-item.lesson-mine .instructor-avatars .instructor-avatar {
            border-color: rgba(255, 255, 255, 0.9);
        }

        .tabular-nums { font-variant-numeric: tabular-nums; }

        #group-summary-badge {
            background-color: #7f779e;
            color: #fff;
        }

        #group-summary-clear {
            background-color: rgba(255, 255, 255, 0.65);
            color: #1a1a1a;
            font-weight: 500;
            cursor: pointer;
        }

        #group-summary-clear:hover,
        #group-summary-clear:focus-visible {
            background-color: rgba(255, 255, 255, 0.85);
            outline: 2px solid #2a6267;
            outline-offset: 1px;
        }

        #day-nav-prev,
        #day-nav-next {
            background-color: #2a6267;
            color: #fff;
            border: none;
            border-radius: 0;
        }

        #day-nav-prev:hover:not(:disabled),
        #day-nav-next:hover:not(:disabled),
        #day-nav-prev:focus-visible:not(:disabled),
        #day-nav-next:focus-visible:not(:disabled) {
            background-color: #24565a;
            color: #fff;
        }

        #day-nav-prev:disabled,
        #day-nav-next:disabled {
            background-color: rgba(42, 98, 103, 0.45);
            color: rgba(255, 255, 255, 0.75);
            opacity: 1;
        }

        .tsm-btn-green {
            background-color: #2a6267;
            color: #fff;
            border: none;
            border-radius: 0;
        }

        .tsm-btn-green:hover,
        .tsm-btn-green:focus-visible {
            background-color: #24565a;
            color: #fff;
        }

        .lesson-group-label {
            background-color: #2a6267;
            color: #fff;
            font-weight: 500;
            cursor: pointer;
        }

        .lesson-group-label-icon {
            font-size: 0.95em;
            opacity: 0.92;
        }

        .lesson-group-label:hover,
        .lesson-group-label:focus-visible {
            filter: brightness(1.1);
            outline: 2px solid rgba(255, 255, 255, 0.5);
            outline-offset: 1px;
        }
    </style>
</head>
<body class="tsm-body">
    <header class="tsm-app-bar sticky-top shadow-sm mb-2">
        <div class="d-flex align-items-center gap-2 px-2 py-2">
            <img src="{{ asset('favicon.svg') }}"
                 width="44"
                 height="44"
                 class="tsm-header-logo"
                 alt="{{ $settings->event_name ?? 'TSM Agenda' }}">
            <div class="flex-grow-1 min-w-0 lh-sm">
                <p class="fw-semibold text-truncate mb-0" style="font-size: 1rem;">
                    {{ $settings->event_name ?? 'TSM Agenda' }}
                </p>
                <small id="header-context" class="opacity-75 text-truncate d-block">@yield('header-context', 'Dagprogramma')</small>
            </div>
            <div class="text-end ps-1 flex-shrink-0">
                <div class="small opacity-75">Nu</div>
                <strong id="live-clock" class="fs-5 lh-1 tabular-nums">@yield('initial-clock', '--:--')</strong>
            </div>
            <button type="button" class="btn tsm-btn-icon btn-menu d-flex align-items-center justify-content-center flex-shrink-0"
                    data-bs-toggle="offcanvas" data-bs-target="#tsm-menu" aria-controls="tsm-menu" aria-label="Menu openen">
                <i class="bi bi-list fs-3"></i>
            </button>
        </div>
    </header>

    <div class="offcanvas offcanvas-end tsm-offcanvas" tabindex="-1" id="tsm-menu" aria-labelledby="tsm-menu-label">
        <div class="offcanvas-header">
            <h2 class="offcanvas-title h5 mb-0 flex-grow-1 min-w-0" id="tsm-menu-label">Instellingen</h2>
            <button type="button"
                    class="btn tsm-btn-icon d-flex align-items-center justify-content-center flex-shrink-0 ms-auto"
                    data-bs-dismiss="offcanvas"
                    aria-label="Sluiten">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>
        <div class="offcanvas-body d-flex flex-column gap-4">
            @hasSection('menu')
                @yield('menu')
            @else
                @stack('menu')
            @endif
            @include('partials.pwa-install')
            @stack('menu-footer')
        </div>
    </div>

    <div id="install-banner-slot" class="tsm-main mb-2">
        <div id="install-banner" class="alert alert-light border d-flex flex-column gap-2 py-2 small shadow-sm" role="status">
            <span id="install-banner-text" class="text-body">
                <i class="bi bi-download"></i>
                Installeer de app voor snellere toegang en betrouwbare meldingen.
            </span>
            <span class="d-flex gap-1">
                <button type="button" class="btn btn-sm tsm-btn-green flex-grow-1" id="install-banner-primary">Hoe installeren?</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="install-dismiss">Later</button>
            </span>
        </div>
    </div>

    <main class="tsm-main pb-5">
        @yield('content')
    </main>

    @include('partials.pwa-install-modal')

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}" defer></script>
    @stack('scripts')
    <script>
        if ('serviceWorker' in navigator) {
            const swUrl = '{{ asset('sw.js') }}?v=6';
            navigator.serviceWorker.register(swUrl).then((registration) => {
                registration.update();
            }).catch(() => {});
        }

        (function () {
            const bannerSlot = document.getElementById('install-banner-slot');
            const bannerPrimaryBtn = document.getElementById('install-banner-primary');
            const dismissBtn = document.getElementById('install-dismiss');
            const menuStatus = document.getElementById('tsm-pwa-install-menu-status');
            const menuInstallBtn = document.getElementById('tsm-pwa-install-now-btn');
            const menuHelpBtn = document.getElementById('tsm-pwa-install-help-btn');
            const modalEl = document.getElementById('pwa-install-modal');
            const modalNowBtn = document.getElementById('pwa-install-modal-now');
            const platformHint = document.getElementById('pwa-install-platform-hint');
            const installSection = document.getElementById('tsm-pwa-install-section');

            let deferredPrompt = null;
            let installModal = null;

            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

            function detectPlatform() {
                const ua = navigator.userAgent;
                if (/iphone|ipad|ipod/i.test(ua)) {
                    return 'ios';
                }
                if (/android/i.test(ua)) {
                    return 'android';
                }
                if (/firefox/i.test(ua)) {
                    return 'firefox';
                }
                if (/safari/i.test(ua) && !/chrome|chromium|crios|fxios|edg/i.test(ua)) {
                    return 'safari-mac';
                }
                if (/chrome|chromium|edg/i.test(ua)) {
                    return 'chromium-desktop';
                }

                return 'chromium-desktop';
            }

            const platform = detectPlatform();

            const platformPanels = {
                ios: { id: 'pwa-install-panel-ios', collapseId: 'pwa-install-ios', hint: 'Waarschijnlijk iPhone/iPad — volg de stappen onder Safari.' },
                android: { id: 'pwa-install-panel-android', collapseId: 'pwa-install-android', hint: 'Waarschijnlijk Android — volg de stappen onder Chrome.' },
                'safari-mac': { id: 'pwa-install-panel-safari-mac', collapseId: 'pwa-install-safari-mac', hint: 'Safari op Mac — voeg de app toe aan je Dock.' },
                'chromium-desktop': { id: 'pwa-install-panel-chromium', collapseId: 'pwa-install-chromium', hint: 'Chrome/Edge op laptop — via menu ⋮ als je geen icoon in de adresbalk ziet.' },
                firefox: { id: 'pwa-install-panel-firefox', collapseId: 'pwa-install-firefox', hint: 'Firefox — probeer het menu, of open in Chrome/Edge voor installatie.' },
            };

            function closeMenuOffcanvas() {
                const menuEl = document.getElementById('tsm-menu');
                if (!menuEl?.classList.contains('show') || !window.bootstrap) {
                    return;
                }
                const instance = window.bootstrap.Offcanvas.getInstance(menuEl);
                instance?.hide();
            }

            function openInstallModal() {
                if (!modalEl || !window.bootstrap) {
                    return;
                }
                if (!installModal) {
                    installModal = new window.bootstrap.Modal(modalEl);
                }
                highlightPlatformSteps();

                const menuEl = document.getElementById('tsm-menu');
                const showModal = () => installModal.show();

                if (menuEl?.classList.contains('show')) {
                    menuEl.addEventListener('hidden.bs.offcanvas', showModal, { once: true });
                    closeMenuOffcanvas();
                } else {
                    showModal();
                }
            }

            function highlightPlatformSteps() {
                const cfg = platformPanels[platform] || platformPanels['chromium-desktop'];
                if (platformHint && cfg.hint) {
                    platformHint.textContent = cfg.hint;
                    platformHint.classList.remove('d-none');
                }
                document.querySelectorAll('#pwa-install-accordion .accordion-item').forEach((item) => {
                    item.classList.remove('border', 'border-primary');
                });
                const panel = document.getElementById(cfg.id);
                if (panel) {
                    panel.classList.add('border', 'border-primary');
                }
                const collapseEl = document.getElementById(cfg.collapseId);
                if (collapseEl && window.bootstrap) {
                    window.bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false }).show();
                }
            }

            function updateOneClickInstallUi() {
                const canInstall = Boolean(deferredPrompt);
                [menuInstallBtn, modalNowBtn].forEach((btn) => {
                    if (btn) {
                        btn.hidden = !canInstall;
                    }
                });
                if (bannerPrimaryBtn && canInstall) {
                    bannerPrimaryBtn.textContent = 'Nu installeren';
                }
                if (menuStatus) {
                    menuStatus.textContent = canInstall
                        ? 'Je browser biedt een directe installatieknop aan.'
                        : 'Geen installatieknop zichtbaar? Open het stappen-overzicht hieronder.';
                }
            }

            async function triggerNativeInstall() {
                if (!deferredPrompt) {
                    openInstallModal();
                    return;
                }
                deferredPrompt.prompt();
                await deferredPrompt.userChoice;
                deferredPrompt = null;
                updateOneClickInstallUi();
                hideBanner();
            }

            function hideBanner() {
                if (bannerSlot) {
                    bannerSlot.style.display = 'none';
                }
            }

            function showBanner() {
                if (bannerSlot) {
                    bannerSlot.style.display = 'block';
                }
            }

            function setInstalledUi() {
                hideBanner();
                if (installSection) {
                    installSection.classList.add('d-none');
                }
            }

            if (isStandalone) {
                setInstalledUi();
                return;
            }

            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                deferredPrompt = e;
                updateOneClickInstallUi();
                showBanner();
            });

            if (localStorage.getItem('tsm_install_dismissed') === '1') {
                localStorage.setItem('tsm_install_banner_dismissed', '1');
            }

            if (localStorage.getItem('tsm_install_banner_dismissed') !== '1') {
                showBanner();
            }

            window.setTimeout(updateOneClickInstallUi, 400);

            bannerPrimaryBtn?.addEventListener('click', () => {
                if (deferredPrompt) {
                    triggerNativeInstall();
                } else {
                    openInstallModal();
                }
            });

            dismissBtn?.addEventListener('click', () => {
                localStorage.setItem('tsm_install_banner_dismissed', '1');
                hideBanner();
            });

            menuHelpBtn?.addEventListener('click', openInstallModal);
            menuInstallBtn?.addEventListener('click', triggerNativeInstall);
            modalNowBtn?.addEventListener('click', triggerNativeInstall);

            window.matchMedia('(display-mode: standalone)').addEventListener('change', (event) => {
                if (event.matches) {
                    setInstalledUi();
                }
            });
        })();
    </script>
</body>
</html>