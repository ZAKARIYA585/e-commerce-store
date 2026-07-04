@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="kicker">Operations</div><h1 class="h2 mb-0">Dashboard</h1></div>
</div>
<div class="row g-3 mb-4">
    @foreach([
        'Revenue' => number_format($revenue, 2), 'Orders' => $orders, 'Pending' => $pendingOrders,
        'Delivered' => $deliveredOrders, 'Customers' => $customers, 'Products' => $products,
        'Categories' => $categories, 'Brands' => $brands, 'Coupons' => $coupons,
        'Low Stock' => $lowStock, 'Out Of Stock' => $outOfStock,
    ] as $label => $value)
        <div class="col-sm-6 col-xl-3"><div class="card card-vintage stat-card p-3"><div class="text-muted small">{{ $label }}</div><div class="h3 mb-0">{{ $value }}</div></div></div>
    @endforeach
</div>
<div class="row g-4">
    <div class="col-lg-4">@include('admin.partials.simple-list', ['title' => 'Latest Orders', 'items' => $latestOrders->map(fn($o) => $o->order_number.' - '.$o->status)])</div>
    <div class="col-lg-4">@include('admin.partials.simple-list', ['title' => 'Latest Customers', 'items' => $latestCustomers->pluck('name')])</div>
    <div class="col-lg-4">@include('admin.partials.simple-list', ['title' => 'Latest Products', 'items' => $latestProducts->pluck('name')])</div>
</div>
@endsection
