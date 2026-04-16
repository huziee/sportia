<?php

namespace App\Services;

use App\Models\Subscription;
use Carbon\Carbon;

class SubscriptionService
{
    public function activateSubscription(Subscription $subscription): Subscription
    {
        $subscription->status = 'active';
        $subscription->approved_at = Carbon::now();
        $subscription->starts_at = Carbon::now();
        $subscription->ends_at = Carbon::now()->addMonth();
        $subscription->save();

        return $subscription;
    }

    public function isActive(Subscription $subscription): bool
    {
        if ($subscription->status !== 'active') {
            return false;
        }

        return $subscription->ends_at && $subscription->ends_at->isFuture();
    }
}
