<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cartService): View
    {
        return view('customer.cart', ['totals' => $cartService->totals($this->coupon())]);
    }

    public function store(Request $request, Product $product, CartService $cartService): JsonResponse|RedirectResponse
    {
        $quantity = max((int) $request->input('quantity', 1), 1);
        abort_if($quantity > $product->stock, 422, 'Requested quantity exceeds stock.');

        $item = CartItem::query()->firstOrCreate([
            'user_id' => auth()->id(),
            'session_id' => auth()->check() ? null : session()->getId(),
            'product_id' => $product->id,
        ], ['quantity' => 0]);
        $item->increment('quantity', $quantity);

        return $request->expectsJson()
            ? response()->json($cartService->totals($this->coupon()))
            : back()->with('status', 'Product added to cart.');
    }

    public function update(Request $request, CartItem $cartItem, CartService $cartService): JsonResponse|RedirectResponse
    {
        $this->authorizeCartItem($cartItem);
        $quantity = max((int) $request->input('quantity', 1), 1);
        abort_if($quantity > $cartItem->product->stock, 422, 'Requested quantity exceeds stock.');
        $cartItem->update(['quantity' => $quantity]);

        return $request->expectsJson()
            ? response()->json($cartService->totals($this->coupon()))
            : back()->with('status', 'Cart updated.');
    }

    public function destroy(CartItem $cartItem, CartService $cartService): JsonResponse|RedirectResponse
    {
        $this->authorizeCartItem($cartItem);
        $cartItem->delete();

        return request()->expectsJson()
            ? response()->json($cartService->totals($this->coupon()))
            : back()->with('status', 'Item removed.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $data = $request->validate(['coupon_code' => ['required', 'exists:coupons,code']]);
        session(['coupon_code' => strtoupper($data['coupon_code'])]);

        return back()->with('status', 'Coupon applied.');
    }

    private function coupon(): ?Coupon
    {
        return session('coupon_code') ? Coupon::where('code', session('coupon_code'))->first() : null;
    }

    private function authorizeCartItem(CartItem $cartItem): void
    {
        $ownsItem = auth()->check()
            ? $cartItem->user_id === auth()->id()
            : $cartItem->session_id === session()->getId();

        abort_unless($ownsItem, 403);
    }
}
