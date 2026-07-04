<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-vintage">
            <div class="container-fluid px-4">
                <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">Store Admin</a>
                <div class="ms-auto d-flex align-items-center gap-3">
                    <a href="{{ route('home') }}">Storefront</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-vintage">Logout</button></form>
                </div>
            </div>
        </nav>
        <div class="container-fluid">
            <div class="row">
                <aside class="col-lg-2 sidebar-vintage p-3">
                    <nav class="nav flex-column gap-1">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                        <a class="nav-link" href="{{ route('admin.categories.index') }}">Categories</a>
                        <a class="nav-link" href="{{ route('admin.brands.index') }}">Brands</a>
                        <a class="nav-link" href="{{ route('admin.products.index') }}">Products</a>
                        <a class="nav-link" href="{{ route('admin.orders.index') }}">Orders</a>
                        @if(\App\Models\FeatureFlag::enabled('coupons'))<a class="nav-link" href="{{ route('admin.coupons.index') }}">Coupons</a>@endif
                        @if(\App\Models\FeatureFlag::enabled('reports'))<a class="nav-link" href="{{ route('admin.reports.index') }}">Reports</a>@endif
                        @if(auth()->user()->isSuperAdmin())
                            <a class="nav-link" href="{{ route('admin.features.index') }}">Features</a>
                            <a class="nav-link" href="{{ route('admin.settings.edit') }}">Settings</a>
                        @endif
                    </nav>
                </aside>
                <main class="col-lg-10 p-4">
                    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
