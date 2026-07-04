<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'minimum_order_amount', 'usage_limit',
        'used_count', 'expires_at', 'status',
    ];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'status' => 'boolean'];
    }

    public function isValidFor(float $subtotal): bool
    {
        if (! $this->status || $subtotal < (float) $this->minimum_order_amount) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        return $this->usage_limit === null || $this->used_count < $this->usage_limit;
    }

    public function discountFor(float $subtotal): float
    {
        if (! $this->isValidFor($subtotal)) {
            return 0;
        }

        return $this->type === 'percentage'
            ? round($subtotal * ((float) $this->value / 100), 2)
            : min((float) $this->value, $subtotal);
    }
}
