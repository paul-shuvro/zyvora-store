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
                         fetchpriority="high"
                         decoding="async"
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
                            <a href="{{ route('products.index') }}" class="zyvora-btn-primary">
                                     Shop Now
                            </a>

                            <a href="{{ route('products.index') }}" class="zyvora-btn-light">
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
                         alt="Electronic"
                         loading="lazy"
                         decoding="async"
                         class="zyvora-side-img">

                    <div class="zyvora-side-overlay"></div>

                    <div class="zyvora-side-content">
                        <span>Hot Deal</span>
                        <h3>Premium Electronic</h3>
                        <a href="{{ route('categories.show', 'electronic') }}">Shop Electronic</a>
                    </div>
                </div>

                <div class="zyvora-side-banner">
                    <img src="{{ $heroSection->imageUrl('fashion_image') }}"
                         alt="Fashion"
                         loading="lazy"
                         decoding="async"
                         class="zyvora-side-img zyvora-side-img-fashion">

                    <div class="zyvora-side-overlay"></div>

                    <div class="zyvora-side-content">
                        <span>Trending</span>
                        <h3>Fashion Essentials</h3>
                        <a href="{{ route('categories.show', 'fashion') }}">Explore Fashion</a>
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
                             alt="{{ $category->name }}"
                             loading="lazy"
                             decoding="async">

                        <div class="zyvora-category-overlay"></div>

                        <div class="zyvora-category-content">

                            <span>{{ $category->product_count }}+ Products</span>

                            <h3>{{ $category->name }}</h3>

                            <a href="{{ route('categories.show', $category) }}">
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

            <a href="{{ route('products.index') }}" class="zyvora-view-all-btn">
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
                    Discover premium products across fashion, electronic, beauty and lifestyle categories.
                </p>

                <a href="{{ route('products.index') }}" class="zyvora-promo-btn">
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
                Explore collections from top global brands across fashion, electronic and lifestyle.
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

                    <form action="{{ route('newsletter.store') }}" method="POST" class="zyvora-newsletter-form">
                        @csrf
                        <input type="hidden" name="source" value="homepage">

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Enter your email address">

                        <button type="submit">
                            Subscribe
                        </button>

                    </form>
                    @error('email')
                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                    @enderror

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
