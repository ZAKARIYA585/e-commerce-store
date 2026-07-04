<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() || \App\Models\FeatureFlag::enabled('guest_checkout');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'billing.name' => ['required', 'string', 'max:191'],
            'billing.email' => ['required', 'email', 'max:191'],
            'billing.mobile' => ['required', 'string', 'max:20'],
            'billing.address_line' => ['required', 'string', 'max:255'],
            'billing.city' => ['required', 'string', 'max:100'],
            'billing.state' => ['required', 'string', 'max:100'],
            'billing.pincode' => ['required', 'string', 'max:20'],
            'same_as_billing' => ['nullable', 'boolean'],
            'shipping.name' => ['required_unless:same_as_billing,1', 'nullable', 'string', 'max:191'],
            'shipping.email' => ['required_unless:same_as_billing,1', 'nullable', 'email', 'max:191'],
            'shipping.mobile' => ['required_unless:same_as_billing,1', 'nullable', 'string', 'max:20'],
            'shipping.address_line' => ['required_unless:same_as_billing,1', 'nullable', 'string', 'max:255'],
            'shipping.city' => ['required_unless:same_as_billing,1', 'nullable', 'string', 'max:100'],
            'shipping.state' => ['required_unless:same_as_billing,1', 'nullable', 'string', 'max:100'],
            'shipping.pincode' => ['required_unless:same_as_billing,1', 'nullable', 'string', 'max:20'],
            'payment_method' => ['required', 'in:cod,razorpay,stripe'],
            'coupon_code' => ['nullable', 'string', 'exists:coupons,code'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
