<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'revenue' => Order::where('status', 'delivered')->sum('grand_total'),
            'orders' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'deliveredOrders' => Order::where('status', 'delivered')->count(),
            'customers' => User::where('role', 'customer')->count(),
            'products' => Product::count(),
            'categories' => Category::count(),
            'brands' => Brand::count(),
            'coupons' => Coupon::count(),
            'lowStock' => Product::whereColumn('stock', '<=', 'low_stock_threshold')->where('stock', '>', 0)->count(),
            'outOfStock' => Product::where('stock', 0)->count(),
            'latestOrders' => Order::with('user')->latest()->limit(8)->get(),
            'latestCustomers' => User::where('role', 'customer')->latest()->limit(8)->get(),
            'latestProducts' => Product::with('category')->latest()->limit(8)->get(),
        ]);
    }
}
