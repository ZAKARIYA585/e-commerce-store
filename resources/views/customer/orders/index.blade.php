@extends('layouts.store')
@section('title','Orders')
@section('content')
<section class="container py-5"><h1>Orders</h1><div class="card card-vintage p-3"><table class="table"><tbody>@foreach($orders as $order)<tr><td>{{ $order->order_number }}</td><td>{{ $order->status }}</td><td>₹{{ $order->grand_total }}</td><td><a href="{{ route('orders.show',$order) }}">View</a></td></tr>@endforeach</tbody></table>{{ $orders->links() }}</div></section>
@endsection
