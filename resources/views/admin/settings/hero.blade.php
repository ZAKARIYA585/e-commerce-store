@extends('layouts.admin')

@section('title', 'Homepage Hero')

@section('content')
<div class="mb-4">
    <div class="kicker">Catalog</div>
    <h1 class="h2 mb-0">Homepage Hero</h1>
</div>

<form method="POST" action="{{ route('admin.hero.update') }}" class="card card-vintage p-4">
    @csrf
    @method('PATCH')
    @include('admin.partials.errors')

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Hero Kicker</label>
            <input class="form-control" name="hero_kicker" value="{{ old('hero_kicker', $settings['hero_kicker']['value'] ?? 'Retail General Store') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Hero Button Text</label>
            <input class="form-control" name="hero_button_text" value="{{ old('hero_button_text', $settings['hero_button_text']['value'] ?? 'Shop Now') }}">
        </div>
        <div class="col-12">
            <label class="form-label">Hero Title</label>
            <input class="form-control" name="hero_title" value="{{ old('hero_title', $settings['hero_title']['value'] ?? 'Daily essentials with old-world care.') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">Hero Subtitle</label>
            <textarea class="form-control" name="hero_subtitle" rows="3">{{ old('hero_subtitle', $settings['hero_subtitle']['value'] ?? '') }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Hero Button URL</label>
            <input class="form-control" name="hero_button_url" value="{{ old('hero_button_url', $settings['hero_button_url']['value'] ?? '/products') }}">
            <div class="form-text">Use a local path like /products or a full URL.</div>
        </div>
    </div>

    <button class="btn btn-vintage mt-4">Save Hero</button>
</form>
@endsection
