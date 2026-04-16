@extends('layouts.admin', ['title' => 'Settings | Sportia Admin'])

@section('content')
    <div class="bg-white rounded-4 shadow-sm p-4" style="max-width: 760px;">
        <h1 class="h4 mb-4">Platform settings</h1>
        <form method="POST" action="{{ route('admin.settings.update') }}" class="row g-3">
            @csrf
            @method('PUT')
            <div class="col-md-6"><label class="form-label">Amount per game</label><input type="number" step="0.01"
                    name="amount_per_game" value="{{ $settings['amount_per_game'] }}" class="form-control rounded-4"></div>
            <div class="col-md-6"><label class="form-label">Paid games limit</label><input type="number"
                    name="paid_games_limit" value="{{ $settings['paid_games_limit'] }}" class="form-control rounded-4">
            </div>
            <div class="col-md-6"><label class="form-label">Minimum withdrawal</label><input type="number" step="0.01"
                    name="minimum_withdraw_amount" value="{{ $settings['minimum_withdraw_amount'] }}"
                    class="form-control rounded-4"></div>
            <div class="col-md-6"><label class="form-label">EasyPaisa number</label><input type="text"
                    name="easy_paisa_number" value="{{ $settings['easy_paisa_number'] }}" class="form-control rounded-4">
            </div>
            <div class="col-12"><button class="btn btn-dark rounded-4">Save settings</button></div>
        </form>
    </div>
@endsection
