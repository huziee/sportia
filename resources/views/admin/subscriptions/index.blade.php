@extends('layouts.admin', ['title' => 'Subscriptions | Sportia Admin'])

@section('content')
    <div class="bg-white rounded-4 shadow-sm p-4">
        <h1 class="h4 mb-4">Review subscriptions</h1>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Proof</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subscriptions as $subscription)
                        <tr>
                            <td>
                                @include('partials.avatar', [
                                    'user' => $subscription->user,
                                    'size' => 36,
                                    'showName' => true,
                                ])
                            </td>
                            <td>{{ $subscription->plan->name }}</td>
                            <td>{{ ucfirst($subscription->status) }}</td>
                            <td>
                                @if ($subscription->payment_proof_path)
                                    <a href="{{ asset('storage/' . $subscription->payment_proof_path) }}" target="_blank">View
                                        proof</a>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.subscriptions.update', $subscription) }}"
                                    class="d-flex gap-2">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-sm btn-success rounded-4" name="status"
                                        value="active">Approve</button>
                                    <button class="btn btn-sm btn-outline-danger rounded-4" name="status"
                                        value="rejected">Reject</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $subscriptions->links() }}</div>
    </div>
@endsection
