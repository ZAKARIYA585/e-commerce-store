<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('customer.orders.index', [
            'orders' => Order::with('items')->where('user_id', auth()->id())->latest()->paginate(10),
        ]);
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()?->isAdmin(), 403);

        return view('customer.orders.show', ['order' => $order->load('items.product', 'payment')]);
    }

    public function invoice(Order $order): Response
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()?->isAdmin(), 403);

        return Pdf::loadView('customer.orders.invoice', ['order' => $order->load('items')])
            ->download("invoice-{$order->order_number}.pdf");
    }
}
