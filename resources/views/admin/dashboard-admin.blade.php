@extends('layouts.admin', ['title' => 'Management Dashboard | Sportia'])

@section('content')
    <div class="glass-panel p-4 p-lg-5 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="section-kicker mb-3"><i class="bi bi-speedometer2"></i> Management dashboard</div>
                <h1 class="font-display mb-2">Platform operations overview</h1>
                <p class="text-secondary mb-0">Monitor platform activity, approval queues, and performance trends from one
                    management-only screen.</p>
            </div>
        </div>
        <div class="row g-3">
            @foreach ($stats as $label => $value)
                <div class="col-md-4 col-xl-2">
                    <div class="metric-card p-3 h-100">
                        <div class="small text-secondary text-uppercase">{{ str_replace('_', ' ', $label) }}</div>
                        <div class="display-6 fw-bold mt-2">{{ $value }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="glass-panel p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Games and earnings trend</h2>
                    <div class="small text-secondary">Last 7 days</div>
                </div>
                <canvas id="managementTrendChart" height="120"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-panel p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Game distribution</h2>
                    <div class="small text-secondary">All matches</div>
                </div>
                <canvas id="gameDistributionChart" height="240"></canvas>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="glass-panel p-4 h-100">
                <h2 class="h5 mb-3">Recent subscriptions</h2>
                <div class="d-grid gap-3">
                    @foreach ($recentSubscriptions as $subscription)
                        <div class="leader-card p-3 d-flex justify-content-between align-items-center">
                            @include('partials.avatar', [
                                'user' => $subscription->user,
                                'size' => 40,
                                'showName' => true,
                                'subtitle' =>
                                    $subscription->plan->name . ' • ' . $subscription->created_at->format('M d'),
                            ])
                            <span
                                class="badge rounded-pill text-bg-{{ $subscription->status === 'active' ? 'success' : ($subscription->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($subscription->status) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-panel p-4 h-100">
                <h2 class="h5 mb-3">Recent withdrawals</h2>
                <div class="d-grid gap-3">
                    @foreach ($recentWithdrawals as $withdrawal)
                        <div class="leader-card p-3 d-flex justify-content-between align-items-center">
                            @include('partials.avatar', [
                                'user' => $withdrawal->user,
                                'size' => 40,
                                'showName' => true,
                                'subtitle' =>
                                    'Rs. ' .
                                    number_format($withdrawal->amount, 2) .
                                    ' • ' .
                                    $withdrawal->created_at->format('M d'),
                            ])
                            <span
                                class="badge rounded-pill text-bg-{{ $withdrawal->status === 'approved' ? 'success' : ($withdrawal->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($withdrawal->status) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-panel p-4 h-100">
                <h2 class="h5 mb-3">Latest game results</h2>
                <div class="d-grid gap-3">
                    @foreach ($recentGames as $game)
                        <div class="leader-card p-3 d-flex justify-content-between align-items-center">
                            @include('partials.avatar', [
                                'user' => $game->user,
                                'size' => 40,
                                'showName' => true,
                                'subtitle' =>
                                    str_replace('_', ' ', $game->game_type) . ' • ' . ucfirst($game->result),
                            ])
                            <span class="badge rounded-pill text-bg-dark">{{ $game->points }} pts</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const trendContext = document.getElementById('managementTrendChart');
            const distributionContext = document.getElementById('gameDistributionChart');

            if (trendContext) {
                new Chart(trendContext, {
                    type: 'line',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [{
                            label: 'Games played',
                            data: @json($gamesByDay),
                            borderColor: '#45d0ff',
                            backgroundColor: 'rgba(69, 208, 255, 0.14)',
                            tension: 0.35,
                            fill: true,
                            yAxisID: 'y',
                        }, {
                            label: 'Earnings',
                            data: @json($earningsByDay),
                            borderColor: '#ff4bd8',
                            backgroundColor: 'rgba(255, 75, 216, 0.08)',
                            tension: 0.35,
                            fill: true,
                            yAxisID: 'y1',
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                labels: {
                                    color: '#f4f7ff'
                                }
                            }
                        },
                        scales: {
                            x: {
                                ticks: {
                                    color: '#9ca8cb'
                                },
                                grid: {
                                    color: 'rgba(255,255,255,0.08)'
                                }
                            },
                            y: {
                                ticks: {
                                    color: '#9ca8cb'
                                },
                                grid: {
                                    color: 'rgba(255,255,255,0.08)'
                                }
                            },
                            y1: {
                                position: 'right',
                                ticks: {
                                    color: '#9ca8cb'
                                },
                                grid: {
                                    drawOnChartArea: false
                                }
                            }
                        }
                    }
                });
            }

            if (distributionContext) {
                new Chart(distributionContext, {
                    type: 'doughnut',
                    data: {
                        labels: @json($gameDistributionLabels),
                        datasets: [{
                            data: @json($gameDistributionData),
                            backgroundColor: ['#45d0ff', '#8b5dff', '#ff4bd8'],
                            borderColor: 'rgba(10, 10, 15, 0.8)',
                            borderWidth: 2,
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#f4f7ff'
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
