@extends('layouts.app')

@section('content')

<section class="zyvora-auth-page">
    <div class="container">
        <div class="zyvora-dashboard-head">
            <div>
                <span class="zyvora-section-subtitle">
                    Customer Dashboard
                </span>

                <h1 class="zyvora-auth-title">
                    Hello, {{ $user->name }}
                </h1>

                <p class="zyvora-auth-text">
                    Manage your Zyvora shopping journey from one clean account space.
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="zyvora-auth-logout">
                    Sign Out
                </button>
            </form>
        </div>

        <div class="zyvora-dashboard-grid">
            <div class="zyvora-dashboard-card">
                <span>Profile</span>
                <h2>{{ $user->name }}</h2>
                <p>{{ $user->email }}</p>
            </div>

            <div class="zyvora-dashboard-card">
                <span>Cart Items</span>
                <h2>{{ $cartCount }}</h2>
                <p>Products currently saved in your session cart.</p>

                <a href="{{ route('cart.index') }}">
                    View Cart
                </a>
            </div>

            <div class="zyvora-dashboard-card">
                <span>Orders</span>
                <h2>{{ $orderCount }}</h2>
                <p>View order status, totals, and purchased products.</p>

                <a href="{{ route('orders.index') }}">
                    View Orders
                </a>
            </div>
        </div>

        @if ($recentOrders->isNotEmpty())
            <div class="zyvora-account-orders mt-4">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                    <h2 class="h4 fw-bold mb-0">Recent Orders</h2>
                    <a href="{{ route('orders.index') }}" class="fw-bold text-dark">View All</a>
                </div>

                @foreach ($recentOrders as $order)
                    <a href="{{ route('orders.show', $order) }}" class="zyvora-account-order-row">
                        <span>
                            <strong>{{ $order->order_number }}</strong>
                            <small>{{ $order->placed_at->format('M d, Y') }}</small>
                        </span>
                        <span class="zyvora-order-status zyvora-order-status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                        <strong>${{ number_format((float) $order->total, 2) }}</strong>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

@endsection
