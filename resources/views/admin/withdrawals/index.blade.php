@extends('layouts.admin', ['title' => 'Withdrawals | Sportia Admin'])

@section('content')
    <div class="bg-white rounded-4 shadow-sm p-4">
        <h1 class="h4 mb-4">Withdrawal requests</h1>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Note</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($withdrawals as $withdrawal)
                        <tr>
                            <td>
                                @include('partials.avatar', [
                                    'user' => $withdrawal->user,
                                    'size' => 36,
                                    'showName' => true,
                                ])
                            </td>
                            <td>Rs. {{ number_format($withdrawal->amount, 2) }}</td>
                            <td>{{ ucfirst($withdrawal->status) }}</td>
                            <td>{{ $withdrawal->note ?: '-' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.withdrawals.update', $withdrawal) }}"
                                    class="d-grid gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="note" class="form-control form-control-sm rounded-4"
                                        placeholder="Admin note">
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-success rounded-4" name="status"
                                            value="approved">Approve</button>
                                        <button class="btn btn-sm btn-outline-danger rounded-4" name="status"
                                            value="rejected">Reject</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $withdrawals->links() }}</div>
    </div>
@endsection
