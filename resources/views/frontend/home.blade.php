@extends('layouts.app')

@section('content')

<!-- HERO SECTION START -->
<section class="zyvora-hero-section">
    <div class="container">

        <div class="row g-4 align-items-stretch">

            <!-- Main Hero Banner -->
            <div class="col-lg-8">
                <div class="zyvora-hero-main">

                    <img src="{{ $heroSection->imageUrl('main_image') }}"
                         alt="Zyvora Premium Shopping"
                         class="zyvora-hero-img">

                    <div class="zyvora-hero-overlay"></div>

                    <div class="zyvora-hero-content">
                        <span class="zyvora-hero-badge">
                            Step Into 2026
                        </span>

                        <h1>
                            Elevate Your Lifestyle With Zyvora
                        </h1>

                        <p>
                            Step into a new era of premium fashion where refined craftsmanship, contemporary design, and timeless elegance define every collection.
                        </p>

                        <div class="zyvora-hero-buttons">
                            <a href="#" class="zyvora-btn-primary">
                                Shop Now
                            </a>

                            <a href="#" class="zyvora-btn-light">
                                Explore Deals
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Side Banners -->
            <div class="col-lg-4">

                <div class="zyvora-side-banner mb-4">
                    <img src="{{ $heroSection->imageUrl('electronics_image') }}"
                         alt="Electronics"
                         class="zyvora-side-img">

                    <div class="zyvora-side-overlay"></div>

                    <div class="zyvora-side-content">
                        <span>Hot Deal</span>
                        <h3>Premium Electronics</h3>
                        <a href="#">Shop Electronics</a>
                    </div>
                </div>

                <div class="zyvora-side-banner">
                    <img src="{{ $heroSection->imageUrl('fashion_image') }}"
                         alt="Fashion"
                         class="zyvora-side-img">

                    <div class="zyvora-side-overlay"></div>

                    <div class="zyvora-side-content">
                        <span>Trending</span>
                        <h3>Fashion Essentials</h3>
                        <a href="#">Explore Fashion</a>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>
<!-- HERO SECTION END -->

<!-- FEATURED CATEGORIES -->
<section class="zyvora-categories-section">

    <div class="container">

        <!-- Section Heading -->
        <div class="zyvora-section-header">

            <span class="zyvora-section-subtitle">
                Top Categories
            </span>

            <h2 class="zyvora-section-title">
                Featured Categories
            </h2>

            <p class="zyvora-section-text">
                Explore premium categories designed for modern shopping experiences.
            </p>

        </div>

        <!-- Categories Grid -->
        <div class="row g-4">

            @foreach ($categories as $category)
                <div class="col-lg-4 col-md-6">

                    <div class="zyvora-category-card">

                        <img src="{{ $category->imageUrl() }}"
                             alt="{{ $category->name }}">

                        <div class="zyvora-category-overlay"></div>

                        <div class="zyvora-category-content">

                            <span>{{ $category->product_count }}+ Products</span>

                            <h3>{{ $category->name }}</h3>

                            <a href="#">
                                Explore Category
                            </a>

                        </div>

                    </div>

                </div>
            @endforeach

        </div>

    </div>

</section>

<!-- TRENDING PRODUCTS SECTION -->
<section class="zyvora-products-section">

    <div class="container">

        <!-- Section Heading -->
        <div class="zyvora-section-header">

            <span class="zyvora-section-subtitle">
                Popular Now
            </span>

            <h2 class="zyvora-section-title">
                Trending Products
            </h2>

            <p class="zyvora-section-text">
                Discover the most loved products selected for premium shopping.
            </p>

        </div>

        <!-- Products Grid -->
        <div class="row g-4">

            @foreach ($trendingProducts as $product)
                <div class="col-lg-3 col-md-6">
                    <x-product-card :product="$product" />
                </div>
            @endforeach

        </div>

        <div class="text-center mt-5">

            <a href="#" class="zyvora-view-all-btn">
                View All Products
            </a>

        </div>

    </div>


