@extends('layouts.app', ['title' => 'Login | Sportia'])

@section('content')
    <div class="row justify-content-center fade-up">
        <div class="col-lg-5">
            <div class="clay-card p-4 p-lg-5">
                <div class="text-uppercase small text-secondary mb-2">Welcome back</div>
                <h2 class="font-display mb-4">Log in to continue playing</h2>
                <form method="POST" action="{{ route('login.store') }}" class="d-grid gap-3">
                    @csrf
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="clay-input" required>
                    </div>
                    <div>
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="clay-input" required>
                    </div>
                    <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" value="1">
                        <span class="form-check-label">Remember me</span>
                    </label>
                    <button class="btn clay-button is-accent">Login</button>
                </form>
                <p class="mt-4 mb-0 text-secondary">Need an account? <a href="{{ route('register') }}"
                        class="fw-semibold text-decoration-none">Register here</a>.</p>
            </div>
        </div>
    </div>
@endsection
