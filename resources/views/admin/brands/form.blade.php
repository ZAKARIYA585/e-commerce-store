@extends('layouts.admin')
@section('title', $brand->exists ? 'Edit Brand' : 'New Brand')
@section('content')
<h1 class="h2 mb-4">{{ $brand->exists ? 'Edit Brand' : 'New Brand' }}</h1>
<form method="POST" enctype="multipart/form-data" action="{{ $brand->exists ? route('admin.brands.update',$brand) : route('admin.brands.store') }}" class="card card-vintage p-4">
@csrf @if($brand->exists) @method('PUT') @endif @include('admin.partials.errors')
<div class="row g-3"><div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name',$brand->name) }}" required></div><div class="col-md-6"><label class="form-label">Logo</label><input type="file" name="logo" class="form-control"></div><div class="col-12"><label><input type="checkbox" name="status" value="1" @checked(old('status',$brand->status ?? true))> Active</label></div></div><button class="btn btn-vintage mt-4">Save</button>
</form>
@endsection
