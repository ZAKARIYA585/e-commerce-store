@extends('layouts.admin')
@section('title', 'Orders')
@section('content')
<h1 class="h2 mb-4">Orders</h1><div class="card card-vintage p-3"><table class="table"><thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>@foreach($orders as $order)<tr><td>{{ $order->order_number }}</td><td>{{ $order->user?->name ?? 'Guest' }}</td><td>{{ $order->status }}</td><td>{{ $order->grand_total }}</td><td class="text-end"><a href="{{ route('admin.orders.show',$order) }}">View</a></td></tr>@endforeach</tbody></table>{{ $orders->links() }}</div>
@endsection
