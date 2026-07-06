@extends('layouts.admin')

@section('title', $user->exists ? 'Edit User' : 'Add User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="kicker">Access Control</div>
        <h1 class="h2 mb-0">{{ $user->exists ? 'Edit User' : 'Add Admin / Customer' }}</h1>
    </div>
    <a class="btn btn-outline-vintage" href="{{ route('admin.users.index') }}">Back</a>
</div>

<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card card-vintage p-4">
    @csrf
    @if($user->exists)
        @method('PUT')
    @endif

    @include('admin.partials.errors')

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Name</label>
            <input class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input class="form-control" name="phone" value="{{ old('phone', $user->phone) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Role</label>
            <select class="form-select" name="role" required>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                <option value="customer" @selected(old('role', $user->role ?: 'customer') === 'customer')>Customer</option>
            </select>
            <div class="form-text">Super Admin role is protected and cannot be assigned from this form.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label">{{ $user->exists ? 'New Password' : 'Password' }}</label>
            <input class="form-control" type="password" name="password" @required(! $user->exists)>
            @if($user->exists)
                <div class="form-text">Leave blank to keep current password.</div>
            @endif
        </div>
        <div class="col-md-6">
            <label class="form-label">Confirm Password</label>
            <input class="form-control" type="password" name="password_confirmation" @required(! $user->exists)>
        </div>
        <div class="col-12">
            <label class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true))>
                <span class="form-check-label">Active user</span>
            </label>
        </div>
    </div>

    <button class="btn btn-vintage mt-4">{{ $user->exists ? 'Update User' : 'Create User' }}</button>
</form>
@endsection
