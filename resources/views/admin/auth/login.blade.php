<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Earning Panel Login | Sportia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Sora:wght@500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/game-theme.css') }}">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/js/app.js'])
    @endif
</head>

<body class="admin-shell d-flex align-items-center">
    <div class="admin-backdrop" aria-hidden="true">
        <div class="glow-blob blob-1"></div>
        <div class="glow-blob blob-2"></div>
        <div class="glow-blob blob-4"></div>
        <div class="noise-overlay"></div>
    </div>
    <div class="container page-enter">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-xl-4">
                @include('partials.flash')
                <div class="form-shell p-4 p-lg-5">
                    <h1 class="h3 font-display mb-4">Earning Panel Login</h1>
                    <p class="text-secondary mb-4">Sign in to manage subscriptions, check game earnings, request
                        withdrawals, and review your wallet activity.</p>
                    <form method="POST" action="{{ route('admin.login.store') }}" class="d-grid gap-3">
                        @csrf
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                            placeholder="Email" required>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                        <button class="btn btn-neon">Login</button>
                        <a href="{{ route('login') }}" class="text-center text-decoration-none text-secondary">Back to
                            User Login</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @if (!file_exists(public_path('build/manifest.json')) && !file_exists(public_path('hot')))
        <script src="{{ asset('js/app.js') }}"></script>
    @endif
</body>

</html>
