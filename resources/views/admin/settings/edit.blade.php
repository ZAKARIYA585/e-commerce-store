@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
<h1 class="h2 mb-4">Store Settings</h1>
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="card card-vintage p-4">
    @csrf @method('PATCH')
    <div class="row g-3">
        @foreach(['store_name','email','phone','address','gst_number','currency','tax_percentage','shipping_charges','smtp_host','smtp_port','google_map','seo_title','seo_description','theme_primary'] as $key)
            <div class="col-md-6">
                <label class="form-label">{{ Str::headline($key) }}</label>
                <input class="form-control" name="{{ $key }}" value="{{ old($key, $settings[$key]['value'] ?? '') }}">
            </div>
        @endforeach
        <div class="col-md-6"><label class="form-label">Logo</label><input class="form-control" type="file" name="logo"></div>
        <div class="col-md-6"><label class="form-label">Favicon</label><input class="form-control" type="file" name="favicon"></div>
        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" id="maintenance" @checked($settings['maintenance_mode']['value'] ?? false)><label class="form-check-label" for="maintenance">Maintenance Mode</label></div></div>
    </div>
    <button class="btn btn-vintage mt-4">Save Settings</button>
</form>
@endsection
