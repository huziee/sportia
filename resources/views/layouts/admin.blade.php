<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Sportia Earning Panel' }}</title>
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

<body class="admin-shell">
    <div class="admin-backdrop" aria-hidden="true">
        <div class="glow-blob blob-1"></div>
        <div class="glow-blob blob-2"></div>
        <div class="glow-blob blob-4"></div>
        <div class="noise-overlay"></div>
    </div>
    <div class="d-lg-flex min-vh-100 admin-layout">
        <aside class="admin-sidebar">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="brand-mark"><i class="bi bi-command"></i></span>
                    <div>
                        <div class="fs-4 fw-bold font-display">Sportia Earnings</div>
                    </div>
                </div>
            </div>
            <nav class="nav flex-column gap-2">
                @if (auth()->user()?->is_admin)
                    <div class="mb-1 small text-uppercase text-secondary">Management</div>
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                        href="{{ route('admin.users.index') }}"><i class="bi bi-people-fill"></i> Users</a>
                    <a class="nav-link {{ request()->routeIs('admin.plans.*') ? 'active' : '' }}"
                        href="{{ route('admin.plans.index') }}"><i class="bi bi-card-checklist"></i> Manage Plans</a>
                    <a class="nav-link {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}"
                        href="{{ route('admin.subscriptions.index') }}"><i class="bi bi-credit-card-2-front-fill"></i>
                        Subscription Queue</a>
                    <a class="nav-link {{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }}"
                        href="{{ route('admin.withdrawals.index') }}"><i class="bi bi-currency-exchange"></i>
                        Withdrawal Queue</a>
                    <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
                        href="{{ route('admin.settings.edit') }}"><i class="bi bi-sliders"></i> Settings</a>
                    <a class="nav-link {{ request()->routeIs('admin.reports.earnings') ? 'active' : '' }}"
                        href="{{ route('admin.reports.earnings') }}"><i class="bi bi-graph-up-arrow"></i> Earnings
                        Logs</a>
                    <a class="nav-link {{ request()->routeIs('admin.reports.leaderboards') ? 'active' : '' }}"
                        href="{{ route('admin.reports.leaderboards') }}"><i class="bi bi-trophy-fill"></i>
                        Leaderboard</a>
                @else
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2-fill"></i> Overview</a>
                    <a class="nav-link {{ request()->routeIs('plans.*') ? 'active' : '' }}"
                        href="{{ route('plans.index') }}"><i class="bi bi-gem"></i> Buy Subscription</a>
                    <a class="nav-link {{ request()->routeIs('withdrawals.*') ? 'active' : '' }}"
                        href="{{ route('withdrawals.index') }}"><i class="bi bi-cash-stack"></i> Withdrawals</a>
                    <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}"
                        href="{{ route('profile') }}"><i class="bi bi-person-badge"></i> Profile</a>
                    <a class="nav-link {{ request()->routeIs('games.*') ? 'active' : '' }}"
                        href="{{ route('games.index') }}"><i class="bi bi-controller"></i> Games</a>
                @endif
            </nav>
        </aside>

        <div class="admin-content">
            <header class="admin-topbar px-4 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-secondary">{{ now()->format('M d, Y') }}</div>
                    @if (auth()->check())
                        @include('partials.avatar', [
                            'user' => auth()->user(),
                            'size' => 36,
                            'showName' => true,
                            'nameClass' => 'fw-semibold',
                        ])
                    @endif
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-ghost-neon">Logout</button>
                </form>
            </header>

            <main class="admin-section page-enter">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @if (!file_exists(public_path('build/manifest.json')) && !file_exists(public_path('hot')))
        <script src="{{ asset('js/app.js') }}"></script>
    @endif
    @stack('scripts')
</body>

</html>
