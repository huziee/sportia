@extends('layouts.app', ['title' => $game['name'] . ' | Sportia'])

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="clay-card p-4 p-lg-5 fade-up">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <div class="hero-badge mb-3"><i class="bi bi-{{ $game['icon'] }}"></i> {{ $game['name'] }}</div>
                        <h1 class="font-display">{{ $game['name'] }}</h1>
                        <p class="text-secondary mb-0">{{ $game['action_copy'] ?? $game['description'] }}</p>
                    </div>
                    <button class="btn clay-button" id="resetGame">Reset</button>
                </div>
                <div class="row g-3 mb-4">
                    @foreach ($game['options'] as $value => $label)
                        <div class="col-md-4 col-xl-3">
                            <button type="button" class="btn clay-button w-100 py-4 move-button"
                                data-choice="{{ $value }}">{{ $label }}</button>
                        </div>
                    @endforeach
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="clay-stat p-4">
                            <div class="small text-secondary">Your move</div>
                            <div class="fs-2 fw-bold font-display mt-2" id="playerMove">-</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="clay-stat p-4">
                            <div class="small text-secondary">Computer move</div>
                            <div class="fs-2 fw-bold font-display mt-2" id="computerMove">-</div>
                        </div>
                    </div>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-md-4">
                        <div class="clay-stat p-3">
                            <div class="small text-secondary">Current round</div>
                            <div class="fs-3 fw-bold" id="roundCount">1 / 3</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="clay-stat p-3">
                            <div class="small text-secondary">Your wins</div>
                            <div class="fs-3 fw-bold" id="playerWins">0</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="clay-stat p-3">
                            <div class="small text-secondary">Computer wins</div>
                            <div class="fs-3 fw-bold" id="computerWins">0</div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="text-uppercase small text-secondary">Status</div>
                        <div class="fw-semibold" id="gameMessage">{{ $initialState['message'] }}</div>
                    </div>
                    <span class="badge rounded-pill text-bg-dark" id="resultBadge">Waiting</span>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="clay-card p-4 fade-up mb-4">
                <div class="text-uppercase small text-secondary">How it works</div>
                <p class="mb-0 text-secondary">Best of 3 rounds. The break ad shows between rounds and the Google ad modal
                    appears at the end of the match.</p>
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
                                'subtitle' => $leader->total_games . ' games',
                                'nameClass' => 'fw-bold',
                            ])
                            <span class="badge text-bg-dark rounded-pill">{{ $leader->points }}</span>
                        </div>
                    @empty
                        <div class="text-secondary">No rounds recorded yet.</div>
                    @endforelse
                </div>
            </div>
            @include('partials.google-banner-slot', [
                'slotId' => $gameType . '-sidebar-banner',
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
            const playerMove = document.getElementById('playerMove');
            const computerMove = document.getElementById('computerMove');
            const message = document.getElementById('gameMessage');
            const badge = document.getElementById('resultBadge');
            const roundCount = document.getElementById('roundCount');
            const playerWins = document.getElementById('playerWins');
            const computerWins = document.getElementById('computerWins');

            const api = window.SportiaGame.init({
                moveUrl: '{{ route('api.games.move', $gameType) }}',
                resetUrl: '{{ route('api.games.reset', $gameType) }}',
                csrfToken: document.querySelector('meta[name="csrf-token"]').content,
                onState: render,
                adTrigger: {
                    phase: 'before',
                    count: 1,
                },
            });

            function render(state) {
                playerMove.textContent = state.player_move ?? '-';
                computerMove.textContent = state.computer_move ?? '-';
                roundCount.textContent = `${Math.min(state.round, 3)} / 3`;
                playerWins.textContent = state.player_wins ?? 0;
                computerWins.textContent = state.computer_wins ?? 0;
                message.textContent = state.message;
                badge.textContent = state.complete ? (state.result ?? 'complete') : 'Waiting';
                badge.className = `badge rounded-pill ${state.complete ? 'text-bg-success' : 'text-bg-dark'}`;
            }

            document.querySelectorAll('.move-button').forEach((button) => {
                button.addEventListener('click', () => api.move({
                    choice: button.dataset.choice
                }));
            });

            document.getElementById('resetGame').addEventListener('click', () => api.reset());
            render(initialState);
        });
    </script>
@endpush
