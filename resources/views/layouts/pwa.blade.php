<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#5c2d91">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <title>@yield('title', $settings->event_name ?? 'TSM Agenda')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @stack('styles')
    <style>
        :root {
            --tsm-purple: #5c2d91;
            --tsm-purple-light: #7b3fb8;
        }

        body { padding-bottom: env(safe-area-inset-bottom); }

        .tsm-app-bar {
            background: linear-gradient(135deg, var(--tsm-purple), var(--tsm-purple-light));
            padding-top: env(safe-area-inset-top);
        }

        .tsm-app-bar .btn-menu {
            min-width: 2.75rem;
            min-height: 2.75rem;
        }

        .tsm-offcanvas { --bs-offcanvas-width: min(20rem, 88vw); }

        .tsm-offcanvas .form-select,
        .tsm-offcanvas .btn {
            min-height: 2.75rem;
        }

        .tsm-main {
            max-width: 36rem;
            margin-left: auto;
            margin-right: auto;
            padding-left: max(0.75rem, env(safe-area-inset-left));
            padding-right: max(0.75rem, env(safe-area-inset-right));
        }

        .slot-now {
            border-left: 4px solid #ffc107 !important;
            background-color: #fff9e6;
        }

        .slot-past { opacity: .65; }

        .lesson-mine { box-shadow: inset 0 0 0 2px var(--tsm-purple); }

        #install-banner-slot { display: none; }

        #install-banner {
            width: 100%;
            margin-bottom: 0;
        }

        .lesson-item { padding-top: 0.875rem; padding-bottom: 0.875rem; }

        .tabular-nums { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="bg-light">
    <header class="tsm-app-bar text-white sticky-top shadow-sm mb-2">
        <div class="d-flex align-items-center gap-1 px-2 py-2">
            <button type="button" class="btn btn-link text-white p-0 btn-menu d-flex align-items-center justify-content-center"
                    data-bs-toggle="offcanvas" data-bs-target="#tsm-menu" aria-controls="tsm-menu" aria-label="Menu openen">
                <i class="bi bi-list fs-3"></i>
            </button>
            <div class="flex-grow-1 min-w-0 lh-sm">
                <p class="fw-semibold text-truncate mb-0" style="font-size: 1rem;">
                    {{ $settings->event_name ?? 'TSM Agenda' }}
                </p>
                <small class="opacity-75 text-truncate d-block">@yield('header-context', 'Dagprogramma')</small>
            </div>
            <div class="text-end ps-1">
                <div class="small opacity-75">Nu</div>
                <strong id="live-clock" class="fs-5 lh-1 tabular-nums">@yield('initial-clock', '--:--')</strong>
            </div>
        </div>
    </header>

    <div class="offcanvas offcanvas-start tsm-offcanvas" tabindex="-1" id="tsm-menu" aria-labelledby="tsm-menu-label">
        <div class="offcanvas-header border-bottom">
            <h2 class="offcanvas-title h5 mb-0" id="tsm-menu-label">Menu</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Sluiten"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column gap-4">
            @hasSection('menu')
                @yield('menu')
            @else
                @stack('menu')
            @endif
        </div>
    </div>

    <div id="install-banner-slot" class="tsm-main mb-2">
        <label id="install-banner" class="alert alert-primary d-flex flex-column gap-2 py-2 small" role="alert">
            <span><i class="bi bi-phone"></i> Voeg deze app toe aan je beginscherm.</span>
            <span class="d-flex gap-1">
                <button type="button" class="btn btn-sm btn-primary flex-grow-1" id="install-btn">Installeren</button>
                <button type="button" class="btn btn-sm btn-outline-primary" id="install-dismiss">Sluiten</button>
            </span>
        </label>
    </div>

    <main class="tsm-main pb-5">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(() => {});
        }

        (function () {
            const bannerSlot = document.getElementById('install-banner-slot');
            const banner = document.getElementById('install-banner');
            const installBtn = document.getElementById('install-btn');
            const dismissBtn = document.getElementById('install-dismiss');
            let deferredPrompt = null;

            function showBanner() {
                if (bannerSlot) bannerSlot.style.display = 'block';
            }

            function hideBanner() {
                if (bannerSlot) bannerSlot.style.display = 'none';
            }

            if (localStorage.getItem('tsm_install_dismissed') === '1') {
                return;
            }

            const isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);
            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone;

            if (isIos && !isStandalone) {
                showBanner();
                banner.querySelector('span').textContent = 'Op iPhone: Deel → Zet op beginscherm.';
                if (installBtn) installBtn.style.display = 'none';
            }

            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                deferredPrompt = e;
                showBanner();
            });

            installBtn?.addEventListener('click', async () => {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                await deferredPrompt.userChoice;
                deferredPrompt = null;
                hideBanner();
            });

            dismissBtn?.addEventListener('click', () => {
                localStorage.setItem('tsm_install_dismissed', '1');
                hideBanner();
            });
        })();
    </script>
</body>
</html>