<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payments\PaymentManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly PaymentManager $paymentManager,
    )
    {
    }

    public function place(array $data, ?Coupon $coupon = null): Order
    {
        $totals = $this->cartService->totals($coupon);

        abort_if($totals['items']->isEmpty(), 422, 'Your cart is empty.');

        return DB::transaction(function () use ($data, $coupon, $totals): Order {
            $order = Order::query()->create([
                'user_id' => auth()->id(),
                'coupon_id' => $coupon?->id,
                'order_number' => 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'status' => 'pending',
                'payment_method' => $data['payment_method'],
                'payment_status' => $data['payment_method'] === 'cod' ? 'pending' : 'pending',
                'subtotal' => $totals['subtotal'],
                'discount_total' => $totals['discount'],
                'tax_total' => $totals['tax'],
                'shipping_total' => $totals['shipping'],
                'grand_total' => $totals['grand_total'],
                'billing_address' => $data['billing'],
                'shipping_address' => $data['same_as_billing'] ? $data['billing'] : $data['shipping'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($totals['items'] as $cartItem) {
                $product = $cartItem->product()->lockForUpdate()->first();
                abort_if($product->stock < $cartItem->quantity, 422, "{$product->name} does not have enough stock.");

                $unitPrice = $product->effectivePrice();
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $unitPrice * $cartItem->quantity,
                ]);

                $product->decrement('stock', $cartItem->quantity);
                $product->increment('sold_quantity', $cartItem->quantity);

                InventoryMovement::query()->create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'sale',
                    'quantity' => -$cartItem->quantity,
                    'stock_after' => $product->fresh()->stock,
                    'reference' => $order->order_number,
                    'note' => 'Stock reduced by checkout.',
                ]);
            }

            $paymentPayload = $this->paymentManager->gateway($data['payment_method'])->prepare($order);

            Payment::query()->create([
                'order_id' => $order->id,
                'provider' => $paymentPayload['provider'],
                'status' => $paymentPayload['status'],
                'amount' => $paymentPayload['amount'],
                'payload' => $paymentPayload,
            ]);

            if ($coupon) {
                $coupon->increment('used_count');
            }

            $this->cartService->clear();

            return $order->load('items.product', 'payment');
        });
    }
}
