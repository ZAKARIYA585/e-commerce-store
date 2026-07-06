<section>
    <div class="mb-4">
        <div class="kicker">Identity</div>
        <h2 class="h4 mb-1">Profile Information</h2>
        <p class="text-muted mb-0">Update your account name and email address.</p>
    </div>

    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="alert alert-warning mt-3 mb-0">
                    Your email address is unverified.
                    <button form="send-verification" class="btn btn-sm btn-outline-vintage ms-2">Resend verification</button>
                </div>

                @if (session('status') === 'verification-link-sent')
                    <div class="alert alert-success mt-3 mb-0">A new verification link has been sent to your email address.</div>
                @endif
            @endif
        </div>

        <button class="btn btn-vintage">Save Profile</button>
    </form>
</section>
