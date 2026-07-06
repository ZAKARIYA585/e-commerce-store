@extends('layouts.admin')

@section('title', 'Advertisement Bar')

@section('content')
<div class="mb-4">
    <div class="kicker">Catalog</div>
    <h1 class="h2 mb-0">Advertisement Bar</h1>
</div>

<form method="POST" action="{{ route('admin.advertisement.update') }}" class="card card-vintage p-4">
    @csrf
    @method('PATCH')
    @include('admin.partials.errors')

    <div class="row g-3">
        <div class="col-12">
            <label class="form-check">
                <input class="form-check-input" type="checkbox" name="advertisement_enabled" value="1" @checked(old('advertisement_enabled', $settings['advertisement_enabled']['value'] ?? true))>
                <span class="form-check-label">Show advertisement bar on homepage</span>
            </label>
        </div>
        <div class="col-12">
            <label class="form-label">Advertisement Text</label>
            <input class="form-control" name="advertisement_text" value="{{ old('advertisement_text', $settings['advertisement_text']['value'] ?? 'Free delivery on orders above Rs. 999. Fresh deals every week.') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Advertisement Button Text</label>
            <input class="form-control" name="advertisement_button_text" value="{{ old('advertisement_button_text', $settings['advertisement_button_text']['value'] ?? 'Shop Deals') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Advertisement Button URL</label>
            <input class="form-control" name="advertisement_button_url" value="{{ old('advertisement_button_url', $settings['advertisement_button_url']['value'] ?? '/products?sort=latest') }}">
        </div>
    </div>

    <button class="btn btn-vintage mt-4">Save Advertisement Bar</button>
</form>
@endsection
