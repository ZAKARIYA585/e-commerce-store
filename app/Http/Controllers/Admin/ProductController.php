<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('category', 'brand')
            ->when($request->search, fn ($query, $search) => $query->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"))
            ->when($request->boolean('trashed'), fn ($query) => $query->onlyTrashed())
            ->latest()
            ->paginate(12);

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => Category::active()->orderBy('name')->get(),
            'brands' => Brand::active()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $product = Product::create($data);
        $this->storeImages($request, $product);
        InventoryMovement::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'type' => 'purchase',
            'quantity' => $product->stock,
            'stock_after' => $product->stock,
            'reference' => 'opening-stock',
            'note' => 'Initial product stock.',
        ]);

        return redirect()->route('admin.products.index')->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product->load('images'),
            'categories' => Category::active()->orderBy('name')->get(),
            'brands' => Brand::active()->orderBy('name')->get(),
        ]);
    }

    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        $oldStock = $product->stock;
        $product->update($this->payload($request, $product));
        $this->storeImages($request, $product);

        if ($oldStock !== (int) $product->stock) {
            InventoryMovement::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => 'adjustment',
                'quantity' => (int) $product->stock - $oldStock,
                'stock_after' => $product->stock,
                'reference' => 'admin-adjustment',
                'note' => 'Stock adjusted from product form.',
            ]);
        }

        return redirect()->route('admin.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return back()->with('status', 'Product moved to trash.');
    }

    public function restore(int $product): RedirectResponse
    {
        Product::onlyTrashed()->findOrFail($product)->restore();

        return back()->with('status', 'Product restored.');
    }

    private function payload(StoreProductRequest $request, ?Product $product = null): array
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['status'] = $request->boolean('status');
        $data['featured'] = $request->boolean('featured');
        $data['trending'] = $request->boolean('trending');

        if ($request->hasFile('thumbnail')) {
            if ($product?->thumbnail) {
                Storage::disk('public')->delete($product->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('products', 'public');
        }

        return $data;
    }

    private function storeImages(StoreProductRequest $request, Product $product): void
    {
        if (! $request->hasFile('gallery')) {
            return;
        }

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }

        foreach ($request->file('gallery') as $index => $file) {
            $product->images()->create([
                'path' => $file->store('products/gallery', 'public'),
                'alt_text' => $product->name,
                'sort_order' => $index,
            ]);
        }
    }
}
