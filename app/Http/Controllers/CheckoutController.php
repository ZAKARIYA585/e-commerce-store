<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Coupon;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(CartService $cartService): View
    {
        return view('customer.checkout', ['totals' => $cartService->totals($this->coupon())]);
    }

    public function store(CheckoutRequest $request, OrderService $orderService): RedirectResponse
    {
        $order = $orderService->place($request->validated(), $this->coupon());
        session()->forget('coupon_code');

        return redirect()->route('orders.show', $order)->with('status', 'Order placed successfully.');
    }

    private function coupon(): ?Coupon
    {
        return session('coupon_code') ? Coupon::where('code', session('coupon_code'))->first() : null;
    }
}
