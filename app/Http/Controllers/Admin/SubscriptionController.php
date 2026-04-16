<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Services\SubscriptionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(): View
    {
        return view('admin.subscriptions.index', [
            'subscriptions' => Subscription::query()->with(['user', 'plan'])->latest()->paginate(20),
        ]);
    }

    public function update(Request $request, Subscription $subscription, SubscriptionService $subscriptionService): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,rejected'],
        ]);

        if ($data['status'] === 'active') {
            $subscriptionService->activateSubscription($subscription);
        } else {
            $subscription->update(['status' => 'rejected']);
        }

        Transaction::query()
            ->where('user_id', $subscription->user_id)
            ->where('plan_id', $subscription->plan_id)
            ->where('type', 'subscription')
            ->latest()
            ->first()?->update(['status' => $data['status']]);

        return back()->with('status', 'Subscription updated.');
    }
}