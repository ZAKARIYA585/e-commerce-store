<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(): View
    {
        return view('store.home', [
            'categories' => Category::active()->latest()->limit(8)->get(),
            'featuredProducts' => Product::active()->with('category', 'brand')->where('featured', true)->limit(8)->get(),
            'trendingProducts' => Product::active()->with('category', 'brand')->where('trending', true)->limit(8)->get(),
            'latestProducts' => Product::active()->with('category', 'brand')->latest()->limit(8)->get(),
            'discountProducts' => Product::active()->with('category', 'brand')->whereNotNull('discount_price')->limit(8)->get(),
            'bestSellers' => Product::active()->with('category', 'brand')->orderByDesc('sold_quantity')->limit(8)->get(),
        ]);
    }

    public function products(Request $request): View
    {
        $products = Product::active()->with('category', 'brand')
            ->when($request->search, fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->when($request->category, fn ($query, $slug) => $query->whereHas('category', fn ($q) => $q->where('slug', $slug)))
            ->when($request->brand, fn ($query, $slug) => $query->whereHas('brand', fn ($q) => $q->where('slug', $slug)))
            ->when($request->min_price, fn ($query, $min) => $query->where('price', '>=', $min))
            ->when($request->max_price, fn ($query, $max) => $query->where('price', '<=', $max));

        match ($request->sort) {
            'price_low' => $products->orderBy('price'),
            'price_high' => $products->orderByDesc('price'),
            'best_selling' => $products->orderByDesc('sold_quantity'),
            default => $products->latest(),
        };

        return view('store.products.index', [
            'products' => $products->paginate(12)->withQueryString(),
            'categories' => Category::active()->orderBy('name')->get(),
            'brands' => Brand::active()->orderBy('name')->get(),
        ]);
    }

    public function product(Product $product): View
    {
        abort_unless($product->status, 404);

        return view('store.products.show', [
            'product' => $product->load('category', 'brand', 'images', 'reviews.user'),
            'relatedProducts' => Product::active()->where('category_id', $product->category_id)->whereKeyNot($product->id)->limit(4)->get(),
            'averageRating' => round((float) $product->reviews()->avg('rating'), 1),
        ]);
    }
}
