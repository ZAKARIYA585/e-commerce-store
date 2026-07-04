<?php

namespace App\Services\Payments;

use App\Models\Order;

class RazorpayGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'razorpay';
    }

    public function prepare(Order $order): array
    {
        return [
            'provider' => $this->key(),
            'status' => 'pending',
            'amount' => $order->grand_total,
            'gateway_order_reference' => 'rzp_local_'.$order->order_number,
        ];
    }
}
