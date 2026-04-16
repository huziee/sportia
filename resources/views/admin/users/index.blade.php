@extends('layouts.admin', ['title' => 'Users | Sportia Admin'])

@section('content')
    <div class="bg-white rounded-4 shadow-sm p-4">
        <h1 class="h4 mb-4">Manage users</h1>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Subscription</th>
                        <th>Admin</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                @include('partials.avatar', [
                                    'user' => $user,
                                    'size' => 36,
                                    'showName' => true,
                                ])
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->activeSubscription?->plan?->name ?? 'None' }}</td>
                            <td>{{ $user->is_admin ? 'Yes' : 'No' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.users.update', $user) }}"
                                    class="row row-cols-lg-auto g-2 align-items-center">
                                    @csrf
                                    @method('PUT')
                                    <div class="col"><input class="form-control form-control-sm rounded-4" type="text"
                                            name="name" value="{{ $user->name }}"></div>
                                    <div class="col"><input class="form-control form-control-sm rounded-4" type="email"
                                            name="email" value="{{ $user->email }}"></div>
                                    <div class="col form-check ms-3"><input class="form-check-input" type="checkbox"
                                            name="is_admin" value="1" {{ $user->is_admin ? 'checked' : '' }}></div>
                                    <div class="col"><button class="btn btn-sm btn-dark rounded-4">Save</button></div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $users->links() }}</div>
    </div>
@endsection
