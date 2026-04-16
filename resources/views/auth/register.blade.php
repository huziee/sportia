@extends('layouts.app', ['title' => 'Register | Sportia'])

@section('content')
    <div class="row justify-content-center fade-up">
        <div class="col-lg-5">
            <div class="clay-card p-4 p-lg-5">
                <div class="text-uppercase small text-secondary mb-2">Create account</div>
                <h2 class="font-display mb-4">Join the platform</h2>
                <form method="POST" action="{{ route('register.store') }}" class="d-grid gap-3">
                    @csrf
                    <div>
                        <label class="form-label">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="clay-input" required>
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="clay-input" required>
                    </div>
                    <div>
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="clay-input" required>
                    </div>
                    <div>
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="clay-input" required>
                    </div>
                    <button class="btn clay-button is-accent">Create Account</button>
                </form>
            </div>
        </div>
    </div>
@endsection
