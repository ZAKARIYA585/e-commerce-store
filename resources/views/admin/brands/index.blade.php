@extends('layouts.admin')
@section('title', 'Brands')
@section('content')
@include('admin.partials.resource-header', ['title' => 'Brands', 'route' => route('admin.brands.create')])
<div class="card card-vintage p-3"><table class="table align-middle"><thead><tr><th>Name</th><th>Status</th><th></th></tr></thead><tbody>@foreach($brands as $brand)<tr><td>{{ $brand->name }}</td><td>{{ $brand->status ? 'Active' : 'Inactive' }}</td><td class="text-end"><a href="{{ route('admin.brands.edit',$brand) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('admin.brands.destroy',$brand) }}">@csrf @method('DELETE') <button class="btn btn-link text-danger">Delete</button></form></td></tr>@endforeach</tbody></table>{{ $brands->links() }}</div>
@endsection
