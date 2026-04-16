@extends('layouts.app', ['title' => 'Profile | Sportia'])

@section('content')
    <div class="row g-4 fade-up">
        <div class="col-lg-4">
            <div class="clay-card p-4 text-center h-100">
                <div class="mb-3">
                    @include('partials.avatar', ['user' => $user, 'size' => 112])
                </div>
                <h2 class="font-display h3">{{ $user->name }}</h2>
                <p class="text-secondary mb-1">{{ $user->email }}</p>
                <p class="small text-secondary mb-0">Player profile</p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="clay-card p-4 mb-4">
                <div class="text-uppercase small text-secondary">Edit profile</div>
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
                    class="row g-3 mt-1">
                    @csrf
                    @method('PUT')
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="clay-input"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Profile image</label>
                        <input type="file" name="profile_image" accept="image/*" class="form-control rounded-4">
                    </div>
                    <div class="col-12">
                        <button class="btn clay-button is-accent">Save profile</button>
                    </div>
                </form>
            </div>
            <div class="clay-card p-4">
                <div class="text-uppercase small text-secondary">Recent matches</div>
                <div class="d-grid gap-3 mt-3">
                    @forelse ($user->gameHistories as $history)
                        <div class="clay-stat p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold text-capitalize">{{ str_replace('_', ' ', $history->game_type) }}</div>
                                <div class="small text-secondary">{{ ucfirst($history->result) }} •
                                    {{ $history->created_at->diffForHumans() }}</div>
                            </div>
                            <span class="badge text-bg-dark rounded-pill">{{ $history->points }} pts</span>
                        </div>
                    @empty
                        <div class="text-secondary">No games played yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
