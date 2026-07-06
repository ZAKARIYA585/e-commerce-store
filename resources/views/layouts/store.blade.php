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
        @php
            $cartCount = 0;
            if (\App\Models\FeatureFlag::enabled('cart')) {
                $cartCount = \App\Models\CartItem::query()
                    ->where(function ($query): void {
                        auth()->check()
                            ? $query->where('user_id', auth()->id())
                            : $query->where('session_id', session()->getId());
                    })
                    ->sum('quantity');
            }
        @endphp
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
                            <li class="nav-item">
                                <a class="nav-link cart-nav-link" href="{{ route('cart.index') }}">
                                    Cart
                                    @if($cartCount > 0)
                                        <span class="cart-count-badge">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                                    @endif
                                </a>
                            </li>
                        @endif
                        @auth
                            @if(auth()->user()->isAdmin())
                                <li class="nav-item"><a class="btn btn-sm btn-vintage" href="{{ route('admin.dashboard') }}">Admin</a></li>
                            @endif
                            <li class="nav-item dropdown">
                                <a class="profile-toggle dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                    <span>{{ auth()->user()->name }}</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    @if(\App\Models\FeatureFlag::enabled('profile_update'))
                                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}#update-password">Change Password</a></li>
                                    @endif
                                    <li><a class="dropdown-item" href="{{ route('orders.index') }}">My Orders</a></li>
                                    @if(\App\Models\FeatureFlag::enabled('wishlist'))
                                        <li><a class="dropdown-item" href="{{ route('wishlist.index') }}">Wishlist</a></li>
                                    @endif
                                    @if(\App\Models\FeatureFlag::enabled('cart'))
                                        <li><a class="dropdown-item" href="{{ route('cart.index') }}">Cart</a></li>
                                    @endif
                                    @if(\App\Models\FeatureFlag::enabled('coupons') && \App\Models\FeatureFlag::enabled('cart'))
                                        <li><a class="dropdown-item" href="{{ route('cart.index') }}">Coupons</a></li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">Logout</button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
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
        @php
            $storeName = \App\Models\Setting::getValue('store_name', config('app.name'));
            $footerLogo = \App\Models\Setting::getValue('logo');
            $footerAbout = \App\Models\Setting::getValue('footer_about', 'A warm retail general store for everyday household needs.');
            $footerAddress = \App\Models\Setting::getValue('address');
            $footerEmail = \App\Models\Setting::getValue('email');
            $footerPhone = \App\Models\Setting::getValue('phone');
            $socialLinks = array_filter(\App\Models\Setting::getValue('social_links', []));
            $copyrightText = \App\Models\Setting::getValue('copyright_text', 'All rights reserved.');
        @endphp
        <footer class="store-footer mt-5">
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <a class="footer-brand" href="{{ route('home') }}">
                            @if($footerLogo)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($footerLogo) }}" alt="{{ $storeName }} logo">
                            @else
                                <span class="footer-brand-mark">{{ strtoupper(substr($storeName, 0, 1)) }}</span>
                            @endif
                            <span>{{ $storeName }}</span>
                        </a>
                        <p class="footer-about mt-3 mb-0">{{ $footerAbout }}</p>
                        @if($socialLinks)
                            <div class="footer-social mt-4">
                                @foreach($socialLinks as $network => $url)
                                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ Str::headline($network) }}">
                                        {{ strtoupper(substr($network, 0, 1)) }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <h2 class="footer-heading">Shop</h2>
                        <ul class="footer-links">
                            <li><a href="{{ route('products.index') }}">Products</a></li>
                            @if(\App\Models\FeatureFlag::enabled('cart'))
                                <li><a href="{{ route('cart.index') }}">Cart</a></li>
                            @endif
                            @if(\App\Models\FeatureFlag::enabled('wishlist') && auth()->check())
                                <li><a href="{{ route('wishlist.index') }}">Wishlist</a></li>
                            @endif
                            @if(\App\Models\FeatureFlag::enabled('contact_form'))
                                <li><a href="{{ route('contact.create') }}">Contact</a></li>
                            @endif
                        </ul>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <h2 class="footer-heading">Customer Care</h2>
                        <ul class="footer-links">
                            @auth
                                <li><a href="{{ route('orders.index') }}">My Orders</a></li>
                                @if(\App\Models\FeatureFlag::enabled('profile_update'))
                                    <li><a href="{{ route('profile.edit') }}">Profile</a></li>
                                    <li><a href="{{ route('profile.edit') }}#update-password">Change Password</a></li>
                                @endif
                            @else
                                @if(\App\Models\FeatureFlag::enabled('login'))
                                    <li><a href="{{ route('login') }}">Login</a></li>
                                @endif
                                @if(\App\Models\FeatureFlag::enabled('registration'))
                                    <li><a href="{{ route('register') }}">Register</a></li>
                                @endif
                            @endauth
                            @if(\App\Models\FeatureFlag::enabled('checkout'))
                                <li><a href="{{ route('checkout.create') }}">Checkout</a></li>
                            @endif
                        </ul>
                    </div>
                    <div class="col-lg-3">
                        <h2 class="footer-heading">Store Details</h2>
                        <address class="footer-contact mb-3">
                            @if($footerAddress)<span>{{ $footerAddress }}</span>@endif
                            @if($footerPhone)<a href="tel:{{ preg_replace('/\s+/', '', $footerPhone) }}">{{ $footerPhone }}</a>@endif
                            @if($footerEmail)<a href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a>@endif
                        </address>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
                    <span>&copy; {{ now()->year }} {{ $storeName }}. {{ $copyrightText }}</span>
                    <span>Secure shopping with reliable household essentials.</span>
                </div>
            </div>
        </footer>
    </body>
</html>
