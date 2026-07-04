@extends('layouts.admin')
@section('title', 'Coupons')
@section('content')
@include('admin.partials.resource-header', ['title' => 'Coupons', 'route' => route('admin.coupons.create')])
<div class="card card-vintage p-3"><table class="table"><thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Used</th><th></th></tr></thead><tbody>@foreach($coupons as $coupon)<tr><td>{{ $coupon->code }}</td><td>{{ $coupon->type }}</td><td>{{ $coupon->value }}</td><td>{{ $coupon->used_count }}/{{ $coupon->usage_limit ?? '∞' }}</td><td class="text-end"><a href="{{ route('admin.coupons.edit',$coupon) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('admin.coupons.destroy',$coupon) }}">@csrf @method('DELETE')<button class="btn btn-link text-danger">Delete</button></form></td></tr>@endforeach</tbody></table>{{ $coupons->links() }}</div>
@endsection
