<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameHistory;
use App\Models\Leaderboard;
use Illuminate\Contracts\View\View;

class ReportController extends Controller
{
    public function earnings(): View
    {
        return view('admin.reports.earnings', [
            'logs' => GameHistory::query()->with('user')->latest()->paginate(20),
        ]);
    }

    public function leaderboards(): View
    {
        return view('admin.reports.leaderboards', [
            'boards' => Leaderboard::query()->with('user')->orderBy('game_type')->orderByDesc('points')->paginate(30),
        ]);
    }
}