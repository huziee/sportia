@extends('layouts.app', ['title' => 'Games | Sportia'])

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 fade-up">
        <div>
            <div class="text-uppercase small text-secondary">Game Hub</div>
            <h1 class="font-display mb-0">Choose your next match</h1>
        </div>
        <a href="{{ route('leaderboards.index') }}" class="btn clay-button">View leaderboards</a>
    </div>

    <div class="row g-4">
        @foreach ($games as $game)
            <div class="col-md-6 col-xl-4">
                <div class="clay-card p-4 h-100 fade-up d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="hero-badge"><i class="bi bi-{{ $game['icon'] }}"></i></span>
                        <span class="text-secondary small">Quick match</span>
                    </div>

                    <h3 class="font-display h4">{{ $game['name'] }}</h3>
                    <p class="text-secondary flex-grow-1">{{ $game['description'] }}</p>

                    <div class="d-flex justify-content-between align-items-center pt-3 mt-auto">
                        <span class="small text-secondary">Single player</span>
                        <a href="{{ route('games.show', $game['key']) }}" class="btn btn-neon">Play now</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
