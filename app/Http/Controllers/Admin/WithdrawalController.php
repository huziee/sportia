<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function index(): View
    {
        return view('admin.withdrawals.index', [
            'withdrawals' => Withdrawal::query()->with(['user', 'approver'])->latest()->paginate(20),
        ]);
    }

    public function update(Request $request, Withdrawal $withdrawal): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $withdrawal->update([
            'status' => $data['status'],
            'note' => $data['note'] ?? null,
            'approved_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Withdrawal updated.');
    }
}