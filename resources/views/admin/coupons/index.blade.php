@extends('layouts.admin')

@section('title', 'Coupons')

@section('content')
@include('admin.partials.resource-header', ['title' => 'Coupons', 'route' => route('admin.coupons.create')])

<div class="card card-vintage p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Type</th>
                    <th>Value</th>
                    <th>Usage</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                    <tr>
                        <td><strong>{{ $coupon->code }}</strong></td>
                        <td>{{ Str::headline($coupon->type) }}</td>
                        <td>
                            {{ $coupon->type === 'percentage' ? rtrim(rtrim($coupon->value, '0'), '.').'%' : '₹'.number_format($coupon->value, 2) }}
                        </td>
                        <td>{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? 'Unlimited' }}</td>
                        <td>
                            <span class="badge {{ $coupon->status ? 'badge-stock' : 'badge-danger-vintage' }}">
                                {{ $coupon->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-vintage" href="{{ route('admin.coupons.edit', $coupon) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No coupons found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $coupons->links() }}
</div>
@endsection
