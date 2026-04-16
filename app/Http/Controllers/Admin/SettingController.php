<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => [
                'amount_per_game' => Setting::get('amount_per_game', '0'),
                'paid_games_limit' => Setting::get('paid_games_limit', '0'),
                'minimum_withdraw_amount' => Setting::get('minimum_withdraw_amount', '0'),
                'easy_paisa_number' => Setting::get('easy_paisa_number', ''),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'amount_per_game' => ['required', 'numeric', 'min:0'],
            'paid_games_limit' => ['required', 'integer', 'min:0'],
            'minimum_withdraw_amount' => ['required', 'numeric', 'min:0'],
            'easy_paisa_number' => ['required', 'string', 'max:50'],
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('status', 'Settings saved.');
    }
}