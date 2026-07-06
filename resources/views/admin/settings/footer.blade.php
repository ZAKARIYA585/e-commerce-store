@extends('layouts.admin')

@section('title', 'Footer')

@section('content')
<div class="mb-4">
    <div class="kicker">Storefront</div>
    <h1 class="h2 mb-0">Footer Settings</h1>
</div>

<form method="POST" action="{{ route('admin.footer.update') }}" enctype="multipart/form-data" class="card card-vintage p-4">
    @csrf
    @method('PATCH')
    @include('admin.partials.errors')

    <h2 class="h5 mb-3">Brand & Contact</h2>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label">Store Name</label>
            <input class="form-control" name="store_name" value="{{ old('store_name', $settings['store_name']['value'] ?? config('app.name')) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Logo</label>
            <input class="form-control" type="file" name="logo">
            @if(! empty($settings['logo']['value']))
                <div class="form-text">Current logo is used in the customer footer.</div>
            @endif
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" value="{{ old('email', $settings['email']['value'] ?? '') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input class="form-control" name="phone" value="{{ old('phone', $settings['phone']['value'] ?? '') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">Address</label>
            <textarea class="form-control" name="address" rows="3" required>{{ old('address', $settings['address']['value'] ?? '') }}</textarea>
        </div>
    </div>

    <h2 class="h5 mb-3">Footer Content</h2>
    <div class="row g-3 mb-4">
        <div class="col-12">
            <label class="form-label">Footer About</label>
            <textarea class="form-control" name="footer_about" rows="3">{{ old('footer_about', $settings['footer_about']['value'] ?? 'A warm retail general store for everyday household needs.') }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Copyright Text</label>
            <input class="form-control" name="copyright_text" value="{{ old('copyright_text', $settings['copyright_text']['value'] ?? 'All rights reserved.') }}">
        </div>
    </div>

    <h2 class="h5 mb-3">Social Links</h2>
    <div class="row g-3 mb-4">
        @php($socialLinks = $settings['social_links']['value'] ?? [])
        @foreach(['facebook','instagram','whatsapp','youtube'] as $network)
            <div class="col-md-6">
                <label class="form-label">{{ Str::headline($network) }} URL</label>
                <input class="form-control" name="social_links[{{ $network }}]" value="{{ old('social_links.'.$network, $socialLinks[$network] ?? '') }}">
            </div>
        @endforeach
    </div>

    <button class="btn btn-vintage">Save Footer</button>
</form>
@endsection
