@extends('layouts.admin', ['title' => 'Plans | Sportia Admin'])

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="bg-white rounded-4 shadow-sm p-4">
                <h1 class="h5 mb-4">Create plan</h1>
                <form method="POST" action="{{ route('admin.plans.store') }}" class="d-grid gap-3">
                    @csrf
                    <input type="text" name="name" class="form-control rounded-4" placeholder="Plan name" required>
                    <input type="number" step="0.01" name="price" class="form-control rounded-4" placeholder="Price"
                        required>
                    <input type="number" name="number_of_games_per_day" class="form-control rounded-4"
                        placeholder="Paid games per day" required>
                    <input type="number" step="0.01" name="monthly_earning" class="form-control rounded-4"
                        placeholder="Monthly earning" required>
                    <label class="form-check"><input class="form-check-input" type="checkbox" name="is_active"
                            value="1" checked> <span class="form-check-label">Active</span></label>
                    <button class="btn btn-dark rounded-4">Create plan</button>
                </form>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="bg-white rounded-4 shadow-sm p-4">
                <h2 class="h5 mb-4">Existing plans</h2>
                <div class="d-grid gap-3">
                    @foreach ($plans as $plan)
                        <form method="POST" action="{{ route('admin.plans.update', $plan) }}" class="border rounded-4 p-3">
                            @csrf
                            @method('PUT')
                            <div class="row g-3 align-items-end">
                                <div class="col-md-3"><label class="form-label">Name</label><input type="text"
                                        name="name" class="form-control rounded-4" value="{{ $plan->name }}"></div>
                                <div class="col-md-2"><label class="form-label">Price</label><input type="number"
                                        step="0.01" name="price" class="form-control rounded-4"
                                        value="{{ $plan->price }}"></div>
                                <div class="col-md-2"><label class="form-label">Games/day</label><input type="number"
                                        name="number_of_games_per_day" class="form-control rounded-4"
                                        value="{{ $plan->number_of_games_per_day }}"></div>
                                <div class="col-md-3"><label class="form-label">Monthly earning</label><input type="number"
                                        step="0.01" name="monthly_earning" class="form-control rounded-4"
                                        value="{{ $plan->monthly_earning }}"></div>
                                <div class="col-md-1 form-check"><input class="form-check-input" type="checkbox"
                                        name="is_active" value="1" {{ $plan->is_active ? 'checked' : '' }}></div>
                                <div class="col-md-1"><button class="btn btn-sm btn-dark rounded-4">Save</button></div>
                            </div>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
