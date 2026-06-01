@props(['product', 'badge' => null])

<div class="zyvora-product-card">

    <div class="zyvora-product-image">
        <a href="{{ route('products.show', $product) }}" class="d-block h-100 text-reset">
            @if ($product->imageUrl())
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
            @else
                <div class="zyvora-product-image-placeholder">
                    {{ $product->name }}
                </div>
            @endif
        </a>

        @if ($badge)
            <span class="zyvora-discount-badge">{{ $badge }}</span>
        @elseif ($product->discountPercentage())
            <span class="zyvora-discount-badge">-{{ $product->discountPercentage() }}%</span>
        @endif

        <button class="zyvora-wishlist-btn" type="button">
            <i class="bi bi-heart"></i>
        </button>
    </div>

    <div class="zyvora-product-info">
        <span class="zyvora-product-category">{{ $product->category_name }}</span>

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

        <a href="#" class="zyvora-cart-btn">
            <i class="bi bi-cart3"></i>
            Add to Cart
        </a>
    </div>

</div>