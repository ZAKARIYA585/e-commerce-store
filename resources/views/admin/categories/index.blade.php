@extends('layouts.admin')
@section('title', 'Categories')
@section('content')
@include('admin.partials.resource-header', ['title' => 'Categories', 'route' => route('admin.categories.create')])
<div class="card card-vintage p-3">
<table class="table align-middle"><thead><tr><th>Name</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($categories as $category)<tr><td>{{ $category->name }}</td><td>{{ $category->status ? 'Active' : 'Inactive' }}</td><td class="text-end"><a href="{{ route('admin.categories.edit',$category) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('admin.categories.destroy',$category) }}">@csrf @method('DELETE') <button class="btn btn-link text-danger">Delete</button></form></td></tr>@endforeach
</tbody></table>{{ $categories->links() }}</div>
@endsection
