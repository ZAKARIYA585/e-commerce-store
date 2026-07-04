<?php

namespace App\Services\Payments;

use App\Models\FeatureFlag;
use InvalidArgumentException;

class PaymentManager
{
    /** @var array<string, PaymentGateway> */
    private array $gateways;

    public function __construct()
    {
        $this->gateways = collect([
            new CashOnDeliveryGateway(),
            new RazorpayGateway(),
            new StripeGateway(),
        ])->keyBy(fn (PaymentGateway $gateway): string => $gateway->key())->all();
    }

    public function gateway(string $key): PaymentGateway
    {
        if (! isset($this->gateways[$key])) {
            throw new InvalidArgumentException("Unsupported payment method {$key}.");
        }

        $featureKey = $key === 'cod' ? 'cash_on_delivery' : $key;
        abort_unless(FeatureFlag::enabled($featureKey), 404);

        return $this->gateways[$key];
    }
}
