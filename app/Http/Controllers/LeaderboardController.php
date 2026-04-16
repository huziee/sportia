<?php

namespace App\Http\Controllers;

use App\Models\Leaderboard;
use App\Services\GameService;
use Illuminate\Contracts\View\View;

class LeaderboardController extends \App\Http\Controllers\Controller
{
    public function index(GameService $gameService): View
    {
        $games = collect($gameService->getGames())->map(function (array $game, string $key) {
            $leaders = Leaderboard::query()
                ->where('game_type', $key)
                ->with('user')
                ->orderByDesc('points')
                ->limit(10)
                ->get();

            return [
                ...$game,
                'leaders' => $leaders,
            ];
        });

        return view('leaderboards.index', [
            'games' => $games,
        ]);
    }

    public function show(string $gameType, GameService $gameService): View
    {
        $game = $gameService->getGame($gameType);
        $leaders = Leaderboard::query()
            ->where('game_type', $gameType)
            ->with('user')
            ->orderByDesc('points')
            ->orderByDesc('wins')
            ->paginate(20);

        return view('leaderboards.show', compact('game', 'leaders', 'gameType'));
    }
}