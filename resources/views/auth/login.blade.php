<x-guest-layout>
    <h1 class="h3 mb-4">Login</h1>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label class="form-label">Email</label>
        <input class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" required autofocus>
        <label class="form-label">Password</label>
        <input class="form-control mb-3" type="password" name="password" required>
        @if(\App\Models\FeatureFlag::enabled('remember_me'))
            <label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember"> <span class="form-check-label">Remember me</span></label>
        @endif
        <button class="btn btn-vintage w-100">Log in</button>
        <div class="d-flex justify-content-between mt-3 small">
            @if(\App\Models\FeatureFlag::enabled('forgot_password'))<a href="{{ route('password.request') }}">Forgot password?</a>@endif
            @if(\App\Models\FeatureFlag::enabled('registration'))<a href="{{ route('register') }}">Create account</a>@endif
        </div>
    </form>
</x-guest-layout>
