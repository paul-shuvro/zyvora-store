@extends('layouts.customer')

@section('customer_content')

<canvas class="zyvora-confetti-canvas" data-confetti-canvas aria-hidden="true"></canvas>

<section class="zyvora-order-page">
    <div class="container">
        <div class="zyvora-order-success">
            <div class="zyvora-success-mark"><i class="bi bi-check2"></i></div>
            <span class="zyvora-section-subtitle">Order Confirmed</span>
            <h1>Thank You, {{ $order->customer_name }}</h1>
            <p>Your order is safely recorded. We will prepare it and contact you before delivery.</p>

            <div class="zyvora-confirmation-meta">
                <span><small>Order Number</small><strong>{{ $order->order_number }}</strong></span>
                <span><small>Order Total</small><strong>${{ number_format((float) $order->total, 2) }}</strong></span>
                @if ($order->discount_amount > 0)
                    <span><small>Discount</small><strong>-${{ number_format((float) $order->discount_amount, 2) }}</strong></span>
                @endif
                <span><small>Payment</small><strong>{{ $order->paymentMethodLabel() }}</strong></span>
                <span><small>Status</small><strong>{{ ucfirst($order->status) }}</strong></span>
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('orders.show', $order) }}" class="zyvora-view-all-btn">View Order Details</a>
                <a href="{{ route('products.index') }}" class="zyvora-order-secondary-btn">Continue Shopping</a>
            </div>
        </div>
    </div>
</section>

@endsection
