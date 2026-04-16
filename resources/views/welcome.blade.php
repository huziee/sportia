@extends('layouts.app', ['title' => 'Sportia | Play Quick Games'])

@section('content')
    <div class="row g-4 align-items-center mb-5 fade-up">
        <div class="col-lg-7">
            <span class="hero-badge mb-3"><i class="bi bi-controller"></i> Quick browser games with leaderboard
                tracking</span>
            <h1 class="display-4 font-display fw-bold mb-3">Quick games. Real competition.</h1>
            <p class="lead text-secondary mb-4">Play Tic Tac Toe, SOS, and Rock Paper Scissors against the computer, then
                climb the global leaderboard for each game.</p>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="btn clay-button is-accent">Create Free Account</a>
                <a href="{{ route('login') }}" class="btn clay-button">Sign In</a>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="clay-card p-4">
                <div class="row g-3">
                    @foreach ($games as $game)
                        <div class="col-12">
                            <div class="clay-stat p-3 d-flex align-items-center gap-3">
                                <div class="fs-3"><i class="bi bi-{{ $game['icon'] }}"></i></div>
                                <div>
                                    <h5 class="mb-1 font-display">{{ $game['name'] }}</h5>
                                    <div class="text-secondary small">{{ $game['description'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-12">
            <div class="clay-card p-4 h-100">
                <div class="text-uppercase small text-secondary">Top Players</div>
                <h4 class="font-display mb-3">Early leaderboard</h4>
                <div class="d-grid gap-3">
                    @forelse ($leaders as $leader)
                        <div class="clay-stat p-3 d-flex justify-content-between align-items-center">
                            @include('partials.avatar', [
                                'user' => $leader->user,
                                'size' => 44,
                                'showName' => true,
                                'subtitle' => str_replace('_', ' ', $leader->game_type),
                                'nameClass' => 'fw-bold',
                            ])
                            <span class="badge text-bg-dark rounded-pill">{{ $leader->points }} pts</span>
                        </div>
                    @empty
                        <div class="text-secondary">Leaderboard entries appear here after the first matches.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="clay-card p-4 mt-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="text-uppercase small text-secondary">Top Played Games</div>
                <h3 class="font-display mb-0">Most active matches right now</h3>
            </div>
        </div>
        <div class="row g-3">
            @forelse ($topPlayedGames as $game)
                <div class="col-md-6 col-xl-4">
                    <div class="ranking-card p-3 h-100 d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small text-secondary text-uppercase mb-1">{{ $game['name'] }}</div>
                            <div class="h5 font-display mb-2">{{ number_format($game['total_games']) }} matches</div>
                            <div class="small text-secondary">{{ $game['description'] }}</div>
                        </div>
                        <i class="bi bi-{{ $game['icon'] }} fs-4"></i>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">Top played games will appear here after the first matches are recorded.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
