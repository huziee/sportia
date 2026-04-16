@extends('layouts.app', ['title' => 'Leaderboards | Sportia'])

@section('content')
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4 fade-up">
        <div>
            <div class="text-uppercase small text-secondary">Competitive View</div>
            <h1 class="font-display mb-0">Global leaderboards</h1>
        </div>
    </div>

    <div class="row g-4">
        @foreach ($games as $game)
            <div class="col-lg-4">
                <div class="clay-card p-4 h-100 fade-up">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3 class="font-display mb-0">{{ $game['name'] }}</h3>
                        <a href="{{ route('leaderboards.show', $game['key']) }}" class="small text-decoration-none">Full
                            board</a>
                    </div>
                    <div class="d-grid gap-3">
                        @forelse ($game['leaders'] as $leader)
                            @php
                                $rank = $loop->iteration;
                                $medal = match ($rank) {
                                    1 => '🥇',
                                    2 => '🥈',
                                    3 => '🥉',
                                    default => '#' . $rank,
                                };
                                $accentClass =
                                    $rank === 1
                                        ? 'border-info-subtle shadow-lg'
                                        : ($rank === 2
                                            ? 'border-primary-subtle'
                                            : ($rank === 3
                                                ? 'border-warning-subtle'
                                                : ''));
                            @endphp
                            <div
                                class="ranking-card p-3 d-flex justify-content-between align-items-center {{ $accentClass }}">
                                <div class="d-flex align-items-center gap-3 min-w-0">
                                    <div class="small text-secondary mb-1">{{ $medal }}</div>
                                    @include('partials.avatar', [
                                        'user' => $leader->user,
                                        'size' => 46,
                                        'showName' => true,
                                        'subtitle' => $leader->wins . ' wins / ' . $leader->draws . ' draws',
                                        'nameClass' => 'fw-bold',
                                    ])
                                </div>
                                <span class="badge text-bg-dark rounded-pill">{{ $leader->points }}</span>
                            </div>
                        @empty
                            <div class="text-secondary">No results yet for this game.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
