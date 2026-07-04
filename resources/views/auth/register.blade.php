<x-guest-layout>
    <h1 class="h3 mb-4">Register</h1>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label class="form-label">Name</label><input class="form-control mb-3" name="name" value="{{ old('name') }}" required>
        <label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" required>
        <label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" required>
        <label class="form-label">Confirm Password</label><input class="form-control mb-3" type="password" name="password_confirmation" required>
        <button class="btn btn-vintage w-100">Register</button>
        @if(\App\Models\FeatureFlag::enabled('login'))<div class="mt-3 small"><a href="{{ route('login') }}">Already registered?</a></div>@endif
    </form>
</x-guest-layout>