</section>

@php
    $bestSellersSection = $homepageProductSections->get('best-sellers');
    $newArrivalsSection = $homepageProductSections->get('new-arrivals');
@endphp

@if ($bestSellersSection)
<!-- BEST SELLERS SECTION -->
<section class="zyvora-products-section {{ $bestSellersSection->css_class }}">

    <div class="container">

        <div class="zyvora-section-header">

            <span class="zyvora-section-subtitle">
                {{ $bestSellersSection->subtitle }}
            </span>

            <h2 class="zyvora-section-title">
                {{ $bestSellersSection->title }}
            </h2>

            <p class="zyvora-section-text">
                {{ $bestSellersSection->description }}
            </p>

        </div>

        <div class="row g-4">

            @foreach ($bestSellersSection->products as $product)
                <div class="col-lg-3 col-md-6">
                    <x-product-card :product="$product" badge="Best" />
                </div>
            @endforeach

            @if (false)
            <!-- Product 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=900" alt="Smart Watch">

                        <span class="zyvora-discount-badge">Best</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Accessories</span>

                        <h3 class="zyvora-product-title">
                            Elite Smart Watch
                        </h3>

                        <div class="zyvora-product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span>(4.8)</span>
                        </div>

                        <div class="zyvora-product-price">
                            <span class="new-price">$180.00</span>
                            <span class="old-price">$220.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

            <!-- Product 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=900" alt="Shoes">

                        <span class="zyvora-discount-badge">Hot</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Sports</span>

                        <h3 class="zyvora-product-title">
                            Pro Running Sneakers
                        </h3>

                        <div class="zyvora-product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star"></i>
                            <span>(4.3)</span>
                        </div>

                        <div class="zyvora-product-price">
                            <span class="new-price">$110.00</span>
                            <span class="old-price">$145.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

            <!-- Product 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=900" alt="Headphones">

                        <span class="zyvora-discount-badge">Top</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Electronics</span>

                        <h3 class="zyvora-product-title">
                            Noise Control Headphones
                        </h3>

                        <div class="zyvora-product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span>(4.7)</span>
                        </div>

                        <div class="zyvora-product-price">
                            <span class="new-price">$95.00</span>
                            <span class="old-price">$130.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

            <!-- Product 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=900" alt="Sunglasses">

                        <span class="zyvora-discount-badge">Sale</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Fashion</span>

                        <h3 class="zyvora-product-title">
                            Luxury Sunglasses
                        </h3>

                        <div class="zyvora-product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span>(4.9)</span>
                        </div>

                        <div class="zyvora-product-price">
                            <span class="new-price">$55.00</span>
                            <span class="old-price">$80.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

            @endif

        </div>

        <div class="text-center mt-5">
            <a href="#" class="zyvora-view-all-btn">
                {{ $bestSellersSection->button_text }}
            </a>
        </div>

    </div>

</section>
@endif

