@extends('layouts.store')

@section('title', \App\Models\Setting::getValue('store_name', config('app.name')))

@section('content')
@php
    $heroButtonUrl = \App\Models\Setting::getValue('hero_button_url', '/products');
    $heroButtonHref = Str::startsWith($heroButtonUrl, ['http://', 'https://']) ? $heroButtonUrl : url($heroButtonUrl ?: '/products');
    $adButtonUrl = \App\Models\Setting::getValue('advertisement_button_url', '/products?sort=latest');
    $adButtonHref = Str::startsWith($adButtonUrl, ['http://', 'https://']) ? $adButtonUrl : url($adButtonUrl ?: '/products');
@endphp

<section class="hero-vintage">
    <div class="container py-5">
        <div class="kicker">{{ \App\Models\Setting::getValue('hero_kicker', 'Retail General Store') }}</div>
        <h1 class="store-title mb-3">{{ \App\Models\Setting::getValue('hero_title', 'Daily essentials with old-world care.') }}</h1>
        <p class="lead col-lg-6">{{ \App\Models\Setting::getValue('hero_subtitle', 'Groceries, home goods, snacks, and personal care products curated for reliable household shopping.') }}</p>
        @if(\App\Models\Setting::getValue('hero_button_text', 'Shop Now'))
            <a class="btn btn-vintage btn-lg mt-3" href="{{ $heroButtonHref }}">
                {{ \App\Models\Setting::getValue('hero_button_text', 'Shop Now') }}
            </a>
        @endif
    </div>
</section>

@if(\App\Models\Setting::getValue('advertisement_enabled', true))
    <section class="container py-4">
        <div class="advertisement-bar">
            <div>
                <div class="kicker">Store Offer</div>
                <p class="mb-0">{{ \App\Models\Setting::getValue('advertisement_text', 'Free delivery on orders above ₹999. Fresh deals every week.') }}</p>
            </div>
            @if(\App\Models\Setting::getValue('advertisement_button_text', 'Shop Deals'))
                <a class="btn btn-outline-vintage" href="{{ $adButtonHref }}">
                    {{ \App\Models\Setting::getValue('advertisement_button_text', 'Shop Deals') }}
                </a>
            @endif
        </div>
    </section>
@endif

<section class="container py-5">
    <div class="row g-4 mb-5">
        @foreach($categories as $category)
            <div class="col-6 col-md-3">
                <div class="card card-vintage p-3 text-center h-100">
                    <h2 class="h5 mb-0">{{ $category->name }}</h2>
                </div>
            </div>
        @endforeach
    </div>

    @foreach(['Featured Products' => $featuredProducts, 'Trending Products' => $trendingProducts, 'Discount Products' => $discountProducts, 'Latest Products' => $latestProducts, 'Best Sellers' => $bestSellers] as $title => $products)
        @if($products->isNotEmpty())
            <div class="d-flex justify-content-between align-items-center mb-3"><h2>{{ $title }}</h2></div>
            <div class="row g-4 mb-5">
                @foreach($products as $product)
                    <div class="col-sm-6 col-lg-3">@include('store.partials.product-card', ['product' => $product])</div>
                @endforeach
            </div>
        @endif
    @endforeach

    @if(\App\Models\FeatureFlag::enabled('newsletter'))
        <form method="POST" action="{{ route('newsletter.store') }}" class="card card-vintage p-4 row g-3 flex-row align-items-end">
            @csrf
            <div class="col-md">
                <label class="form-label">Newsletter</label>
                <input class="form-control" type="email" name="email" placeholder="you@example.com" required>
            </div>
            <div class="col-md-auto"><button class="btn btn-vintage">Subscribe</button></div>
        </form>
    @endif
</section>
@endsection
