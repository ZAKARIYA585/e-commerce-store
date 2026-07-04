@extends('layouts.store')
@section('title',$order->order_number)
@section('content')
<section class="container py-5"><div class="d-flex justify-content-between"><h1>{{ $order->order_number }}</h1><a class="btn btn-outline-vintage" href="{{ route('orders.invoice',$order) }}">Invoice</a></div><div class="card card-vintage p-3"><table class="table"><tbody>@foreach($order->items as $item)<tr><td>{{ $item->product_name }}</td><td>{{ $item->quantity }}</td><td>₹{{ $item->line_total }}</td></tr>@endforeach</tbody></table><div class="text-end h4">Total ₹{{ $order->grand_total }}</div></div></section>
@endsection
