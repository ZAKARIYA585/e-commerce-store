<?php

namespace App\Services\Payments;

use App\Models\Order;

class CashOnDeliveryGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'cod';
    }

    public function prepare(Order $order): array
    {
        return [
            'provider' => $this->key(),
            'status' => 'pending',
            'amount' => $order->grand_total,
            'instructions' => 'Collect payment in cash when delivering the order.',
        ];
    }
}
