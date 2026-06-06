@props(['product', 'badge' => null])

<div class="zyvora-product-card">

    <div class="zyvora-product-image">
        <a href="{{ route('products.show', $product) }}" class="d-block h-100 text-reset">
            @if ($product->imageUrl())
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
            @else
                <div class="zyvora-product-image-placeholder">
                    {{ $product->name }}
                </div>
            @endif
        </a>

        @if ($badge)
            <span class="zyvora-discount-badge">{{ $badge }}</span>
        @elseif ($product->stock_quantity <= 0)
            <span class="zyvora-discount-badge">Out</span>
        @elseif ($product->featured)
            <span class="zyvora-discount-badge">Featured</span>
        @elseif ($product->discountPercentage())
            <span class="zyvora-discount-badge">-{{ $product->discountPercentage() }}%</span>
        @endif

        @php
            $isWishlisted = in_array($product->id, $wishlistProductIds ?? [], true);
        @endphp

        <form action="{{ $isWishlisted ? route('wishlist.destroy', $product) : route('wishlist.store', $product) }}" method="POST" class="zyvora-wishlist-form">
            @csrf
            @if ($isWishlisted)
                @method('DELETE')
            @endif

            <button class="zyvora-wishlist-btn {{ $isWishlisted ? 'is-active' : '' }}" type="submit" aria-label="{{ $isWishlisted ? 'Remove from wishlist' : 'Add to wishlist' }}">
                <i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }}"></i>
            </button>
        </form>
    </div>

    <div class="zyvora-product-info">
        <span class="zyvora-product-category">{{ $product->category_name }}</span>

        <div class="small fw-bold mt-1 {{ $product->stock_quantity > 0 ? 'text-success' : 'text-danger' }}">
            @if ($product->stock_quantity > 0)
                In Stock
            @else
                Out of Stock
            @endif
        </div>

        <h3 class="zyvora-product-title">
            <a href="{{ route('products.show', $product) }}" class="text-reset">
                {{ $product->name }}
            </a>
        </h3>

        <div class="zyvora-product-rating">
            @for ($star = 1; $star <= 5; $star++)
                @if ($product->rating >= $star)
                    <i class="bi bi-star-fill"></i>
                @elseif ($product->rating >= $star - 0.5)
                    <i class="bi bi-star-half"></i>
                @else
                    <i class="bi bi-star"></i>
                @endif
            @endfor
            <span>({{ number_format((float) $product->rating, 1) }})</span>
        </div>

        <div class="zyvora-product-price">
            <span class="new-price">${{ number_format((float) $product->price, 2) }}</span>

            @if ($product->old_price)
                <span class="old-price">${{ number_format((float) $product->old_price, 2) }}</span>
            @endif
        </div>

        @if ($product->stock_quantity > 0)
            <form action="{{ route('cart.store', $product) }}" method="POST" class="zyvora-cart-form">
                @csrf

                <button type="submit" class="zyvora-cart-btn">
                    <i class="bi bi-cart3"></i>
                    Add to Cart
                </button>
            </form>
        @else
            <span class="zyvora-cart-btn bg-secondary">
                <i class="bi bi-cart3"></i>
                Out of Stock
            </span>
        @endif
    </div>

</div>
