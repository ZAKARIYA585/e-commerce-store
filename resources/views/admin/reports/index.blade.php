@extends('layouts.admin')
@section('title', 'Reports')
@section('content')
<div class="d-flex justify-content-between mb-4"><h1 class="h2">Reports</h1><div><a class="btn btn-outline-vintage" href="{{ route('admin.reports.export','excel') }}">Excel CSV</a> <a class="btn btn-outline-vintage" href="{{ route('admin.reports.export','pdf') }}">PDF Export</a></div></div>
<div class="row g-3 mb-4"><div class="col-md-3"><div class="card card-vintage p-3"><div>Sales</div><div class="h3">{{ $sales }}</div></div></div><div class="col-md-3"><div class="card card-vintage p-3"><div>Orders</div><div class="h3">{{ $orders }}</div></div></div><div class="col-md-3"><div class="card card-vintage p-3"><div>Customers</div><div class="h3">{{ $customers }}</div></div></div></div>
<div class="card card-vintage p-3"><h2 class="h5">Top Products</h2><table class="table"><tbody>@foreach($products as $product)<tr><td>{{ $product->name }}</td><td>{{ $product->sold_quantity }} sold</td></tr>@endforeach</tbody></table></div>
@endsection
