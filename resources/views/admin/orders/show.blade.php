@extends('layouts.admin')

@section('admin_content')

<section class="zyvora-order-page">
    <div class="container">
        <div class="zyvora-order-heading">
            <div>
                <span class="zyvora-section-subtitle">Admin Order</span>
                <h1>{{ $order->order_number }}</h1>
                <p>Placed {{ $order->placed_at->format('M d, Y / h:i A') }}</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="zyvora-order-secondary-btn">Back to Orders</a>
        </div>

        @if ($errors->any())
            <div class="zyvora-order-alert"><strong>Could not update order.</strong><span>{{ $errors->first() }}</span></div>
        @endif

        <div class="zyvora-order-detail-grid">
            <div class="zyvora-order-surface">
                <div class="zyvora-order-surface-head">
                    <span><i class="bi bi-box-seam"></i></span>
                    <div><h2>Order Items</h2><p>{{ $order->items->sum('quantity') }} total item(s)</p></div>
                </div>

                <div class="zyvora-checkout-products">
                    @foreach ($order->items as $item)
                        <div class="zyvora-checkout-product">
                            <div class="zyvora-checkout-product-image">
                                @if ($item->imageUrl())
                                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->product_name }}">
                                @else
                                    <span>{{ substr($item->product_name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div>
                                <strong>{{ $item->product_name }}</strong>
                                <small>SKU: {{ $item->sku ?: 'Not set' }} / Qty {{ $item->quantity }} / ${{ number_format((float) $item->unit_price, 2) }} each</small>
                            </div>
                            <strong>${{ number_format((float) $item->subtotal, 2) }}</strong>
                        </div>
                    @endforeach
                </div>

                <div class="zyvora-checkout-totals mt-4">
                    <div><span>Subtotal</span><strong>${{ number_format((float) $order->subtotal, 2) }}</strong></div>
                    <div><span>Shipping</span><strong>{{ $order->shipping_amount > 0 ? '$'.number_format((float) $order->shipping_amount, 2) : 'Free' }}</strong></div>
                    <div class="is-total"><span>Total</span><strong>${{ number_format((float) $order->total, 2) }}</strong></div>
                </div>
            </div>

            <aside class="zyvora-order-side-stack">
                <div class="zyvora-order-surface">
                    <h2>Customer & Delivery</h2>
                    <p><strong>{{ $order->customer_name }}</strong>{{ $order->user ? ' / Registered customer' : '' }}</p>
                    <p>{{ $order->phone }}<br>{{ $order->email }}</p>
                    <p>{{ $order->address }}<br>{{ $order->city }}{{ $order->postal_code ? ', '.$order->postal_code : '' }}</p>
                    @if ($order->notes)<p><strong>Order note:</strong> {{ $order->notes }}</p>@endif
                </div>

                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="zyvora-order-surface zyvora-admin-order-update">
                    @csrf
                    @method('PATCH')

                    <h2>Fulfilment Control</h2>
                    <p>Cancellation restores product stock. Reopening a cancelled order checks stock first.</p>

                    <div class="zyvora-field">
                        <label for="status">Order Status</label>
                        <select id="status" name="status">
                            @foreach (\App\Models\Order::STATUSES as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="zyvora-field">
                        <label for="payment_status">Payment Status</label>
                        <select id="payment_status" name="payment_status">
                            @foreach (\App\Models\Order::PAYMENT_STATUSES as $paymentStatus)
                                <option value="{{ $paymentStatus }}" @selected($order->payment_status === $paymentStatus)>{{ ucfirst($paymentStatus) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="zyvora-place-order-btn">Update Order</button>
                </form>
            </aside>
        </div>
    </div>
</section>

@endsection
