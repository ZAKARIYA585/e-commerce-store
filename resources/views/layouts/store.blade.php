<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="@yield('meta_description', \App\Models\Setting::getValue('seo_description', 'Retail general store'))">
        <title>@yield('title', \App\Models\Setting::getValue('store_name', config('app.name')))</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-vintage sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ route('home') }}">{{ \App\Models\Setting::getValue('store_name', config('app.name')) }}</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div id="mainNav" class="collapse navbar-collapse">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                        <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Products</a></li>
                        @if(\App\Models\FeatureFlag::enabled('contact_form'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('contact.create') }}">Contact</a></li>
                        @endif
                        @if(\App\Models\FeatureFlag::enabled('cart'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}">Cart</a></li>
                        @endif
                        @auth
                            <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">Orders</a></li>
                            @if(auth()->user()->isAdmin())
                                <li class="nav-item"><a class="btn btn-sm btn-vintage" href="{{ route('admin.dashboard') }}">Admin</a></li>
                            @endif
                        @else
                            @if(\App\Models\FeatureFlag::enabled('login'))
                                <li class="nav-item"><a class="btn btn-sm btn-outline-vintage" href="{{ route('login') }}">Login</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
        @if(session('status'))
            <div class="container mt-3"><div class="alert alert-success">{{ session('status') }}</div></div>
        @endif
        @yield('content')
    </body>
</html>
