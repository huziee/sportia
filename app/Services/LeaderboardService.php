<?php

namespace App\Services;

use App\Models\Leaderboard;
use App\Models\User;

class LeaderboardService
{
    public function record(User $user, string $gameType, string $result, int $points): Leaderboard
    {
        $leaderboard = Leaderboard::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'game_type' => $gameType,
            ],
            [
                'total_games' => 0,
                'wins' => 0,
                'losses' => 0,
                'draws' => 0,
                'points' => 0,
            ]
        );

        $leaderboard->increment('total_games');
        $leaderboard->increment(match ($result) {
            'win' => 'wins',
            'loss' => 'losses',
            default => 'draws',
        });
        $leaderboard->increment('points', $points);

        return $leaderboard->fresh();
    }
}