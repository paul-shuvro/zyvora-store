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
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.orders.invoice', $order) }}" class="zyvora-place-order-btn" target="_blank">Print Invoice</a>
                <a href="{{ route('admin.orders.index') }}" class="zyvora-order-secondary-btn">Back to Orders</a>
            </div>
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
                                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->product_name }}" loading="lazy" decoding="async">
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
                    @if ($order->discount_amount > 0)
                        <div><span>Discount {{ $order->coupon_code ? '('.$order->coupon_code.')' : '' }}</span><strong>-${{ number_format((float) $order->discount_amount, 2) }}</strong></div>
                    @endif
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

                <div class="zyvora-order-surface">
                    <h2>Payment Information</h2>
                    <p><strong>Method:</strong> {{ $order->paymentMethodLabel() }}<br><strong>Status:</strong> {{ ucfirst($order->payment_status) }}</p>

                    @forelse ($order->paymentTransactions->sortByDesc('created_at') as $transaction)
                        <div class="zyvora-payment-attempt">
                            <span><strong>{{ $transaction->transaction_id }}</strong><small>{{ $transaction->created_at->format('M d, Y / h:i A') }}</small></span>
                            <span class="zyvora-payment-status">{{ ucfirst($transaction->status) }}</span>
                            <strong>{{ $transaction->currency }} {{ number_format((float) $transaction->amount, 2) }}</strong>
                        </div>
                    @empty
                        <p>No online payment attempts for this order.</p>
                    @endforelse
                </div>

                @if ($order->cancellationRequest)
                    <form action="{{ route('admin.orders.cancellation.resolve', $order) }}"
                          method="POST"
                          class="zyvora-order-surface"
                          data-confirm="Resolve this cancellation request? Please confirm before changing the customer order.">
                        @csrf @method('PATCH')
                        <h2>Cancellation Request</h2>
                        <p><strong>Status:</strong> {{ ucfirst($order->cancellationRequest->status) }}</p>
                        <p>{{ $order->cancellationRequest->reason }}</p>
                        @if ($order->cancellationRequest->status === 'pending')
                            <div class="zyvora-field mb-3"><label for="admin_note">Admin Note</label><textarea id="admin_note" name="admin_note" rows="3"></textarea></div>
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="zyvora-place-order-btn" type="submit" name="decision" value="approved">Approve Cancellation</button>
                                <button class="zyvora-order-secondary-btn" type="submit" name="decision" value="rejected">Reject Request</button>
                            </div>
                        @elseif ($order->cancellationRequest->admin_note)
                            <p><strong>Admin note:</strong> {{ $order->cancellationRequest->admin_note }}</p>
                        @endif
                    </form>
                @endif

                <form action="{{ route('admin.orders.update', $order) }}"
                      method="POST"
                      class="zyvora-order-surface zyvora-admin-order-update"
                      data-confirm="Update this order status? This may affect fulfilment and stock.">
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
                        <select id="payment_status" name="payment_status" @disabled($order->payment_method === 'sslcommerz')>
                            @foreach (\App\Models\Order::PAYMENT_STATUSES as $paymentStatus)
                                <option value="{{ $paymentStatus }}" @selected($order->payment_status === $paymentStatus)>{{ ucfirst($paymentStatus) }}</option>
                            @endforeach
                        </select>
                        @if ($order->payment_method === 'sslcommerz')
                            <input type="hidden" name="payment_status" value="{{ $order->payment_status }}">
                            <small>Verified gateway notifications control online payment status.</small>
                        @endif
                    </div>

                    <button type="submit" class="zyvora-place-order-btn">Update Order</button>
                </form>
            </aside>
        </div>
    </div>
</section>

@endsection
