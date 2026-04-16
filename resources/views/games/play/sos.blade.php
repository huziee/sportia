@extends('layouts.app', ['title' => $game['name'] . ' | Sportia'])

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="clay-card p-4 p-lg-5 fade-up">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <div class="hero-badge mb-3"><i class="bi bi-{{ $game['icon'] }}"></i> {{ $game['name'] }}</div>
                        <h1 class="font-display">Build more SOS lines than the computer</h1>
                        <p class="text-secondary mb-0">Pick a cell, then choose whether to place S or O. Score every
                            completed SOS line.</p>
                    </div>
                    <button class="btn clay-button" id="resetGame">Reset</button>
                </div>
                <div class="d-flex gap-3 flex-wrap mb-4">
                    <button class="btn clay-button is-accent letter-choice" data-letter="S">Play S</button>
                    <button class="btn clay-button letter-choice" data-letter="O">Play O</button>
                </div>
                <div class="game-board p-3 p-lg-4">
                    <div class="game-grid sos" id="sosBoard"></div>
                </div>
                <div class="row g-3 mt-3">
                    <div class="col-md-6">
                        <div class="clay-stat p-3">
                            <div class="small text-secondary">Your score</div>
                            <div class="fs-3 fw-bold" id="playerScore">0</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="clay-stat p-3">
                            <div class="small text-secondary">Computer score</div>
                            <div class="fs-3 fw-bold" id="computerScore">0</div>
                        </div>
                    </div>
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
            <div class="clay-card p-4 fade-up">
                <div class="text-uppercase small text-secondary">Live Leaders</div>
                <div class="d-grid gap-3 mt-3">
                    @forelse ($leaders as $leader)
                        <div class="clay-stat p-3 d-flex justify-content-between align-items-center">
                            @include('partials.avatar', [
                                'user' => $leader->user,
                                'size' => 40,
                                'showName' => true,
                                'subtitle' => $leader->draws . ' draws',
                                'nameClass' => 'fw-bold',
                            ])
                            <span class="badge text-bg-dark rounded-pill">{{ $leader->points }}</span>
                        </div>
                    @empty
                        <div class="text-secondary">No SOS results yet.</div>
                    @endforelse
                </div>
            </div>
            @include('partials.google-banner-slot', [
                'slotId' => 'sos-sidebar-banner',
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
            const board = document.getElementById('sosBoard');
            const message = document.getElementById('gameMessage');
            const badge = document.getElementById('resultBadge');
            const playerScore = document.getElementById('playerScore');
            const computerScore = document.getElementById('computerScore');
            let selectedLetter = 'S';

            document.querySelectorAll('.letter-choice').forEach((button) => {
                button.addEventListener('click', () => {
                    selectedLetter = button.dataset.letter;
                    document.querySelectorAll('.letter-choice').forEach((item) => item.classList
                        .remove('is-accent'));
                    button.classList.add('is-accent');
                });
            });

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
                        cell: index,
                        letter: selectedLetter
                    }));
                    board.appendChild(button);
                });

                playerScore.textContent = state.player_score;
                computerScore.textContent = state.computer_score;
                message.textContent = state.message;
                badge.textContent = state.complete ? (state.result ?? state.winner ?? 'complete') : 'In progress';
                badge.className = `badge rounded-pill ${state.complete ? 'text-bg-success' : 'text-bg-dark'}`;
            }

            document.getElementById('resetGame').addEventListener('click', () => api.reset());
            render(initialState);
        });
    </script>
@endpush
