@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<div class="mb-4">
    <div class="kicker">Configuration</div>
    <h1 class="h2 mb-0">Store Settings</h1>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="card card-vintage p-4">
    @csrf
    @method('PATCH')
    @include('admin.partials.errors')

    <h2 class="h5 mb-3">General</h2>
    <div class="row g-3 mb-4">
        @foreach(['store_name','email','phone','address','gst_number','currency','tax_percentage','shipping_charges','smtp_host','smtp_port','google_map','seo_title','seo_description','theme_primary'] as $key)
            <div class="col-md-6">
                <label class="form-label">{{ Str::headline($key) }}</label>
                <input class="form-control" name="{{ $key }}" value="{{ old($key, $settings[$key]['value'] ?? '') }}">
            </div>
        @endforeach
        <div class="col-md-6">
            <label class="form-label">Logo</label>
            <input class="form-control" type="file" name="logo">
        </div>
        <div class="col-md-6">
            <label class="form-label">Favicon</label>
            <input class="form-control" type="file" name="favicon">
        </div>
    </div>

    <h2 class="h5 mb-3">Maintenance</h2>
    <div class="row g-3 mb-4">
        <div class="col-12">
            <label class="form-check">
                <input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" id="maintenance" @checked(old('maintenance_mode', $settings['maintenance_mode']['value'] ?? false))>
                <span class="form-check-label">Maintenance Mode</span>
            </label>
        </div>
        <div class="col-12">
            <label class="form-label">Maintenance Message</label>
            <textarea class="form-control" name="maintenance_message" rows="3">{{ old('maintenance_message', $settings['maintenance_message']['value'] ?? 'We are improving the store experience. Please check back shortly.') }}</textarea>
        </div>
    </div>

    <button class="btn btn-vintage">Save Settings</button>
</form>
@endsection
