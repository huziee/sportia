<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends \App\Http\Controllers\Controller
{
    public function index(): View
    {
        return view('account.plans', [
            'plans' => Plan::query()->where('is_active', true)->orderBy('price')->get(),
            'easyPaisaNumber' => Setting::get('easy_paisa_number', 'Not configured'),
            'activeSubscription' => auth()->user()->activeSubscription,
            'pendingSubscription' => auth()->user()->subscriptions()->where('status', 'pending')->latest()->first(),
        ]);
    }

    public function store(Request $request, Plan $plan): RedirectResponse
    {
        $data = $request->validate([
            'payment_proof' => ['required', 'image', 'max:4096'],
        ]);

        $proofPath = $request->file('payment_proof')->store('payments', 'public');

        $subscription = Subscription::query()->create([
            'user_id' => $request->user()->id,
            'plan_id' => $plan->id,
            'status' => 'pending',
            'payment_proof_path' => $proofPath,
        ]);

        Transaction::query()->create([
            'user_id' => $request->user()->id,
            'plan_id' => $plan->id,
            'amount' => $plan->price,
            'proof_path' => $proofPath,
            'status' => 'pending',
            'type' => 'subscription',
        ]);

        return redirect()->route('plans.index')->with('status', 'Subscription request submitted for admin approval.');
    }
}