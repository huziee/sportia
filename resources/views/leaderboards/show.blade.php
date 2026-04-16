@extends('layouts.app', ['title' => $game['name'] . ' Leaderboard'])

@section('content')
    <div class="clay-card p-4 p-lg-5 fade-up">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <div>
                <div class="text-uppercase small text-secondary">{{ $game['name'] }}</div>
                <h1 class="font-display mb-0">Leaderboard</h1>
            </div>
            <a href="{{ route('games.show', $gameType) }}" class="btn clay-button">Play this game</a>
        </div>

        <div class="d-grid gap-3">
            @forelse ($leaders as $leader)
                @php
                    $rank = ($leaders->firstItem() ?? 1) + $loop->index;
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
                    class="ranking-card p-3 p-lg-4 d-flex justify-content-between align-items-center flex-wrap gap-3 {{ $accentClass }}">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center glass-panel flex-shrink-0"
                            style="width:56px;height:56px;">
                            <span class="fw-bold">{{ $medal }}</span>
                        </div>
                        @include('partials.avatar', [
                            'user' => $leader->user,
                            'size' => 52,
                            'showName' => true,
                            'subtitle' => $leader->total_games . ' games played',
                            'nameClass' => 'fw-semibold fs-5',
                        ])
                    </div>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <span class="badge text-bg-dark rounded-pill">{{ $leader->wins }} wins</span>
                        <span class="badge text-bg-dark rounded-pill">{{ $leader->draws }} draws</span>
                        <span class="badge text-bg-dark rounded-pill">{{ $leader->losses }} losses</span>
                        <span class="badge text-bg-info rounded-pill">{{ $leader->points }} pts</span>
                    </div>
                </div>
            @empty
                <div class="text-center text-secondary py-5">No leaderboard data yet.</div>
            @endforelse
        </div>

        <div class="mt-3">{{ $leaders->links() }}</div>
    </div>
@endsection
