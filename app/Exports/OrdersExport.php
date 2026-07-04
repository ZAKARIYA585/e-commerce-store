<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrdersExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Order::with('user')->latest()->get()->map(fn (Order $order): array => [
            'order_number' => $order->order_number,
            'customer' => $order->user?->name ?? 'Guest',
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'subtotal' => $order->subtotal,
            'discount' => $order->discount_total,
            'gst' => $order->tax_total,
            'shipping' => $order->shipping_total,
            'grand_total' => $order->grand_total,
            'created_at' => $order->created_at->toDateTimeString(),
        ]);
    }

    public function headings(): array
    {
        return ['Order', 'Customer', 'Status', 'Payment', 'Subtotal', 'Discount', 'GST', 'Shipping', 'Grand Total', 'Created At'];
    }
}
