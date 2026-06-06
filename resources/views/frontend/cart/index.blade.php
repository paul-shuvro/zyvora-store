@extends(auth()->check() && ! auth()->user()->is_admin ? 'layouts.customer' : 'layouts.app')

@section(auth()->check() && ! auth()->user()->is_admin ? 'customer_content' : 'content')

<section class="zyvora-cart-page">
    <div class="container">
        <div class="zyvora-section-header">
            <span class="zyvora-section-subtitle">
                Shopping Cart
            </span>

            <h1 class="zyvora-section-title">
                Your Selected Products
            </h1>

            <p class="zyvora-section-text">
                Review quantities and totals before moving to checkout.
            </p>
        </div>

        @if ($items->isEmpty())
            <div class="zyvora-empty-cart">
                <h2 class="zyvora-section-title mb-3">
                    Your cart is empty
                </h2>

                <p class="zyvora-section-text mb-4">
                    Add products from Zyvora's collections to see them here.
                </p>

                <a href="{{ route('products.index') }}" class="zyvora-view-all-btn">
                    Browse Products
                </a>
            </div>
        @else
            <div class="zyvora-cart-panel">
                <div class="zyvora-cart-items">
                    @foreach ($items as $item)
                        @php
                            $product = $item['product'];
                        @endphp

                        <div class="zyvora-cart-item">
                            <a href="{{ route('products.show', $product) }}" class="zyvora-cart-item-image">
                                @if ($product->imageUrl())
                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
                                @else
                                    <div class="zyvora-product-image-placeholder">
                                        {{ $product->name }}
                                    </div>
                                @endif
                            </a>

                            <div>
                                <h2 class="zyvora-cart-item-title">
                                    <a href="{{ route('products.show', $product) }}" class="text-reset">
                                        {{ $product->name }}
                                    </a>
                                </h2>

                                <div class="zyvora-cart-item-meta">
                                    {{ $product->category_name }} / Stock {{ $product->stock_quantity }}
                                </div>

                                <div class="zyvora-cart-actions">
                                    <form action="{{ route('cart.update', $product) }}" method="POST" class="zyvora-cart-actions">
                                        @csrf
                                        @method('PATCH')

                                        <input type="number"
                                               name="quantity"
                                               value="{{ $item['quantity'] }}"
                                               min="1"
                                               max="{{ $product->stock_quantity }}"
                                               class="zyvora-cart-quantity"
                                               aria-label="Quantity for {{ $product->name }}">

                                        <button type="submit" class="zyvora-cart-update">
                                            Update
                                        </button>
                                    </form>

                                    <form action="{{ route('cart.destroy', $product) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="zyvora-cart-remove">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="zyvora-cart-item-price">
                                <strong>${{ number_format($item['subtotal'], 2) }}</strong>
                                <span>${{ number_format((float) $product->price, 2) }} each</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="zyvora-cart-summary">
                    <h2 class="zyvora-cart-item-title mb-3">
                        Cart Summary
                    </h2>

                    <div class="zyvora-cart-summary-row">
                        <span>Items</span>
                        <span>{{ $items->sum('quantity') }}</span>
                    </div>

                    <div class="zyvora-cart-summary-row">
                        <span>Subtotal</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>

                    <div class="zyvora-cart-summary-row">
                        <span>Shipping</span>
                        <span>Calculated later</span>
                    </div>

                    <div class="zyvora-cart-summary-row zyvora-cart-summary-total">
                        <span>Total</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>

                    <a href="{{ route('checkout.create') }}" class="zyvora-cart-btn mt-3">
                        Continue to Checkout
                    </a>
                </aside>
            </div>
        @endif
    </div>
</section>

@endsection
