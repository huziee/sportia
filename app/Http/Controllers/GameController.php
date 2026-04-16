<?php

namespace App\Http\Controllers;

use App\Models\Leaderboard;
use App\Services\GameService;
use Illuminate\Contracts\View\View;

class GameController extends \App\Http\Controllers\Controller
{
    public function index(GameService $gameService): View
    {
        return view('games.index', [
            'games' => $gameService->getGames(),
        ]);
    }

    public function show(string $gameType, GameService $gameService): View
    {
        $game = $gameService->getGame($gameType);
        $state = $gameService->initialState($gameType);

        session()->put($gameService->sessionKey($gameType), $state);

        $leaders = Leaderboard::query()
            ->where('game_type', $gameType)
            ->with('user')
            ->orderByDesc('points')
            ->limit(5)
            ->get();

        return view($game['view'], [
            'game' => $game,
            'gameType' => $gameType,
            'initialState' => $state,
            'leaders' => $leaders,
        ]);
    }
}