@extends('layouts.admin')

@section('title', 'Users')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <div class="kicker">Access Control</div>
        <h1 class="h2 mb-0">Users</h1>
    </div>
    <a class="btn btn-vintage" href="{{ route('admin.users.create') }}">Add Admin / Customer</a>
</div>

<form class="card card-vintage p-3 mb-4">
    <div class="row g-3">
        <div class="col-md-6">
            <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search name, email, phone">
        </div>
        <div class="col-md-3">
            <select class="form-select" name="role">
                <option value="">All Roles</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                <option value="customer" @selected(request('role') === 'customer')>Customer</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-outline-vintage w-100">Filter</button>
        </div>
    </div>
</form>

<div class="card card-vintage p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <span class="profile-avatar me-2">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            {{ $user->name }}
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?: '-' }}</td>
                        <td>{{ Str::headline($user->role) }}</td>
                        <td>
                            <span class="badge {{ $user->is_active ? 'badge-stock' : 'badge-danger-vintage' }}">
                                {{ $user->is_active ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-vintage" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                            @if($user->is_active)
                                <form class="d-inline" method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Disable</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</div>
@endsection
