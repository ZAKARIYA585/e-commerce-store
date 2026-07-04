@extends('layouts.admin')
@section('title', 'Feature Settings')
@section('content')
<h1 class="h2 mb-4">Feature Settings</h1>
<form method="POST" action="{{ route('admin.features.update') }}" class="card card-vintage p-4">
    @csrf @method('PATCH')
    <div class="row g-4">
        @foreach($groups as $group => $flags)
            <div class="col-lg-4">
                <h2 class="h5 text-capitalize">{{ str_replace('_', ' ', $group) }}</h2>
                @foreach($flags as $flag)
                    <div class="form-check form-switch py-1">
                        <input class="form-check-input" type="checkbox" name="features[{{ $flag->key }}]" value="1" id="flag-{{ $flag->key }}" @checked($flag->enabled)>
                        <label class="form-check-label" for="flag-{{ $flag->key }}">{{ $flag->name }}</label>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
    <div class="mt-4"><button class="btn btn-vintage">Save Features</button></div>
</form>
@endsection