@if ($newArrivalsSection)
<!-- NEW ARRIVALS SECTION -->
<section class="zyvora-products-section {{ $newArrivalsSection->css_class }}">

    <div class="container">

        <div class="zyvora-section-header">

            <span class="zyvora-section-subtitle">
                {{ $newArrivalsSection->subtitle }}
            </span>

            <h2 class="zyvora-section-title">
                {{ $newArrivalsSection->title }}
            </h2>

            <p class="zyvora-section-text">
                {{ $newArrivalsSection->description }}
            </p>

        </div>

        <div class="row g-4">

            @foreach ($newArrivalsSection->products as $product)
                <div class="col-lg-3 col-md-6">
                    <x-product-card :product="$product" badge="New" />
                </div>
            @endforeach

            @if (false)
            <!-- Product 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=900" alt="Fashion Jacket">

                        <span class="zyvora-discount-badge">New</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Fashion</span>

                        <h3 class="zyvora-product-title">
                            Modern Streetwear Jacket
                        </h3>

                        <div class="zyvora-product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star"></i>
                            <span>(4.2)</span>
                        </div>

                        <div class="zyvora-product-price">
                            <span class="new-price">$90.00</span>
                            <span class="old-price">$115.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

            <!-- Product 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=900" alt="Beauty Set">

                        <span class="zyvora-discount-badge">New</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Beauty</span>

                        <h3 class="zyvora-product-title">
                            Glow Beauty Essentials
                        </h3>

                        <div class="zyvora-product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span>(4.6)</span>
                        </div>

                        <div class="zyvora-product-price">
                            <span class="new-price">$65.00</span>
                            <span class="old-price">$90.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

            <!-- Product 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=900" alt="Smartphone">

                        <span class="zyvora-discount-badge">New</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Electronics</span>

                        <h3 class="zyvora-product-title">
                            Next Gen Smartphone
                        </h3>

                        <div class="zyvora-product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star"></i>
                            <span>(4.4)</span>
                        </div>

                        <div class="zyvora-product-price">
                            <span class="new-price">$699.00</span>
                            <span class="old-price">$760.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

            <!-- Product 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=900" alt="Home Decor">

                        <span class="zyvora-discount-badge">New</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Home Living</span>

                        <h3 class="zyvora-product-title">
                            Premium Home Decor Set
                        </h3>

                        <div class="zyvora-product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span>(4.7)</span>
                        </div>

                        <div class="zyvora-product-price">
                            <span class="new-price">$150.00</span>
                            <span class="old-price">$190.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

            @endif

        </div>

        <div class="text-center mt-5">
            <a href="#" class="zyvora-view-all-btn">
                {{ $newArrivalsSection->button_text }}
            </a>
        </div>

    </div>

</section>
@endif

<!-- PROMOTIONAL BANNER -->
<section class="zyvora-promo-section">

    <div class="container">

        <div class="zyvora-promo-banner">

            <div class="zyvora-promo-content">

                <span>LIMITED TIME OFFER</span>

                <h2>
                    Mega Sale Up To 60% Off
                </h2>

                <p>
                    Discover premium products across fashion, electronics, beauty and lifestyle categories.
                </p>

                <a href="#" class="zyvora-promo-btn">
                    Shop The Sale
                </a>

            </div>

        </div>

    </div>

</section>

<!-- BRAND SHOWCASE SECTION -->
<section class="zyvora-brand-section">

    <div class="container">

        <div class="zyvora-section-header">

            <span class="zyvora-section-subtitle">
                Trusted Brands
            </span>

            <h2 class="zyvora-section-title">
                Shop By Premium Brands
            </h2>

            <p class="zyvora-section-text">
                Explore collections from top global brands across fashion, electronics and lifestyle.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-2 col-md-4 col-6">
                <div class="zyvora-brand-card">
                    <h4>Apple</h4>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="zyvora-brand-card">
                    <h4>Samsung</h4>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="zyvora-brand-card">
                    <h4>Nike</h4>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="zyvora-brand-card">
                    <h4>Adidas</h4>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="zyvora-brand-card">
                    <h4>Sony</h4>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="zyvora-brand-card">
                    <h4>Puma</h4>
                </div>
            </div>

        </div>

    </div>

</section>
<!-- NEWSLETTER SECTION -->
<section class="zyvora-newsletter-section">

    <div class="container">

        <div class="zyvora-newsletter-box">

            <div class="row align-items-center">

                <div class="col-lg-6 mb-4 mb-lg-0">

                    <span class="zyvora-newsletter-subtitle">
                        Join Zyvora
                    </span>

                    <h2>
                        Get Premium Deals First
                    </h2>

                    <p>
                        Subscribe to receive exclusive offers, new arrivals, and shopping updates.
                    </p>

                </div>

                <div class="col-lg-6">

                    <form class="zyvora-newsletter-form">

                        <input type="email"
                               placeholder="Enter your email address">

                        <button type="submit">
                            Subscribe
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
