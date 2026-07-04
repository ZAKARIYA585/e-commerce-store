<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        return view('customer.wishlist', [
            'items' => Wishlist::with('product')->where('user_id', auth()->id())->latest()->get(),
        ]);
    }

    public function toggle(Product $product): RedirectResponse
    {
        Wishlist::query()->firstOrCreate(['user_id' => auth()->id(), 'product_id' => $product->id]);

        return back()->with('status', 'Product added to wishlist.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->delete();

        return back()->with('status', 'Product removed from wishlist.');
    }
}
