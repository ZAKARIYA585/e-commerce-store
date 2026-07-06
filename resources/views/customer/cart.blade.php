@extends('layouts.store')

@section('title', 'Cart')

@section('content')
<section class="container py-5">
    <h1 class="mb-4">Cart</h1>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-vintage p-3">
                <div class="table-responsive">
                    <table class="table cart-table align-middle mb-0">
                        <tbody>
                            @forelse($totals['items'] as $item)
                                <tr>
                                    <td class="fw-bold">{{ $item->product->name }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('cart.update', $item) }}" class="cart-quantity-form">
                                            @csrf
                                            @method('PATCH')
                                            <input class="form-control cart-qty-input" type="number" name="quantity" value="{{ $item->quantity }}" min="1">
                                            <button class="btn btn-sm btn-outline-vintage">Update</button>
                                        </form>
                                    </td>
                                    <td class="fw-bold text-end">₹{{ number_format($item->lineTotal(), 2) }}</td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center text-muted py-4">Your cart is empty.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-vintage p-3">
                <form method="POST" action="{{ route('cart.coupon') }}" class="d-flex gap-2 mb-3">
                    @csrf
                    <input class="form-control" name="coupon_code" placeholder="Coupon">
                    <button class="btn btn-outline-vintage">Apply</button>
                </form>

                @foreach(['subtotal', 'discount', 'tax', 'shipping', 'grand_total'] as $row)
                    <div class="d-flex justify-content-between">
                        <span>{{ Str::headline($row) }}</span>
                        <strong>₹{{ number_format($totals[$row], 2) }}</strong>
                    </div>
                @endforeach

                <a class="btn btn-vintage mt-3" href="{{ route('checkout.create') }}">Checkout</a>
            </div>
        </div>
    </div>
</section>
@endsection
