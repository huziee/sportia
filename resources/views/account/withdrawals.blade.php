@extends('layouts.app', ['title' => 'Withdrawals | Sportia'])

@section('content')
    <div class="row g-4 fade-up">
        <div class="col-lg-5">
            <div class="clay-card p-4">
                <div class="text-uppercase small text-secondary">Request withdrawal</div>
                <h2 class="font-display h4 mt-2">Manual EasyPaisa payout</h2>
                <p class="text-secondary">Admin reviews each request manually and marks approved transfers after payout.</p>
                <form method="POST" action="{{ route('withdrawals.store') }}" class="d-grid gap-3 mt-4">
                    @csrf
                    <div>
                        <label class="form-label">Amount</label>
                        <input type="number" step="0.01" min="1" name="amount" class="clay-input" required>
                    </div>
                    <div>
                        <label class="form-label">Note</label>
                        <textarea name="note" class="form-control rounded-4" rows="3"></textarea>
                    </div>
                    <button class="btn clay-button is-accent" {{ $canWithdraw ? '' : 'disabled' }}>Submit request</button>
                </form>
                @unless ($canWithdraw)
                    <div class="small text-danger mt-3">Minimum withdrawal threshold has not been met yet.</div>
                @endunless
            </div>
        </div>
        <div class="col-lg-7">
            <div class="clay-card p-4">
                <div class="text-uppercase small text-secondary">Request history</div>
                <div class="table-responsive mt-3">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Note</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($requests as $request)
                                <tr>
                                    <td>Rs. {{ number_format($request->amount, 2) }}</td>
                                    <td><span
                                            class="badge rounded-pill text-bg-{{ $request->status === 'approved' ? 'success' : ($request->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($request->status) }}</span>
                                    </td>
                                    <td>{{ $request->note ?: '-' }}</td>
                                    <td>{{ $request->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-5">No withdrawal requests yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
