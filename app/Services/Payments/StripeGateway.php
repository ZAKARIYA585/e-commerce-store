<?php

namespace App\Services\Payments;

use App\Models\Order;

class StripeGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'stripe';
    }

    public function prepare(Order $order): array
    {
        return [
            'provider' => $this->key(),
            'status' => 'pending',
            'amount' => $order->grand_total,
            'payment_intent_reference' => 'stripe_local_'.$order->order_number,
        ];
    }
}
