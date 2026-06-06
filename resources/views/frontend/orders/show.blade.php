@extends('layouts.customer')

@section('customer_content')

<section class="zyvora-order-page">
    <div class="container">
        <div class="zyvora-order-heading">
            <div>
                <span class="zyvora-section-subtitle">Order Details</span>
                <h1>{{ $order->order_number }}</h1>
                <p>Placed {{ $order->placed_at->format('M d, Y / h:i A') }}</p>
            </div>
            <span class="zyvora-order-status zyvora-order-status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
        </div>

        <div class="zyvora-order-detail-grid">
            <div class="zyvora-order-surface">
                <div class="zyvora-order-surface-head">
                    <span><i class="bi bi-bag-check"></i></span>
                    <div><h2>Purchased Products</h2><p>{{ $order->items->sum('quantity') }} total item(s)</p></div>
                </div>

                <div class="zyvora-checkout-products">
                    @foreach ($order->items as $item)
                        <div class="zyvora-checkout-product">
                            <div class="zyvora-checkout-product-image">
                                @if ($item->imageUrl())
                                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->product_name }}" loading="lazy" decoding="async">
                                @else
                                    <span>{{ substr($item->product_name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div>
                                <strong>{{ $item->product_name }}</strong>
                                <small>SKU: {{ $item->sku ?: 'Not set' }} / Qty {{ $item->quantity }}</small>
                            </div>
                            <strong>${{ number_format((float) $item->subtotal, 2) }}</strong>
                        </div>
                    @endforeach
                </div>
            </div>

            <aside class="zyvora-order-side-stack">
                <div class="zyvora-order-surface">
                    <h2>Delivery Details</h2>
                    <p><strong>{{ $order->customer_name }}</strong></p>
                    <p>{{ $order->phone }}<br>{{ $order->email }}</p>
                    <p>{{ $order->address }}<br>{{ $order->city }}{{ $order->postal_code ? ', '.$order->postal_code : '' }}</p>
                    @if ($order->notes)<p><strong>Note:</strong> {{ $order->notes }}</p>@endif
                </div>

                <div class="zyvora-order-surface">
                    <h2>Payment Summary</h2>
                    <div class="zyvora-checkout-totals">
                        <div><span>Subtotal</span><strong>${{ number_format((float) $order->subtotal, 2) }}</strong></div>
                        @if ($order->discount_amount > 0)
                            <div><span>Discount {{ $order->coupon_code ? '('.$order->coupon_code.')' : '' }}</span><strong>-${{ number_format((float) $order->discount_amount, 2) }}</strong></div>
                        @endif
                        <div><span>Shipping</span><strong>{{ $order->shipping_amount > 0 ? '$'.number_format((float) $order->shipping_amount, 2) : 'Free' }}</strong></div>
                        <div class="is-total"><span>Total</span><strong>${{ number_format((float) $order->total, 2) }}</strong></div>
                    </div>
                    <p class="zyvora-checkout-note mb-0">{{ $order->paymentMethodLabel() }} / {{ ucfirst($order->payment_status) }}</p>
                </div>

                <div class="zyvora-order-surface">
                    <h2>Cancellation</h2>
                    @if ($order->cancellationRequest)
                        <p><strong>Request status:</strong> {{ ucfirst($order->cancellationRequest->status) }}</p>
                        <p>{{ $order->cancellationRequest->reason }}</p>
                        @if ($order->cancellationRequest->admin_note)<p><strong>Admin note:</strong> {{ $order->cancellationRequest->admin_note }}</p>@endif
                    @elseif ($order->canRequestCancellation())
                        <p>You can request cancellation while this order is pending or processing.</p>
                        <form action="{{ route('orders.cancellation-request', $order) }}" method="POST" class="zyvora-xp-form">
                            @csrf
                            <div class="zyvora-field"><label for="reason">Reason</label><textarea id="reason" name="reason" rows="4" required>{{ old('reason') }}</textarea></div>
                            @error('reason')<small class="text-danger">{{ $message }}</small>@enderror
                            <button class="zyvora-order-secondary-btn" type="submit">Request Cancellation</button>
                        </form>
                    @else
                        <p>This order is no longer eligible for cancellation.</p>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</section>

@endsection
