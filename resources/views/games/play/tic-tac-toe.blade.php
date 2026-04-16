@extends('layouts.app', ['title' => $game['name'] . ' | Sportia'])

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="clay-card p-4 p-lg-5 fade-up">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <div class="hero-badge mb-3"><i class="bi bi-{{ $game['icon'] }}"></i> {{ $game['name'] }}</div>
                        <h1 class="font-display">Beat the computer in three moves</h1>
                        <p class="text-secondary mb-0">Classic 3x3 rules, random AI, and instant result tracking.</p>
                    </div>
                    <button class="btn clay-button" id="resetGame">Reset</button>
                </div>
                <div class="game-board p-3 p-lg-4">
                    <div class="game-grid ttt" id="tttBoard"></div>
                </div>
                <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="text-uppercase small text-secondary">Status</div>
                        <div class="fw-semibold" id="gameMessage">{{ $initialState['message'] }}</div>
                    </div>
                    <span class="badge rounded-pill text-bg-dark" id="resultBadge">In progress</span>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="clay-card p-4 mb-4 fade-up">
                <div class="text-uppercase small text-secondary">How it works</div>
                <p class="mb-0 text-secondary">You are X, the computer is O. First to complete a line wins. After your
                    second move, the sponsored break appears before play continues, and another Google ad modal appears when
                    the round ends.</p>
            </div>
            <div class="clay-card p-4 fade-up">
                <div class="text-uppercase small text-secondary">Top Players</div>
                <div class="d-grid gap-3 mt-3">
                    @forelse ($leaders as $leader)
                        <div class="clay-stat p-3 d-flex justify-content-between align-items-center">
                            @include('partials.avatar', [
                                'user' => $leader->user,
                                'size' => 40,
                                'showName' => true,
                                'subtitle' => $leader->wins . ' wins',
                                'nameClass' => 'fw-bold',
                            ])
                            <span class="badge text-bg-dark rounded-pill">{{ $leader->points }}</span>
                        </div>
                    @empty
                        <div class="text-secondary">No matches recorded yet.</div>
                    @endforelse
                </div>
            </div>
            @include('partials.google-banner-slot', [
                'slotId' => 'tic-tac-toe-sidebar-banner',
                'title' => 'Game sidebar banner',
                'copy' => 'Reserved sidebar placement for a game-page Google banner.',
            ])
        </div>
    </div>

    @include('partials.game-ad-modal')
    @include('partials.end-game-google-ads-modal')
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const initialState = @json($initialState);
            const board = document.getElementById('tttBoard');
            const message = document.getElementById('gameMessage');
            const badge = document.getElementById('resultBadge');

            const api = window.SportiaGame.init({
                moveUrl: '{{ route('api.games.move', $gameType) }}',
                resetUrl: '{{ route('api.games.reset', $gameType) }}',
                csrfToken: document.querySelector('meta[name="csrf-token"]').content,
                onState: render,
                adTrigger: {
                    phase: 'after',
                    count: 2,
                },
            });

            function render(state) {
                board.innerHTML = '';
                state.board.forEach((value, index) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'game-tile';
                    button.textContent = value ?? '';
                    button.disabled = Boolean(value) || state.complete;
                    button.addEventListener('click', () => api.move({
                        cell: index
                    }));
                    board.appendChild(button);
                });

                message.textContent = state.message;
                badge.textContent = state.complete ? (state.result ?? state.winner ?? 'complete') : 'In progress';
                badge.className = `badge rounded-pill ${state.complete ? 'text-bg-success' : 'text-bg-dark'}`;
            }

            document.getElementById('resetGame').addEventListener('click', () => api.reset());
            render(initialState);
        });
    </script>
@endpush
