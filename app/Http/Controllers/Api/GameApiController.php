<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GameHistory;
use App\Services\EarningService;
use App\Services\GameService;
use App\Services\LeaderboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameApiController extends Controller
{
    public function move(
        Request $request,
        string $gameType,
        GameService $gameService,
        EarningService $earningService,
        LeaderboardService $leaderboardService,
    ): JsonResponse {
        $state = session($gameService->sessionKey($gameType), $gameService->initialState($gameType));
        $state = $gameService->play($gameType, $state, $request->all());

        if (($state['complete'] ?? false) && ! ($state['recorded'] ?? false)) {
            $result = $gameService->completionResult($gameType, $state);
            $points = $gameService->pointsFor($result);
            $earnedAmount = $earningService->recordGameEarning($request->user());

            GameHistory::query()->create([
                'user_id' => $request->user()->id,
                'game_type' => $gameType,
                'result' => $result,
                'points' => $points,
                'earned_amount' => $earnedAmount,
                'is_earning' => $earnedAmount > 0,
            ]);

            $leaderboardService->record($request->user(), $gameType, $result, $points);

            $state['recorded'] = true;
            $state['result'] = $result;
            $state['points'] = $points;
        }

        session()->put($gameService->sessionKey($gameType), $state);

        return response()->json([
            'state' => $state,
            'adPlaceholder' => $gameService->adPlaceholder($gameType),
        ]);
    }

    public function reset(string $gameType, GameService $gameService): JsonResponse
    {
        $state = $gameService->initialState($gameType);
        session()->put($gameService->sessionKey($gameType), $state);

        return response()->json([
            'state' => $state,
        ]);
    }
}