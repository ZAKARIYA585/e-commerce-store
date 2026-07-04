<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Notifications\OrderDeliveredNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::with('user')
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load('items.product', 'payment', 'user')]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:pending,confirmed,processing,shipped,delivered,cancelled,refund_requested']]);
        $order->update([
            'status' => $data['status'],
            'delivered_at' => $data['status'] === 'delivered' ? now() : $order->delivered_at,
        ]);

        if ($data['status'] === 'delivered' && $order->user) {
            $order->user->notify(new OrderDeliveredNotification($order));
        }

        return back()->with('status', 'Order status updated.');
    }
}
