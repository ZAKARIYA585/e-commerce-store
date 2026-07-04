@extends('layouts.admin')
@section('title', $order->order_number)
@section('content')
<h1 class="h2 mb-4">{{ $order->order_number }}</h1><div class="row g-4"><div class="col-lg-8"><div class="card card-vintage p-3"><table class="table"><thead><tr><th>Product</th><th>Qty</th><th>Total</th></tr></thead><tbody>@foreach($order->items as $item)<tr><td>{{ $item->product_name }}</td><td>{{ $item->quantity }}</td><td>{{ $item->line_total }}</td></tr>@endforeach</tbody></table></div></div><div class="col-lg-4"><form method="POST" action="{{ route('admin.orders.update',$order) }}" class="card card-vintage p-3">@csrf @method('PATCH')<label class="form-label">Status</label><select name="status" class="form-select">@foreach(['pending','confirmed','processing','shipped','delivered','cancelled','refund_requested'] as $status)<option @selected($order->status==$status)>{{ $status }}</option>@endforeach</select><button class="btn btn-vintage mt-3">Update</button></form></div></div>
@endsection
