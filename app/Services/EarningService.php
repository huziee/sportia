<?php

namespace App\Services;

use App\Models\GameHistory;
use App\Models\Setting;
use App\Models\User;
use App\Models\Withdrawal;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class EarningService
{
    public function recordGameEarning(User $user): float
    {
        $today = Carbon::today();
        $subscription = $user->activeSubscription;

        if (! $subscription) {
            return 0.0;
        }

        $limit = (int) ($subscription->plan?->number_of_games_per_day ?: Setting::get('paid_games_limit', 3));
        $amountPerGame = (float) Setting::get('amount_per_game', 0);

        $gamesToday = GameHistory::where('user_id', $user->id)
            ->where('created_at', '>=', $today)
            ->where('is_earning', true)
            ->count();

        if ($limit <= 0 || $gamesToday >= $limit) {
            return 0.0;
        }

        return $amountPerGame;
    }

    public function getUserBalance(int $userId): float
    {
        $earned = GameHistory::where('user_id', $userId)
            ->sum('earned_amount');

        $withdrawn = Withdrawal::where('user_id', $userId)
            ->where('status', 'approved')
            ->sum('amount');

        return max(0.0, $earned - $withdrawn);
    }

    public function canRequestWithdrawal(User $user): bool
    {
        $minimum = (float) Setting::get('minimum_withdraw_amount', 0);

        return $this->getUserBalance($user->id) >= $minimum;
    }

    public function getBalancesByGame(User $user): Collection
    {
        $games = collect(config('game.game_types'));
        $rows = GameHistory::query()
            ->selectRaw('game_type, COUNT(*) as total_games, SUM(earned_amount) as earned_amount, SUM(points) as points')
            ->where('user_id', $user->id)
            ->groupBy('game_type')
            ->get()
            ->keyBy('game_type');

        return $games->map(function (array $game, string $gameType) use ($rows) {
            $row = $rows->get($gameType);

            return [
                'key' => $gameType,
                'name' => $game['name'],
                'icon' => $game['icon'],
                'earned_amount' => (float) ($row->earned_amount ?? 0),
                'total_games' => (int) ($row->total_games ?? 0),
                'points' => (int) ($row->points ?? 0),
            ];
        })->values();
    }
}
