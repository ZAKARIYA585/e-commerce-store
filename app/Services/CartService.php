<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Setting;
use Illuminate\Support\Collection;

class CartService
{
    public function items(): Collection
    {
        return CartItem::query()
            ->with('product.category', 'product.brand')
            ->where(function ($query): void {
                auth()->check()
                    ? $query->where('user_id', auth()->id())
                    : $query->where('session_id', session()->getId());
            })
            ->get();
    }

    public function totals(?Coupon $coupon = null): array
    {
        $items = $this->items();
        $subtotal = $items->sum(fn (CartItem $item): float => $item->lineTotal());
        $discount = $coupon?->discountFor($subtotal) ?? 0;
        $taxRate = (float) Setting::getValue('tax_percentage', 5);
        $shipping = $subtotal > 0 ? (float) Setting::getValue('shipping_charges', 50) : 0;
        $taxable = max($subtotal - $discount, 0);
        $tax = round($taxable * ($taxRate / 100), 2);

        return [
            'items' => $items,
            'subtotal' => round($subtotal, 2),
            'discount' => round($discount, 2),
            'tax' => $tax,
            'shipping' => round($shipping, 2),
            'grand_total' => round($taxable + $tax + $shipping, 2),
        ];
    }

    public function clear(): void
    {
        CartItem::query()
            ->where(function ($query): void {
                auth()->check()
                    ? $query->where('user_id', auth()->id())
                    : $query->where('session_id', session()->getId());
            })
            ->delete();
    }
}
