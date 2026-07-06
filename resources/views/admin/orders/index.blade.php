@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<div class="mb-4">
    <div class="kicker">Sales</div>
    <h1 class="h2 mb-0">Orders</h1>
</div>

<div class="card card-vintage p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->user?->name ?? 'Guest' }}</td>
                        <td>
                            <span class="badge {{ in_array($order->status, ['delivered', 'shipped'], true) ? 'badge-stock' : ($order->status === 'cancelled' ? 'badge-danger-vintage' : 'text-bg-warning') }}">
                                {{ Str::headline($order->status) }}
                            </span>
                        </td>
                        <td>₹{{ number_format($order->grand_total, 2) }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-vintage" href="{{ route('admin.orders.show', $order) }}">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection
