<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index', [
            'sales' => Order::where('status', 'delivered')->sum('grand_total'),
            'orders' => Order::count(),
            'customers' => User::where('role', 'customer')->count(),
            'products' => Product::with('category')->orderByDesc('sold_quantity')->limit(20)->get(),
            'monthlyRevenue' => Order::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(grand_total) as total')
                ->groupBy('month')
                ->orderBy('month')
                ->get(),
        ]);
    }

    public function export(string $type): Response
    {
        $rows = Order::with('user')->latest()->get()->map(fn (Order $order): array => [
            $order->order_number,
            $order->user?->name ?? 'Guest',
            $order->status,
            $order->grand_total,
            $order->created_at->toDateString(),
        ]);
        $content = "Order,Customer,Status,Total,Date\n".$rows->map(fn ($row) => implode(',', $row))->implode("\n");
        $extension = $type === 'pdf' ? 'txt' : 'csv';

        return response($content, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=orders-report.{$extension}",
        ]);
    }
}
