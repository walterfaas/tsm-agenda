<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.favicon')
    <title>@yield('title', 'Admin') — TSM Agenda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .admin-app-bar {
            padding-top: env(safe-area-inset-top);
        }

        .admin-offcanvas { --bs-offcanvas-width: min(20rem, 88vw); }

        .admin-main {
            max-width: 48rem;
            margin-left: auto;
            margin-right: auto;
            padding-left: max(0.75rem, env(safe-area-inset-left));
            padding-right: max(0.75rem, env(safe-area-inset-right));
        }

        @media (min-width: 992px) {
            .admin-main { max-width: none; }
        }

        .admin-offcanvas .nav-link,
        .admin-offcanvas .btn {
            min-height: 2.75rem;
            display: flex;
            align-items: center;
        }

        [id^="time-slot-"] {
            scroll-margin-top: 4.5rem;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark admin-app-bar mb-3">
        <div class="container-fluid px-2">
            <div class="d-flex align-items-center w-100 gap-2">
                <button type="button" class="btn btn-link text-white p-0 d-lg-none d-flex align-items-center justify-content-center"
                        style="width: 2.75rem; height: 2.75rem;"
                        data-bs-toggle="offcanvas" data-bs-target="#admin-menu" aria-controls="admin-menu" aria-label="Menu">
                    <i class="bi bi-list fs-3"></i>
                </button>
                <a class="navbar-brand mb-0 h1 fs-5" href="{{ route('admin.dashboard') }}">TSM Admin</a>
                <div class="d-none d-lg-flex ms-auto align-items-center gap-1">
                    <a class="nav-link text-white" href="{{ route('admin.days.index') }}">Dagen</a>
                    <a class="nav-link text-white" href="{{ route('admin.lesson-groups.index') }}">Lesgroepen</a>
                    <a class="nav-link text-white" href="{{ route('admin.instructors.index') }}">Docenten</a>
                    <a class="nav-link text-white" href="{{ route('admin.locations.index') }}">Locaties</a>
                    <a class="nav-link text-white" href="{{ route('agenda.index') }}">PWA</a>
                    <a class="nav-link text-white" href="{{ route('admin.notifications.index') }}">Meldingen</a>
                    <a class="nav-link text-white" href="{{ route('admin.settings.edit') }}">Instellingen</a>
                    <form method="POST" action="{{ route('logout') }}" class="ms-2">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">Uitloggen</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start admin-offcanvas d-lg-none" tabindex="-1" id="admin-menu" aria-labelledby="admin-menu-label">
        <div class="offcanvas-header border-bottom">
            <h2 class="offcanvas-title h5" id="admin-menu-label">Menu</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Sluiten"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column gap-1">
            <a class="nav-link rounded px-3" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
            <a class="nav-link rounded px-3" href="{{ route('admin.days.index') }}"><i class="bi bi-calendar3 me-2"></i>Dagen</a>
            <a class="nav-link rounded px-3" href="{{ route('admin.lesson-groups.index') }}"><i class="bi bi-people me-2"></i>Lesgroepen</a>
            <a class="nav-link rounded px-3" href="{{ route('admin.instructors.index') }}"><i class="bi bi-person-badge me-2"></i>Docenten</a>
            <a class="nav-link rounded px-3" href="{{ route('admin.locations.index') }}"><i class="bi bi-geo-alt me-2"></i>Locaties</a>
            <a class="nav-link rounded px-3" href="{{ route('agenda.index') }}"><i class="bi bi-phone me-2"></i>Publieke agenda</a>
            <a class="nav-link rounded px-3" href="{{ route('admin.notifications.index') }}"><i class="bi bi-bell me-2"></i>Meldingen</a>
            <a class="nav-link rounded px-3" href="{{ route('admin.settings.edit') }}"><i class="bi bi-gear me-2"></i>Instellingen</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-3 border-top">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100">Uitloggen</button>
            </form>
        </div>
    </div>

    <main class="admin-main container-fluid pb-5">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    <script>
        document.querySelectorAll('#admin-menu a').forEach((link) => {
            link.addEventListener('click', () => {
                const el = document.getElementById('admin-menu');
                bootstrap.Offcanvas.getInstance(el)?.hide();
            });
        });
    </script>
</body>
</html>