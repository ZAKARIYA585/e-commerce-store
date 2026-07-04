<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #34281c; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d8c7aa; padding: 8px; font-size: 12px; }
        th { background: #f4ecd8; }
    </style>
</head>
<body>
    <h1>Orders Report</h1>
    <table>
        <thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th><th>Date</th></tr></thead>
        <tbody>
            @foreach($orders as $order)
                <tr><td>{{ $order->order_number }}</td><td>{{ $order->user?->name ?? 'Guest' }}</td><td>{{ $order->status }}</td><td>{{ $order->grand_total }}</td><td>{{ $order->created_at->toDateString() }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
