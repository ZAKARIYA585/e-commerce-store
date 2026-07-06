@extends('layouts.admin')

@section('title', 'Brands')

@section('content')
@include('admin.partials.resource-header', ['title' => 'Brands', 'route' => route('admin.brands.create')])

<div class="card card-vintage p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($brands as $brand)
                    <tr>
                        <td>{{ $brand->name }}</td>
                        <td class="text-muted">{{ $brand->slug }}</td>
                        <td>
                            <span class="badge {{ $brand->status ? 'badge-stock' : 'badge-danger-vintage' }}">
                                {{ $brand->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-vintage" href="{{ route('admin.brands.edit', $brand) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('admin.brands.destroy', $brand) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No brands found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $brands->links() }}
</div>
@endsection
