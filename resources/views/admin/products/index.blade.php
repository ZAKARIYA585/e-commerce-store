@extends('layouts.admin')
@section('title', 'Products')
@section('content')
@include('admin.partials.resource-header', ['title' => 'Products', 'route' => route('admin.products.create')])
<div class="card card-vintage p-3"><table class="table align-middle"><thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($products as $product)<tr><td>{{ $product->name }}<div class="small text-muted">{{ $product->sku }}</div></td><td>{{ $product->category?->name }}</td><td>{{ $product->discount_price ?: $product->price }}</td><td>{{ $product->stock }}</td><td>{{ $product->status ? 'Active' : 'Inactive' }}</td><td class="text-end">@if($product->trashed())<form method="POST" action="{{ route('admin.products.restore',$product->id) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-vintage">Restore</button></form>@else<a href="{{ route('admin.products.edit',$product) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('admin.products.destroy',$product) }}">@csrf @method('DELETE') <button class="btn btn-link text-danger">Trash</button></form>@endif</td></tr>@endforeach
</tbody></table>{{ $products->links() }}</div>
@endsection
