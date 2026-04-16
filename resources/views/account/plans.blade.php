@extends('layouts.app', ['title' => 'Plans | Sportia'])

@section('content')
    <div class="row g-4 fade-up">
        <div class="col-lg-4">
            <div class="clay-card p-4 h-100">
                <div class="text-uppercase small text-secondary">Manual payment</div>
                <h2 class="font-display h4 mt-2">EasyPaisa number</h2>
                <div class="display-6 font-display">{{ $easyPaisaNumber }}</div>
                <p class="text-secondary mt-3 mb-0">Upload a payment screenshot after sending the selected plan amount. Admin
                    approval activates the subscription.</p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="row g-4">
                @foreach ($plans as $plan)
                    <div class="col-md-6">
                        <div class="clay-card p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h3 class="font-display h4 mb-0">{{ $plan->name }}</h3>
                                @if ($activeSubscription && $activeSubscription->plan_id === $plan->id)
                                    <span class="badge text-bg-success rounded-pill">Active</span>
                                @endif
                            </div>
                            <p class="text-secondary">{{ $plan->number_of_games_per_day }} paid games per day</p>
                            <div class="mb-3 fw-bold">Rs. {{ number_format($plan->price, 2) }}</div>
                            <form method="POST" action="{{ route('plans.subscribe', $plan) }}"
                                enctype="multipart/form-data" class="d-grid gap-3">
                                @csrf
                                <input type="file" name="payment_proof" class="form-control rounded-4" required>
                                <button class="btn clay-button is-accent">Submit payment proof</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($pendingSubscription)
                <div class="alert alert-info mt-4 rounded-4 border-0">You already have a pending subscription request under
                    review.</div>
            @endif
        </div>
    </div>
@endsection
