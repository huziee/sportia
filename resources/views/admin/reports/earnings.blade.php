@extends('layouts.admin', ['title' => 'Earnings Logs | Sportia Admin'])

@section('content')
    <div class="bg-white rounded-4 shadow-sm p-4">
        <h1 class="h4 mb-4">Earnings logs</h1>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Game</th>
                        <th>Result</th>
                        <th>Earned</th>
                        <th>Earning Game</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td>
                                @include('partials.avatar', [
                                    'user' => $log->user,
                                    'size' => 36,
                                    'showName' => true,
                                ])
                            </td>
                            <td class="text-capitalize">{{ str_replace('_', ' ', $log->game_type) }}</td>
                            <td>{{ ucfirst($log->result) }}</td>
                            <td>Rs. {{ number_format($log->earned_amount, 2) }}</td>
                            <td>{{ $log->is_earning ? 'Yes' : 'No' }}</td>
                            <td>{{ $log->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $logs->links() }}</div>
    </div>
@endsection
