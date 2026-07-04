<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\OrdersExport;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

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

    public function export(string $type): Response|BinaryFileResponse
    {
        if ($type === 'excel') {
            return Excel::download(new OrdersExport(), 'orders-report.xlsx');
        }

        abort_unless($type === 'pdf', 404);

        return Pdf::loadView('admin.reports.pdf', [
            'orders' => Order::with('user')->latest()->get(),
        ])->download('orders-report.pdf');
    }
}
