<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Sportia' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Sora:wght@500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/game-theme.css') }}">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/js/app.js'])
    @endif
</head>

<body class="page-shell">
    <div class="app-backdrop" aria-hidden="true">
        <div class="glow-blob blob-1"></div>
        <div class="glow-blob blob-2"></div>
        <div class="glow-blob blob-3"></div>
        <div class="noise-overlay"></div>
    </div>

    <nav class="navbar navbar-expand-lg glass-nav sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold font-display d-flex align-items-center gap-3" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-controller"></i></span>
                <span>
                    <span class="d-block text-white">Sportia</span>
                    <span class="small text-secondary fw-normal">Play. Compete. Climb.</span>
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    @auth
                        <a class="nav-link {{ request()->routeIs('games.*') ? 'active' : '' }}"
                            href="{{ route('games.index') }}">Games</a>
                        <a class="nav-link {{ request()->routeIs('leaderboards.*') ? 'active' : '' }}"
                            href="{{ route('leaderboards.index') }}">Leaderboards</a>
                        <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}"
                            href="{{ route('profile') }}">
                            @include('partials.avatar', [
                                'user' => auth()->user(),
                                'size' => 32,
                                'showName' => true,
                                'nameClass' => 'small fw-semibold',
                                'wrapperClass' => 'flex-nowrap',
                            ])
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="ms-lg-2">
                            @csrf
                            <button class="btn btn-sm btn-ghost-neon clay-button">Logout</button>
                        </form>
                    @else
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                            href="{{ route('login') }}">Login</a>
                        <a class="btn btn-sm btn-neon clay-button is-accent ms-lg-2" href="{{ route('register') }}">Create
                            Account</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="py-5">
        <div class="container page-container page-enter">
            @include('partials.flash')
            @include('partials.google-banner-slot', [
                'slotId' => 'page-top-banner',
                'title' => 'Top page banner',
                'copy' => 'Reserved banner space for a responsive Google display ad.',
            ])
            <div class="mt-3"></div>
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @if (!file_exists(public_path('build/manifest.json')) && !file_exists(public_path('hot')))
        <script src="{{ asset('js/app.js') }}"></script>
    @endif
    @stack('scripts')
</body>

</html>
