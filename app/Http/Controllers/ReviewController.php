<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(ReviewRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $order = Order::with('items')->where('user_id', auth()->id())->where('status', 'delivered')->findOrFail($data['order_id']);
        abort_unless($order->items->contains('product_id', $product->id), 403);

        $product->reviews()->updateOrCreate(
            ['user_id' => auth()->id(), 'order_id' => $order->id],
            ['rating' => $data['rating'], 'comment' => $data['comment'], 'approved' => true]
        );

        return back()->with('status', 'Review submitted.');
    }
}
