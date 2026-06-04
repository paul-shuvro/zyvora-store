@extends('layouts.admin')

@section('admin_content')

<section class="zyvora-order-page">
    <div class="container">
        <div class="zyvora-order-heading">
            <div>
                <span class="zyvora-section-subtitle">Admin Workspace</span>
                <h1>Order Management</h1>
                <p>Review customers, totals, payment state, and fulfilment progress.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="zyvora-order-secondary-btn">Admin Dashboard</a>
        </div>

        <form action="{{ route('admin.orders.index') }}" method="GET" class="zyvora-admin-order-filters">
            <div class="zyvora-field">
                <label for="search">Search Orders</label>
                <input id="search" name="search" value="{{ $search }}" placeholder="Order number, customer, email, phone">
            </div>
            <div class="zyvora-field">
                <label for="status">Order Status</label>
                <select id="status" name="status">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Order::STATUSES as $orderStatus)
                        <option value="{{ $orderStatus }}" @selected($status === $orderStatus)>{{ ucfirst($orderStatus) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="zyvora-place-order-btn">Filter Orders</button>
            <a href="{{ route('admin.orders.index') }}" class="zyvora-order-secondary-btn">Reset</a>
        </form>

        <div class="zyvora-admin-order-table-wrap">
            <table class="zyvora-admin-order-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong><small>{{ $order->placed_at->format('M d, Y / h:i A') }}</small></td>
                            <td><strong>{{ $order->customer_name }}</strong><small>{{ $order->phone }}</small></td>
                            <td>{{ $order->items_count }}</td>
                            <td><span class="zyvora-order-status zyvora-order-status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                            <td><span class="zyvora-payment-status">{{ ucfirst($order->payment_status) }}</span><small>{{ $order->paymentMethodLabel() }}</small></td>
                            <td><strong>${{ number_format((float) $order->total, 2) }}</strong></td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="zyvora-order-table-action"><i class="bi bi-arrow-right"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-5">No orders matched your filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</section>

@endsection
