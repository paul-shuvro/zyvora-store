@extends('layouts.customer')

@push('styles')
<style>
    .zyvora-saved-addresses{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-bottom:24px}
    .zyvora-saved-address{display:block;padding:16px;border:1px solid #e5e1d5;border-radius:8px;background:#fff;cursor:pointer;transition:border-color .2s ease,box-shadow .2s ease}
    .zyvora-saved-address:hover,.zyvora-saved-address:has(input:checked){border-color:#ff6600;box-shadow:0 8px 24px rgba(255,102,0,.09)}
    .zyvora-saved-address input{accent-color:#ff6600}
    .zyvora-saved-address strong,.zyvora-saved-address span{display:block}
    .zyvora-saved-address strong{margin:7px 0 3px}
    .zyvora-saved-address span{color:#727982;font-size:12px;line-height:1.55}
    .zyvora-check-control{display:flex;align-items:center;gap:9px;color:#4f5861;font-size:13px;font-weight:700}
    .zyvora-check-control input{accent-color:#ff6600}
    @media(max-width:650px){.zyvora-saved-addresses{grid-template-columns:1fr}}
</style>
@endpush

@section('customer_content')

<section class="zyvora-order-page">
    <div class="container">
        <div class="zyvora-order-heading">
            <div>
                <span class="zyvora-section-subtitle">Secure Checkout</span>
                <h1>Complete Your Order</h1>
                <p>Confirm delivery details and choose your preferred secure payment method.</p>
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

                @if ($addresses->isNotEmpty())
                    <div class="zyvora-saved-addresses">
                        @foreach ($addresses as $savedAddress)
                            <label class="zyvora-saved-address">
                                <input type="radio" name="saved_address_choice"
                                    data-name="{{ $savedAddress->recipient_name }}"
                                    data-phone="{{ $savedAddress->phone }}"
                                    data-address="{{ $savedAddress->address }}"
                                    data-city="{{ $savedAddress->city }}"
                                    data-postal="{{ $savedAddress->postal_code }}"
                                    @checked($savedAddress->is_default && ! old('address'))>
                                <strong>{{ $savedAddress->label }}{{ $savedAddress->is_default ? ' / Default' : '' }}</strong>
                                <span>{{ $savedAddress->recipient_name }} / {{ $savedAddress->phone }}</span>
                                <span>{{ $savedAddress->address }}, {{ $savedAddress->city }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif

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

                    <div class="zyvora-field zyvora-field-wide">
                        <label class="zyvora-check-control">
                            <input type="checkbox" name="save_address" value="1" @checked(old('save_address'))>
                            Save these delivery details to my address book
                        </label>
                    </div>
                </div>

                <div class="zyvora-payment-choice">
                    <div class="zyvora-order-surface-head">
                        <span>02</span>
                        <div>
                            <h2>Payment Method</h2>
                            <p>Pay on delivery or complete payment securely through SSLCommerz.</p>
                        </div>
                    </div>

                    <label class="zyvora-payment-option">
                        <input type="radio" name="payment_method" value="cash_on_delivery" @checked(old('payment_method', 'cash_on_delivery') === 'cash_on_delivery')>
                        <span class="zyvora-payment-mark"><i class="bi bi-cash-stack"></i></span>
                        <span>
                            <strong>Cash on Delivery</strong>
                            <small>Pay when your Zyvora order reaches you.</small>
                        </span>
                        <i class="bi bi-check-circle-fill"></i>
                    </label>

                    <label class="zyvora-payment-option {{ $onlinePaymentAvailable ? '' : 'is-disabled' }}">
                        <input type="radio" name="payment_method" value="sslcommerz" @checked(old('payment_method') === 'sslcommerz') @disabled(! $onlinePaymentAvailable)>
                        <span class="zyvora-payment-mark"><i class="bi bi-shield-lock-fill"></i></span>
                        <span>
                            <strong>Online Payment</strong>
                            <small>{{ $onlinePaymentAvailable ? 'Pay securely by card, mobile banking, or supported gateway options.' : 'Online payment setup is currently unavailable.' }}</small>
                        </span>
                        <i class="bi bi-check-circle-fill"></i>
                    </label>
                    @error('payment_method') <small class="text-danger d-block mt-2">{{ $message }}</small> @enderror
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
                    Online payments are verified by the gateway before an order is marked paid.
                </p>
            </aside>
        </form>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('[name="saved_address_choice"]').forEach((choice) => {
        choice.addEventListener('change', () => {
            const fields = {customer_name: 'name', phone: 'phone', address: 'address', city: 'city', postal_code: 'postal'};
            Object.entries(fields).forEach(([id, key]) => {
                const input = document.getElementById(id);
                if (input) input.value = choice.dataset[key] || '';
            });
        });
        if (choice.checked) choice.dispatchEvent(new Event('change'));
    });
</script>
@endpush
