@extends('layouts.store')
@section('title','Invoice '.$order->order_number)
@section('content')
<section class="container py-5"><div class="card card-vintage p-5"><div class="d-flex justify-content-between"><div><h1>Invoice</h1><p>{{ $order->order_number }}</p></div><div class="text-end"><h2 class="h5">{{ \App\Models\Setting::getValue('store_name') }}</h2><p>{{ \App\Models\Setting::getValue('gst_number') }}</p></div></div><table class="table mt-4"><thead><tr><th>Product</th><th>Qty</th><th>Total</th></tr></thead><tbody>@foreach($order->items as $item)<tr><td>{{ $item->product_name }}</td><td>{{ $item->quantity }}</td><td>{{ $item->line_total }}</td></tr>@endforeach</tbody></table><div class="text-end">GST {{ $order->tax_total }}<br>Shipping {{ $order->shipping_total }}<br><strong>Grand Total {{ $order->grand_total }}</strong></div></div></section>
@endsection
