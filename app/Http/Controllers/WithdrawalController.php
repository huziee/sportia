<?php

namespace App\Http\Controllers;

use App\Models\Withdrawal;
use App\Services\EarningService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WithdrawalController extends \App\Http\Controllers\Controller
{
    public function index(EarningService $earningService)
    {
        $user = auth()->user();

        return view('account.withdrawals', [
            'user' => $user,
            'canWithdraw' => $earningService->canRequestWithdrawal($user),
            'requests' => $user->withdrawals()->latest()->get(),
        ]);
    }

    public function store(Request $request, EarningService $earningService): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $balance = $earningService->getUserBalance($user->id);

        if (! $earningService->canRequestWithdrawal($user)) {
            throw ValidationException::withMessages([
                'amount' => 'You have not reached the minimum withdrawal threshold yet.',
            ]);
        }

        if ((float) $data['amount'] > $balance) {
            throw ValidationException::withMessages([
                'amount' => 'Requested amount exceeds your available balance.',
            ]);
        }

        Withdrawal::query()->create([
            'user_id' => $user->id,
            'amount' => $data['amount'],
            'note' => $data['note'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Withdrawal request submitted.');
    }
}