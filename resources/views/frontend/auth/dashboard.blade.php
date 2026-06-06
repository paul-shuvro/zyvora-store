@extends('layouts.customer')

@section('customer_content')

<div class="zyvora-customer-overview-head">
    <span class="zyvora-customer-kicker">Customer Dashboard</span>
    <h1>Hello, {{ $user->name }}</h1>
    <p>Everything about your Zyvora shopping journey is together in one secure account panel.</p>
</div>

<div class="zyvora-customer-stat-grid">
    <a href="{{ route('orders.index') }}" class="zyvora-customer-stat">
        <span><span>Total Orders</span><strong>{{ $orderCount }}</strong><small>Your complete order history</small></span>
        <i class="bi bi-bag-check-fill"></i>
    </a>
    <a href="{{ route('orders.index') }}" class="zyvora-customer-stat">
        <span><span>Active Orders</span><strong>{{ $pendingOrderCount }}</strong><small>Pending or processing</small></span>
        <i class="bi bi-truck"></i>
    </a>
    <a href="{{ route('cart.index') }}" class="zyvora-customer-stat">
        <span><span>Cart Items</span><strong>{{ $cartCount }}</strong><small>Products ready for checkout</small></span>
        <i class="bi bi-cart3"></i>
    </a>
    <div class="zyvora-customer-stat">
        <span><span>Total Spent</span><strong>${{ number_format((float) $totalSpent, 2) }}</strong><small>Excluding cancelled orders</small></span>
        <i class="bi bi-wallet2"></i>
    </div>
</div>

<div class="zyvora-customer-dashboard-grid">
    <section class="zyvora-customer-panel">
        <div class="zyvora-customer-panel-head">
            <h2>Recent Orders</h2>
            <a href="{{ route('orders.index') }}">View All</a>
        </div>
        @forelse ($recentOrders as $order)
            <a href="{{ route('orders.show', $order) }}" class="zyvora-customer-order-row">
                <span><strong>{{ $order->order_number }}</strong><small>{{ $order->placed_at->format('M d, Y / h:i A') }}</small></span>
                <span class="zyvora-order-status zyvora-order-status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                <strong>${{ number_format((float) $order->total, 2) }}</strong>
            </a>
        @empty
            <div class="zyvora-customer-empty">You have not placed an order yet.</div>
        @endforelse
    </section>

    <section class="zyvora-customer-panel">
        <div class="zyvora-customer-panel-head">
            <h2>Profile</h2>
            <a href="{{ route('profile.edit') }}">Edit Profile</a>
        </div>
        <div class="zyvora-customer-profile">
            <div class="zyvora-customer-profile-avatar">
                @if ($user->profilePictureUrl())
                    <img src="{{ $user->profilePictureUrl() }}" alt="{{ $user->name }}" loading="lazy" decoding="async">
                @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                @endif
            </div>
            <h3>{{ $user->name }}</h3>
            <p>{{ $user->email }}</p>
        </div>
    </section>
</div>

@endsection
