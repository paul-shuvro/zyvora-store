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

            <!-- Product 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=900" alt="Running Shoes">

                        <span class="zyvora-discount-badge">-20%</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Sports</span>

                        <h3 class="zyvora-product-title">
                            Premium Running Shoes
                        </h3>

                        <div class="zyvora-product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                            <span>(4.5)</span>
                        </div>

                        <div class="zyvora-product-price">
                            <span class="new-price">$120.00</span>
                            <span class="old-price">$150.00</span>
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
                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=900" alt="Headphones">

                        <span class="zyvora-discount-badge">-15%</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Electronics</span>

                        <h3 class="zyvora-product-title">
                            Wireless Headphones
                        </h3>

                        <div class="zyvora-product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star"></i>
                            <span>(4.0)</span>
                        </div>

                        <div class="zyvora-product-price">
                            <span class="new-price">$85.00</span>
                            <span class="old-price">$100.00</span>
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
                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=900" alt="Watch">

                        <span class="zyvora-discount-badge">-10%</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Accessories</span>

                        <h3 class="zyvora-product-title">
                            Modern Smart Watch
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
                            <span class="new-price">$199.00</span>
                            <span class="old-price">$220.00</span>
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
                        <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=900" alt="Fashion Hoodie">

                        <span class="zyvora-discount-badge">-25%</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Fashion</span>

                        <h3 class="zyvora-product-title">
                            Premium Fashion Hoodie
                        </h3>

                        <div class="zyvora-product-rating">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star"></i>
                            <span>(4.1)</span>
                        </div>

                        <div class="zyvora-product-price">
                            <span class="new-price">$60.00</span>
                            <span class="old-price">$80.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

            <!-- Product 5 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=900" alt="Beauty Product">

                        <span class="zyvora-discount-badge">-18%</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Beauty</span>

                        <h3 class="zyvora-product-title">
                            Luxury Beauty Kit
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
                            <span class="old-price">$120.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

            <!-- Product 6 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=900" alt="Home Lamp">

                        <span class="zyvora-discount-badge">-12%</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Home Living</span>

                        <h3 class="zyvora-product-title">
                            Modern Bedroom Lamp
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
                            <span class="new-price">$140.00</span>
                            <span class="old-price">$160.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

            <!-- Product 7 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=900" alt="Backpack">

                        <span class="zyvora-discount-badge">-22%</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Lifestyle</span>

                        <h3 class="zyvora-product-title">
                            Premium Travel Backpack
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
                            <span class="new-price">$75.00</span>
                            <span class="old-price">$95.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

            <!-- Product 8 -->
            <div class="col-lg-3 col-md-6">
                <div class="zyvora-product-card">

                    <div class="zyvora-product-image">
                        <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=900" alt="Sunglasses">

                        <span class="zyvora-discount-badge">-30%</span>

                        <button class="zyvora-wishlist-btn">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="zyvora-product-info">
                        <span class="zyvora-product-category">Accessories</span>

                        <h3 class="zyvora-product-title">
                            Stylish Sunglasses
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
                            <span class="new-price">$45.00</span>
                            <span class="old-price">$65.00</span>
                        </div>

                        <a href="#" class="zyvora-cart-btn">
                            <i class="bi bi-cart3"></i>
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

        </div>

        <div class="text-center mt-5">

            <a href="#" class="zyvora-view-all-btn">
                View All Products
            </a>

        </div>

    </div>


</section>

@endsection
