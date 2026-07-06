@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Product' : 'New Product')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="kicker">Catalog</div>
        <h1 class="h2 mb-0">{{ $product->exists ? 'Edit Product' : 'New Product' }}</h1>
    </div>
    <a class="btn btn-outline-vintage" href="{{ route('admin.products.index') }}">Back</a>
</div>

<form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="card card-vintage p-4">
    @csrf
    @if($product->exists)
        @method('PUT')
    @endif
    @include('admin.partials.errors')

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">SKU</label>
            <input name="sku" class="form-control" value="{{ old('sku', $product->sku) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Barcode</label>
            <input name="barcode" class="form-control" value="{{ old('barcode', $product->barcode) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Brand</label>
            <select name="brand_id" class="form-select">
                <option value="">No Brand</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Price</label>
            <input name="price" type="number" step="0.01" class="form-control" value="{{ old('price', $product->price) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Discount Price</label>
            <input name="discount_price" type="number" step="0.01" class="form-control" value="{{ old('discount_price', $product->discount_price) }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Stock</label>
            <input name="stock" type="number" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Low Stock</label>
            <input name="low_stock_threshold" type="number" class="form-control" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Weight</label>
            <input name="weight" type="number" step="0.01" class="form-control" value="{{ old('weight', $product->weight) }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Thumbnail</label>
            <input type="file" name="thumbnail" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Gallery Images</label>
            <input type="file" name="gallery[]" multiple class="form-control">
            <div class="form-text">Uploading new gallery images will replace the current gallery.</div>
        </div>

        @if($product->exists && ($product->thumbnail || $product->images->isNotEmpty()))
            <div class="col-12">
                <label class="form-label">Current Images</label>
                <div class="product-gallery-strip">
                    @if($product->thumbnail)
                        <button type="button" class="image-thumb-button" data-bs-toggle="modal" data-bs-target="#adminImagePreviewModal" data-preview-image="{{ Storage::url($product->thumbnail) }}">
                            <img src="{{ Storage::url($product->thumbnail) }}" alt="{{ $product->name }} thumbnail">
                            <span>Thumbnail</span>
                        </button>
                    @endif
                    @foreach($product->images as $image)
                        <button type="button" class="image-thumb-button" data-bs-toggle="modal" data-bs-target="#adminImagePreviewModal" data-preview-image="{{ Storage::url($image->path) }}">
                            <img src="{{ Storage::url($image->path) }}" alt="{{ $image->alt_text ?: $product->name }}">
                            <span>Gallery</span>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="col-12">
            <label class="form-label">Short Description</label>
            <input name="short_description" class="form-control" value="{{ old('short_description', $product->short_description) }}">
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="5" required>{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Meta Title</label>
            <input name="meta_title" class="form-control" value="{{ old('meta_title', $product->meta_title) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Meta Description</label>
            <input name="meta_description" class="form-control" value="{{ old('meta_description', $product->meta_description) }}">
        </div>
        <div class="col-12 d-flex gap-4">
            <label><input type="checkbox" name="status" value="1" @checked(old('status', $product->status ?? true))> Active</label>
            <label><input type="checkbox" name="featured" value="1" @checked(old('featured', $product->featured))> Featured</label>
            <label><input type="checkbox" name="trending" value="1" @checked(old('trending', $product->trending))> Trending</label>
        </div>
    </div>

    <button class="btn btn-vintage mt-4">Save</button>
</form>

<div class="modal fade image-preview-modal" id="adminImagePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <button type="button" class="btn-close image-preview-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <img id="adminImagePreview" class="image-preview-full" src="" alt="Product image preview">
        </div>
    </div>
</div>

<script>
    document.getElementById('adminImagePreviewModal')?.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        const preview = document.getElementById('adminImagePreview');
        if (trigger && preview) {
            preview.src = trigger.getAttribute('data-preview-image');
        }
    });
</script>
@endsection
