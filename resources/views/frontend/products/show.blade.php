@extends('layouts.app')

@section('content')

<section class="zyvora-products-section">
    <div class="container">

        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <div class="zyvora-product-card">
                    <div class="zyvora-product-image" style="height: 520px;">
                        @if ($product->imageUrl())
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                        @else
                            <div class="zyvora-product-image-placeholder">
                                {{ $product->name }}
                            </div>
                        @endif

                        @if ($product->discountPercentage())
                            <span class="zyvora-discount-badge">
                                -{{ $product->discountPercentage() }}%
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="zyvora-section-subtitle mb-0">
                        {{ $product->category_name }}
                    </span>

                    @if ($product->featured)
                        <span class="zyvora-section-subtitle mb-0">
                            Featured
                        </span>
                    @endif

                    @if ($product->stock_quantity > 0)
                        <span class="zyvora-section-subtitle mb-0 bg-success">
                            In Stock
                        </span>
                    @else
                        <span class="zyvora-section-subtitle mb-0 bg-danger">
                            Out of Stock
                        </span>
                    @endif
                </div>

                <h1 class="zyvora-section-title text-start mb-3">
                    {{ $product->name }}
                </h1>

                <div class="zyvora-product-rating mb-3">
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

                <div class="zyvora-product-price mb-4">
                    <span class="new-price">
                        ${{ number_format((float) $product->price, 2) }}
                    </span>

                    @if ($product->old_price)
                        <span class="old-price">
                            ${{ number_format((float) $product->old_price, 2) }}
                        </span>
                    @endif
                </div>

                @if ($product->short_description)
                    <p class="zyvora-section-text text-start mx-0 mb-4">
                        {{ $product->short_description }}
                    </p>
                @else
                    <p class="zyvora-section-text text-start mx-0 mb-4">
                        Discover {{ $product->name }} from Zyvora's premium {{ $product->category_name }} collection.
                    </p>
                @endif

                <div class="row g-3 mb-4">
                    @if ($product->brand)
                        <div class="col-sm-6">
                            <div class="p-3 bg-white border rounded">
                                <div class="text-muted small">Brand</div>
                                <div class="fw-bold">{{ $product->brand }}</div>
                            </div>
                        </div>
                    @endif

                    @if ($product->sku)
                        <div class="col-sm-6">
                            <div class="p-3 bg-white border rounded">
                                <div class="text-muted small">SKU</div>
                                <div class="fw-bold">{{ $product->sku }}</div>
                            </div>
                        </div>
                    @endif

                    <div class="col-sm-6">
                        <div class="p-3 bg-white border rounded">
                            <div class="text-muted small">Availability</div>

                            @if ($product->stock_quantity > 0)
                                <div class="fw-bold text-success">
                                    In Stock ({{ $product->stock_quantity }})
                                </div>
                            @else
                                <div class="fw-bold text-danger">
                                    Out of Stock
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    @if ($product->stock_quantity > 0)
                        <form action="{{ route('cart.store', $product) }}" method="POST">
                            @csrf

                            <button type="submit" class="zyvora-cart-btn px-4">
                                <i class="bi bi-cart3"></i>
                                Add to Cart
                            </button>
                        </form>
                    @else
                        <span class="zyvora-cart-btn px-4 bg-secondary">
                            <i class="bi bi-cart3"></i>
                            Out of Stock
                        </span>
                    @endif

                    @php
                        $isWishlisted = auth()->check() && ! auth()->user()->is_admin
                            ? auth()->user()->wishlistProducts()->whereKey($product->id)->exists()
                            : false;
                    @endphp
                    <form action="{{ $isWishlisted ? route('wishlist.destroy', $product) : route('wishlist.store', $product) }}" method="POST">
                        @csrf
                        @if ($isWishlisted)
                            @method('DELETE')
                        @endif
                        <button type="submit" class="zyvora-btn-light px-4 border-0">
                            <i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                            {{ $isWishlisted ? 'Saved to Wishlist' : 'Add to Wishlist' }}
                        </button>
                    </form>
                </div>

                @php
                    $detailItems = $product->detailItems();
                    $descriptionIntro = $product->descriptionIntro();
                @endphp

                @if ($product->description)
                    <div class="mb-4">
                        @if ($descriptionIntro)
                            <div class="mb-4">
                                <h2 class="h5 fw-bold mb-2">Description:</h2>
                                <p class="text-muted lh-lg mb-0">
                                    {{ $descriptionIntro }}
                                </p>
                            </div>
                        @endif

                        @if (count($detailItems))
                            <h2 class="h5 fw-bold mb-3">Product Details:</h2>
                            <ul class="zyvora-product-detail-list text-muted lh-lg mb-0">
                                @foreach ($detailItems as $item)
                                    <li>
                                        <span>{{ $item['label'] }}:</span>
                                        {{ $item['value'] }}
                                    </li>
                                @endforeach
                            </ul>
                        @elseif (! $descriptionIntro)
                            <p class="text-muted lh-lg mb-0">
                                {{ $product->description }}
                            </p>
                        @endif
                    </div>
                @endif

                <a href="{{ route('products.index') }}" class="zyvora-view-all-btn">
                    Back to Products
                </a>
            </div>
        </div>

        @if ($relatedProducts->count())
            <div class="zyvora-section-header mt-5 pt-5">
                <span class="zyvora-section-subtitle">
                    Related Items
                </span>

                <h2 class="zyvora-section-title">
                    You May Also Like
                </h2>

                <p class="zyvora-section-text">
                    More products from the same collection.
                </p>
            </div>

            <div class="row g-4">
                @foreach ($relatedProducts as $relatedProduct)
                    <div class="col-lg-3 col-md-6">
                        <x-product-card :product="$relatedProduct" />
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>

@endsection
