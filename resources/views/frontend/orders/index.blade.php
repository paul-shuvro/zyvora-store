@extends('layouts.customer')

@section('customer_content')

<section class="zyvora-order-page">
    <div class="container">
        <div class="zyvora-order-heading">
            <div>
                <span class="zyvora-section-subtitle">My Account</span>
                <h1>Order History</h1>
                <p>Track your Zyvora orders and review every purchase.</p>
            </div>
            <a href="{{ route('products.index') }}" class="zyvora-order-secondary-btn">Continue Shopping</a>
        </div>

        @forelse ($orders as $order)
            <a href="{{ route('orders.show', $order) }}" class="zyvora-order-row">
                <div>
                    <small>Order Number</small>
                    <strong>{{ $order->order_number }}</strong>
                    <span>{{ $order->placed_at->format('M d, Y / h:i A') }}</span>
                </div>
                <div>
                    <small>Items</small>
                    <strong>{{ $order->items_count }}</strong>
                    <span>{{ $order->paymentMethodLabel() }}</span>
                </div>
                <div>
                    <small>Status</small>
                    <span class="zyvora-order-status zyvora-order-status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                    <span>Payment: {{ ucfirst($order->payment_status) }}</span>
                </div>
                <div class="zyvora-order-row-total">
                    <small>Total</small>
                    <strong>${{ number_format((float) $order->total, 2) }}</strong>
                    <span>View details <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
        @empty
            <div class="zyvora-empty-cart">
                <h2 class="zyvora-section-title mb-3">No orders yet</h2>
                <p class="zyvora-section-text mb-4">Your completed checkouts will appear here.</p>
                <a href="{{ route('products.index') }}" class="zyvora-view-all-btn">Start Shopping</a>
            </div>
        @endforelse

        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</section>

@endsection
