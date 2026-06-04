@extends('layouts.customer')

@section('customer_content')

<section class="zyvora-order-page">
    <div class="container">
        <div class="zyvora-order-heading">
            <div>
                <span class="zyvora-section-subtitle">Secure Checkout</span>
                <h1>Complete Your Order</h1>
                <p>Confirm delivery details and place your order with Cash on Delivery.</p>
            </div>

            <div class="zyvora-checkout-steps" aria-label="Checkout progress">
                <span class="is-done">Cart</span>
                <span class="is-active">Details</span>
                <span>Confirmation</span>
            </div>
        </div>

        @if ($errors->any())
            <div class="zyvora-order-alert">
                <strong>Please review the checkout details.</strong>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" class="zyvora-checkout-grid">
            @csrf

            <div class="zyvora-order-surface">
                <div class="zyvora-order-surface-head">
                    <span>01</span>
                    <div>
                        <h2>Delivery Information</h2>
                        <p>Use an address and phone number available during delivery.</p>
                    </div>
                </div>

                <div class="zyvora-checkout-fields">
                    <div class="zyvora-field zyvora-field-wide">
                        <label for="customer_name">Full Name</label>
                        <input id="customer_name" name="customer_name" value="{{ old('customer_name', $user->name) }}" required>
                        @error('customer_name') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="zyvora-field">
                        <label for="email">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="zyvora-field">
                        <label for="phone">Phone Number</label>
                        <input id="phone" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required>
                        @error('phone') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="zyvora-field zyvora-field-wide">
                        <label for="address">Delivery Address</label>
                        <input id="address" name="address" value="{{ old('address') }}" placeholder="House, road, area" required>
                        @error('address') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="zyvora-field">
                        <label for="city">City</label>
                        <input id="city" name="city" value="{{ old('city') }}" required>
                        @error('city') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="zyvora-field">
                        <label for="postal_code">Postal Code</label>
                        <input id="postal_code" name="postal_code" value="{{ old('postal_code') }}">
                        @error('postal_code') <small>{{ $message }}</small> @enderror
                    </div>

                    <div class="zyvora-field zyvora-field-wide">
                        <label for="notes">Order Notes</label>
                        <textarea id="notes" name="notes" rows="4" placeholder="Delivery instructions or helpful notes">{{ old('notes') }}</textarea>
                        @error('notes') <small>{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="zyvora-payment-choice">
                    <div class="zyvora-order-surface-head">
                        <span>02</span>
                        <div>
                            <h2>Payment Method</h2>
                            <p>Online payments can be added later without changing the order flow.</p>
                        </div>
                    </div>

                    <label class="zyvora-payment-option">
                        <input type="radio" name="payment_method" value="cash_on_delivery" checked>
                        <span class="zyvora-payment-mark"><i class="bi bi-cash-stack"></i></span>
                        <span>
                            <strong>Cash on Delivery</strong>
                            <small>Pay when your Zyvora order reaches you.</small>
                        </span>
                        <i class="bi bi-check-circle-fill"></i>
                    </label>
                </div>
            </div>

            <aside class="zyvora-checkout-summary">
                <div class="zyvora-order-surface-head">
                    <span>03</span>
                    <div>
                        <h2>Order Summary</h2>
                        <p>{{ $items->sum('quantity') }} item(s) in this order.</p>
                    </div>
                </div>

                <div class="zyvora-checkout-products">
                    @foreach ($items as $item)
                        <div class="zyvora-checkout-product">
                            <div class="zyvora-checkout-product-image">
                                @if ($item['product']->imageUrl())
                                    <img src="{{ $item['product']->imageUrl() }}" alt="{{ $item['product']->name }}">
                                @else
                                    <span>{{ substr($item['product']->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div>
                                <strong>{{ $item['product']->name }}</strong>
                                <small>Qty {{ $item['quantity'] }} / ${{ number_format((float) $item['product']->price, 2) }} each</small>
                            </div>
                            <strong>${{ number_format($item['subtotal'], 2) }}</strong>
                        </div>
                    @endforeach
                </div>

                <div class="zyvora-checkout-totals">
                    <div><span>Subtotal</span><strong>${{ number_format($subtotal, 2) }}</strong></div>
                    <div><span>Shipping</span><strong>{{ $shipping > 0 ? '$'.number_format($shipping, 2) : 'Free' }}</strong></div>
                    <div class="is-total"><span>Total</span><strong>${{ number_format($total, 2) }}</strong></div>
                </div>

                <button type="submit" class="zyvora-place-order-btn">
                    <i class="bi bi-shield-check"></i>
                    Place Order
                </button>

                <p class="zyvora-checkout-note">
                    By placing this order, you confirm the delivery information above.
                </p>
            </aside>
        </form>
    </div>
</section>

@endsection
