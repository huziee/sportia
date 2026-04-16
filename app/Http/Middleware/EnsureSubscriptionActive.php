<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureSubscriptionActive
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user || ! $user->activeSubscription) {
            return redirect()->route('profile')->with('warning', 'A valid subscription is required to request a withdrawal.');
        }

        return $next($request);
    }
}
