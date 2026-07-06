@extends('layouts.store')

@section('title', $product->meta_title ?: $product->name)
@section('meta_description', $product->meta_description ?: $product->short_description)

@section('content')
<section class="container py-5">
    @php
        $productImages = collect();
        if ($product->thumbnail) {
            $productImages->push([
                'url' => Storage::url($product->thumbnail),
                'label' => 'Main image',
                'alt' => $product->name,
            ]);
        }
        foreach ($product->images as $image) {
            $productImages->push([
                'url' => Storage::url($image->path),
                'label' => 'Gallery image',
                'alt' => $image->alt_text ?: $product->name,
            ]);
        }
    @endphp

    <div class="row g-5">
        <div class="col-lg-6">
            @if($productImages->isNotEmpty())
                <button type="button" class="product-main-image-button" data-bs-toggle="modal" data-bs-target="#productImagePreviewModal" data-preview-image="{{ $productImages->first()['url'] }}">
                    <img class="img-fluid rounded card-vintage product-main-image" src="{{ $productImages->first()['url'] }}" alt="{{ $productImages->first()['alt'] }}">
                </button>

                @if($productImages->count() > 1)
                    <div class="product-gallery-strip mt-3">
                        @foreach($productImages as $image)
                            <button type="button" class="image-thumb-button" data-bs-toggle="modal" data-bs-target="#productImagePreviewModal" data-preview-image="{{ $image['url'] }}">
                                <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}">
                                <span>{{ $image['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="product-fallback" style="min-height:360px">{{ $product->name }}</div>
            @endif
        </div>

        <div class="col-lg-6">
            <div class="kicker">{{ $product->category?->name }}</div>
            <h1>{{ $product->name }}</h1>
            <p>{{ $product->short_description }}</p>
            <div class="h3">&#8377;{{ number_format($product->effectivePrice(), 2) }}</div>
            <p>{{ $product->description }}</p>
            <span class="badge {{ $product->stock ? 'badge-stock' : 'badge-danger-vintage' }}">
                {{ $product->stock ? $product->stock.' in stock' : 'Out of stock' }}
            </span>

            @if(\App\Models\FeatureFlag::enabled('cart'))
                <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-4 d-flex gap-2">
                    @csrf
                    <input class="form-control w-auto" type="number" name="quantity" value="1" min="1">
                    <button class="btn btn-vintage">Add To Cart</button>
                </form>
            @endif
        </div>
    </div>

    @if(\App\Models\FeatureFlag::enabled('reviews'))
        <div class="mt-5">
            <h2>Reviews {{ $averageRating ? "({$averageRating}/5)" : '' }}</h2>
            @foreach($product->reviews as $review)
                <div class="card card-vintage p-3 mb-2">
                    <strong>{{ $review->user->name }}</strong>
                    <div>{{ $review->rating }} stars</div>
                    <p class="mb-0">{{ $review->comment }}</p>
                </div>
            @endforeach
            @auth
                <form method="POST" action="{{ route('reviews.store', $product) }}" class="card card-vintage p-3 mt-3">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ auth()->user()->orders()->latest()->value('id') }}">
                    <label class="form-label">Rating</label>
                    <select name="rating" class="form-select w-auto">
                        <option>5</option>
                        <option>4</option>
                        <option>3</option>
                        <option>2</option>
                        <option>1</option>
                    </select>
                    <label class="form-label mt-2">Comment</label>
                    <textarea name="comment" class="form-control"></textarea>
                    <button class="btn btn-vintage mt-3">Submit Review</button>
                </form>
            @endauth
        </div>
    @endif

    @if($relatedProducts->isNotEmpty())
        <h2 class="mt-5">Related Products</h2>
        <div class="row g-4">
            @foreach($relatedProducts as $product)
                <div class="col-md-3">@include('store.partials.product-card', ['product' => $product])</div>
            @endforeach
        </div>
    @endif
</section>

<div class="modal fade image-preview-modal" id="productImagePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <button type="button" class="btn-close image-preview-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <img id="productImagePreview" class="image-preview-full" src="" alt="Product image preview">
        </div>
    </div>
</div>

<script>
    document.getElementById('productImagePreviewModal')?.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        const preview = document.getElementById('productImagePreview');
        if (trigger && preview) {
            preview.src = trigger.getAttribute('data-preview-image');
        }
    });
</script>
@endsection
