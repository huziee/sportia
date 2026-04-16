<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameHistory;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Withdrawal;
use App\Services\EarningService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(EarningService $earningService): View
    {
        $user = auth()->user()->load('activeSubscription.plan');

        if ($user->is_admin) {
            $startDate = Carbon::today()->subDays(6);
            $games = GameHistory::query()
                ->where('created_at', '>=', $startDate)
                ->get();

            $dateLabels = collect(range(0, 6))
                ->map(fn (int $offset) => $startDate->copy()->addDays($offset)->format('M d'));

            $gamesByDay = $dateLabels->map(function (string $label) use ($games) {
                return $games->filter(fn (GameHistory $game) => $game->created_at->format('M d') === $label)->count();
            });

            $earningsByDay = $dateLabels->map(function (string $label) use ($games) {
                return round((float) $games
                    ->filter(fn (GameHistory $game) => $game->created_at->format('M d') === $label)
                    ->sum('earned_amount'), 2);
            });

            $gameDistribution = collect(config('game.game_types'))->mapWithKeys(function (array $game, string $key) {
                return [$game['name'] => GameHistory::query()->where('game_type', $key)->count()];
            });

            return view('admin.dashboard-admin', [
                'stats' => [
                    'users' => User::query()->count(),
                    'games' => GameHistory::query()->count(),
                    'plans' => Plan::query()->count(),
                    'pending_subscriptions' => Subscription::query()->where('status', 'pending')->count(),
                    'pending_withdrawals' => Withdrawal::query()->where('status', 'pending')->count(),
                    'approved_withdrawals' => Withdrawal::query()->where('status', 'approved')->count(),
                ],
                'recentGames' => GameHistory::query()->with('user')->latest()->limit(6)->get(),
                'recentSubscriptions' => Subscription::query()->with(['user', 'plan'])->latest()->limit(5)->get(),
                'recentWithdrawals' => Withdrawal::query()->with('user')->latest()->limit(5)->get(),
                'chartLabels' => $dateLabels->values(),
                'gamesByDay' => $gamesByDay->values(),
                'earningsByDay' => $earningsByDay->values(),
                'gameDistributionLabels' => $gameDistribution->keys()->values(),
                'gameDistributionData' => $gameDistribution->values(),
            ]);
        }

        return view('admin.dashboard', [
            'user' => $user,
            'totalBalance' => $earningService->getUserBalance($user->id),
            'minimumWithdrawal' => (float) Setting::get('minimum_withdraw_amount', 0),
            'canWithdraw' => $earningService->canRequestWithdrawal($user),
            'todayPaidGames' => GameHistory::query()
                ->where('user_id', $user->id)
                ->where('created_at', '>=', Carbon::today())
                ->where('is_earning', true)
                ->count(),
            'balanceByGame' => $earningService->getBalancesByGame($user),
            'recentGames' => $user->gameHistories()->latest()->limit(6)->get(),
            'recentSubscriptions' => $user->subscriptions()->with('plan')->latest()->limit(4)->get(),
            'recentWithdrawals' => $user->withdrawals()->latest()->limit(4)->get(),
            'adminStats' => $user->is_admin ? [
                'pending_subscriptions' => Subscription::query()->where('status', 'pending')->count(),
                'pending_withdrawals' => Withdrawal::query()->where('status', 'pending')->count(),
            ] : [],
        ]);
    }
}