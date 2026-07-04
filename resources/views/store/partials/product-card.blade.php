<div class="card card-vintage product-card h-100">
    @if($product->thumbnail)<img src="{{ Storage::url($product->thumbnail) }}" alt="{{ $product->name }}">@else<div class="product-fallback">{{ $product->category?->name }}</div>@endif
    <div class="card-body">
        <div class="small text-muted">{{ $product->brand?->name }}</div>
        <h3 class="h5"><a href="{{ route('products.show',$product) }}">{{ $product->name }}</a></h3>
        <div class="fw-bold">₹{{ number_format($product->effectivePrice(), 2) }} @if($product->discount_price)<span class="text-muted text-decoration-line-through small">₹{{ $product->price }}</span>@endif</div>
        <div class="mt-3 d-flex gap-2">
            @if(\App\Models\FeatureFlag::enabled('cart'))<form method="POST" action="{{ route('cart.store',$product) }}">@csrf<button class="btn btn-sm btn-vintage">Add</button></form>@endif
            @auth @if(\App\Models\FeatureFlag::enabled('wishlist'))<form method="POST" action="{{ route('wishlist.store',$product) }}">@csrf<button class="btn btn-sm btn-outline-vintage">Wishlist</button></form>@endif @endauth
        </div>
    </div>
</div>
