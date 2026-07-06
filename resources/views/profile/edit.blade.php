@extends('layouts.store')

@section('title', 'Profile')

@section('content')
<section class="container py-5">
    <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-center mb-4">
        <div>
            <div class="kicker">Account</div>
            <h1 class="mb-1">Profile Settings</h1>
            <p class="text-muted mb-0">Manage your personal details and password.</p>
        </div>
        <div class="card card-vintage px-3 py-2 d-inline-flex flex-row align-items-center gap-2">
            <span class="profile-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            <div>
                <strong>{{ $user->name }}</strong>
                <div class="small text-muted">{{ Str::headline($user->role) }}</div>
            </div>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success">{{ Str::headline(str_replace('-', ' ', session('status'))) }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-vintage p-4">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="col-lg-5">
            <div id="update-password" class="card card-vintage p-4 mb-4">
                @include('profile.partials.update-password-form')
            </div>

            <div class="card card-vintage p-4 border-danger-subtle">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</section>
@endsection
