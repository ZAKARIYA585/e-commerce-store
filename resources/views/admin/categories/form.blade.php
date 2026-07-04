@extends('layouts.admin')
@section('title', $category->exists ? 'Edit Category' : 'New Category')
@section('content')
<h1 class="h2 mb-4">{{ $category->exists ? 'Edit Category' : 'New Category' }}</h1>
<form method="POST" enctype="multipart/form-data" action="{{ $category->exists ? route('admin.categories.update',$category) : route('admin.categories.store') }}" class="card card-vintage p-4">
@csrf @if($category->exists) @method('PUT') @endif
@include('admin.partials.errors')
<div class="row g-3"><div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name',$category->name) }}" required></div><div class="col-md-6"><label class="form-label">Image</label><input type="file" name="image" class="form-control"></div><div class="col-md-6"><label class="form-label">Meta Title</label><input name="meta_title" class="form-control" value="{{ old('meta_title',$category->meta_title) }}"></div><div class="col-md-6"><label class="form-label">Meta Description</label><input name="meta_description" class="form-control" value="{{ old('meta_description',$category->meta_description) }}"></div><div class="col-12"><label><input type="checkbox" name="status" value="1" @checked(old('status',$category->status ?? true))> Active</label></div></div>
<button class="btn btn-vintage mt-4">Save</button>
</form>
@endsection
