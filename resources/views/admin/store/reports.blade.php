@extends('layouts.admin')

@section('admin_content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h1 class="h3 fw-bold">Sales Reports</h1><p class="text-muted mb-0">{{ $from->format('M d, Y') }} - {{ $to->format('M d, Y') }}</p></div>
        <form class="d-flex gap-2"><input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control"><input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control"><button class="btn btn-dark">Filter</button></form>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card p-3"><span class="text-muted">Orders</span><strong class="fs-3">{{ $orderCount }}</strong></div></div>
        <div class="col-md-4"><div class="card p-3"><span class="text-muted">Revenue</span><strong class="fs-3">${{ number_format((float) $revenue, 2) }}</strong></div></div>
        <div class="col-md-4"><div class="card p-3"><span class="text-muted">Discounts</span><strong class="fs-3">${{ number_format((float) $discounts, 2) }}</strong></div></div>
    </div>
    <div class="row g-4">
        <div class="col-lg-7"><div class="card p-3"><h2 class="h5 fw-bold">Top Selling Products</h2><div class="table-responsive"><table class="table"><tbody>@forelse($topProducts as $item)<tr><td>{{ $item->product_name }}</td><td>{{ $item->sold_quantity }} sold</td><td>${{ number_format((float) $item->revenue, 2) }}</td></tr>@empty<tr><td>No sales found.</td></tr>@endforelse</tbody></table></div></div></div>
        <div class="col-lg-5"><div class="card p-3"><h2 class="h5 fw-bold">Low Stock Alerts</h2><div class="table-responsive"><table class="table"><tbody>@forelse($lowStockProducts as $product)<tr><td>{{ $product->name }}</td><td><span class="badge bg-danger">{{ $product->stock_quantity }}</span></td></tr>@empty<tr><td>No low stock products.</td></tr>@endforelse</tbody></table></div></div></div>
    </div>
</section>
@endsection
