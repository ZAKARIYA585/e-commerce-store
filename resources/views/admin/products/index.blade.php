@extends('layouts.admin')

@section('title', 'Products')

@section('content')
@include('admin.partials.resource-header', ['title' => 'Products', 'route' => route('admin.products.create')])

<div class="card card-vintage p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            {{ $product->name }}
                            <div class="small text-muted">{{ $product->sku }}</div>
                        </td>
                        <td>{{ $product->category?->name ?: '-' }}</td>
                        <td>
                            ₹{{ number_format($product->effectivePrice(), 2) }}
                            @if($product->discount_price)
                                <div class="small text-muted text-decoration-line-through">₹{{ number_format($product->price, 2) }}</div>
                            @endif
                        </td>
                        <td>
                            @if($product->isOutOfStock())
                                <span class="badge badge-danger-vintage">Out of Stock</span>
                            @elseif($product->isLowStock())
                                <span class="badge text-bg-warning">Low: {{ $product->stock }}</span>
                            @else
                                <span class="badge badge-stock">{{ $product->stock }} Available</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $product->status ? 'badge-stock' : 'badge-danger-vintage' }}">
                                {{ $product->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-end">
                            @if($product->trashed())
                                <form method="POST" action="{{ route('admin.products.restore', $product->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-vintage">Restore</button>
                                </form>
                            @else
                                <a class="btn btn-sm btn-outline-vintage" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.products.destroy', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Trash</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div>
@endsection
