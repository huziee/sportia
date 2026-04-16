@extends('layouts.admin', ['title' => 'Earning Panel | Sportia'])

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="glass-panel p-4 p-lg-5 h-100">
                <div class="d-flex flex-wrap justify-content-between gap-3 align-items-start mb-4">
                    <div>
                        <div class="section-kicker mb-3"><i class="bi bi-lightning-charge-fill"></i> Earning panel</div>
                        <div class="mb-2">
                            @include('partials.avatar', [
                                'user' => $user,
                                'size' => 56,
                                'showName' => true,
                                'nameClass' => 'font-display mb-0',
                                'subtitle' => 'Welcome back',
                            ])
                        </div>
                        <p class="text-secondary mb-0">Track what each game has earned, manage your plan, and request payouts
                            from one separate panel.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('plans.index') }}" class="btn btn-neon">Buy subscription</a>
                        <a href="{{ route('withdrawals.index') }}" class="btn btn-ghost-neon">Request withdrawal</a>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="metric-card p-3 h-100">
                            <div class="small text-secondary text-uppercase">Total balance</div>
                            <div class="display-6 fw-bold mt-2">Rs. {{ number_format($totalBalance, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="metric-card p-3 h-100">
                            <div class="small text-secondary text-uppercase">Today paid games</div>
                            <div class="display-6 fw-bold mt-2">{{ $todayPaidGames }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="metric-card p-3 h-100">
                            <div class="small text-secondary text-uppercase">Subscription</div>
                            <div class="h4 fw-bold mt-2 mb-1">{{ $user->activeSubscription?->plan?->name ?? 'Inactive' }}
                            </div>
                            <div class="small text-secondary">Minimum withdrawal Rs.
                                {{ number_format($minimumWithdrawal, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-panel p-4 h-100">
                <div class="section-kicker mb-3"><i class="bi bi-cash-coin"></i> Withdrawal status</div>
                <h2 class="h4 font-display mb-2">{{ $canWithdraw ? 'Ready to cash out' : 'Balance still building' }}</h2>
                <p class="text-secondary mb-3">
                    {{ $canWithdraw ? 'Your current balance meets the threshold for a payout request.' : 'Play more earning games or activate a plan to unlock withdrawal requests.' }}
                </p>
                <a href="{{ route('withdrawals.index') }}" class="btn btn-neon w-100">Open withdrawals</a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="glass-panel p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Balance by game</h2>
                    <a href="{{ route('games.index') }}" class="small text-decoration-none">Play more</a>
                </div>
                <div class="row g-3">
                    @foreach ($balanceByGame as $game)
                        <div class="col-md-6">
                            <div class="ranking-card p-3 h-100">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <div class="small text-secondary text-uppercase">{{ $game['name'] }}</div>
                                        <div class="h5 font-display mb-0">Rs.
                                            {{ number_format($game['earned_amount'], 2) }}</div>
                                    </div>
                                    <i class="bi bi-{{ $game['icon'] }} fs-4"></i>
                                </div>
                                <div class="small text-secondary">{{ $game['total_games'] }} games • {{ $game['points'] }}
                                    points</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="glass-panel p-4 h-100">
                <h2 class="h5 mb-3">Recent activity</h2>
                <div class="d-grid gap-3">
                    @forelse ($recentGames as $game)
                        <div class="leader-card p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold text-capitalize">{{ str_replace('_', ' ', $game->game_type) }}
                                </div>
                                <div class="small text-secondary">{{ ucfirst($game->result) }} •
                                    {{ $game->created_at->diffForHumans() }}</div>
                            </div>
                            <span class="badge rounded-pill text-bg-dark">{{ $game->points }} pts</span>
                        </div>
                    @empty
                        <div class="text-secondary">No earning activity recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="glass-panel p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Subscription history</h2>
                    <a href="{{ route('plans.index') }}" class="small text-decoration-none">Manage plan</a>
                </div>
                <div class="d-grid gap-3">
                    @forelse ($recentSubscriptions as $subscription)
                        <div class="leader-card p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $subscription->plan->name }}</div>
                                <div class="small text-secondary">Requested
                                    {{ $subscription->created_at->format('M d, Y') }}</div>
                            </div>
                            <span
                                class="badge rounded-pill text-bg-{{ $subscription->status === 'active' ? 'success' : ($subscription->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($subscription->status) }}</span>
                        </div>
                    @empty
                        <div class="text-secondary">No subscriptions submitted yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="glass-panel p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Withdrawal requests</h2>
                    <a href="{{ route('withdrawals.index') }}" class="small text-decoration-none">Open wallet</a>
                </div>
                <div class="d-grid gap-3">
                    @forelse ($recentWithdrawals as $withdrawal)
                        <div class="leader-card p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">Rs. {{ number_format($withdrawal->amount, 2) }}</div>
                                <div class="small text-secondary">{{ $withdrawal->created_at->format('M d, Y') }}</div>
                            </div>
                            <span
                                class="badge rounded-pill text-bg-{{ $withdrawal->status === 'approved' ? 'success' : ($withdrawal->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($withdrawal->status) }}</span>
                        </div>
                    @empty
                        <div class="text-secondary">No withdrawal requests submitted yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @if ($user->is_admin)
        <div class="glass-panel p-4 mt-4">
            <div class="section-kicker mb-3"><i class="bi bi-shield-check"></i> Admin quick stats</div>
            <div class="row g-3">
                @foreach ($adminStats as $label => $value)
                    <div class="col-md-4">
                        <div class="metric-card p-3 h-100">
                            <div class="small text-secondary text-uppercase">{{ str_replace('_', ' ', $label) }}</div>
                            <div class="display-6 fw-bold mt-2">{{ $value }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
