<?php

namespace App\Services\Payments;

use App\Models\Order;

interface PaymentGateway
{
    public function key(): string;

    public function prepare(Order $order): array;
}
