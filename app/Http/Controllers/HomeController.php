<?php

namespace App\Http\Controllers;

use App\Models\GameHistory;
use App\Models\Leaderboard;
use App\Services\GameService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends \App\Http\Controllers\Controller
{
    public function index(GameService $gameService): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('games.index');
        }

        // fisrt 4 games are featured on the homepage, the rest are available in the games lobby
        $games = collect($gameService->getGames())
            ->take(4)
            ->all();
        $topPlayedGames = $this->buildTopPlayedGames($games);
        $leaders = Leaderboard::query()
            ->with('user')
            ->orderByDesc('points')
            ->limit(6)
            ->get();

        return view('welcome', compact('games', 'leaders', 'topPlayedGames'));
    }

    protected function buildTopPlayedGames(array $games): Collection
    {
        $playedCounts = GameHistory::query()
            ->selectRaw('game_type, COUNT(*) as total_games')
            ->groupBy('game_type')
            ->pluck('total_games', 'game_type');

        return collect($games)
            ->map(function (array $game, string $key) use ($playedCounts) {
                return [
                    ...$game,
                    'total_games' => (int) ($playedCounts[$key] ?? 0),
                ];
            })
            ->sortByDesc('total_games')
            ->take(6)
            ->values();
    }
}