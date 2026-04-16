@extends('layouts.admin', ['title' => 'Leaderboard Report | Sportia Admin'])

@section('content')
    <div class="bg-white rounded-4 shadow-sm p-4">
        <h1 class="h4 mb-4">Leaderboard report</h1>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Game</th>
                        <th>User</th>
                        <th>Total Games</th>
                        <th>Wins</th>
                        <th>Losses</th>
                        <th>Draws</th>
                        <th>Points</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($boards as $board)
                        <tr>
                            <td class="text-capitalize">{{ str_replace('_', ' ', $board->game_type) }}</td>
                            <td>
                                @include('partials.avatar', [
                                    'user' => $board->user,
                                    'size' => 36,
                                    'showName' => true,
                                ])
                            </td>
                            <td>{{ $board->total_games }}</td>
                            <td>{{ $board->wins }}</td>
                            <td>{{ $board->losses }}</td>
                            <td>{{ $board->draws }}</td>
                            <td>{{ $board->points }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $boards->links() }}</div>
    </div>
@endsection
