@extends('layouts.app')

@section('content')

<!-- HERO SECTION START -->
<section class="zyvora-hero-section">
    <div class="zyvora-hero-main">
        <img src="{{ $heroSection->imageUrl('main_image') }}"
             alt="Zyvora Premium Shopping"
             fetchpriority="high"
             decoding="async"
             class="zyvora-hero-img">

        <div class="zyvora-hero-overlay"></div>

        <div class="zyvora-hero-content">
            <span class="zyvora-hero-badge">{{ $heroSection->content('badge_text') }}</span>
            <h1>{{ $heroSection->content('title') }}</h1>
            <p>{{ $heroSection->content('description') }}</p>
            <div class="zyvora-hero-buttons">
                <a href="{{ $heroSection->content('primary_button_url') }}" class="zyvora-btn-primary">
                    {{ $heroSection->content('primary_button_text') }}
                </a>
                <a href="{{ $heroSection->content('secondary_button_url') }}" class="zyvora-btn-light">
                    {{ $heroSection->content('secondary_button_text') }}
                </a>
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

@if ($editorialShowcases->isNotEmpty())
<!-- EDITORIAL SHOWCASE SECTION -->
<section class="zyvora-editorial-showcase" data-editorial-showcase>
    <div class="zyvora-editorial-stage">
        @foreach ($editorialShowcases as $showcase)
            <article class="zyvora-editorial-panel {{ $loop->first ? 'is-active' : '' }}"
                     data-editorial-panel
                     data-editorial-index="{{ $loop->index }}">
                <img src="{{ $showcase->imageUrl() }}"
                     alt="{{ $showcase->title }}"
                     style="object-position: {{ $showcase->image_position }};"
                     loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                     decoding="async">

                <div class="zyvora-editorial-shade"></div>

                <div class="zyvora-editorial-copy">
                    @if ($showcase->subtitle)
                        <span>{{ $showcase->subtitle }}</span>
                    @endif

                    <h2>{{ $showcase->title }}</h2>

                    @if ($showcase->description)
                        <p>{{ $showcase->description }}</p>
                    @endif

                    <a href="{{ $showcase->button_url }}">{{ $showcase->button_text }}</a>
                </div>
            </article>
        @endforeach
    </div>

    @if ($editorialShowcases->count() > 1)
        <button type="button"
                class="zyvora-editorial-arrow zyvora-editorial-arrow-prev"
                data-editorial-prev
                aria-label="Previous editorial image">
            <i class="bi bi-chevron-left"></i>
        </button>

        <button type="button"
                class="zyvora-editorial-arrow zyvora-editorial-arrow-next"
                data-editorial-next
                aria-label="Next editorial image">
            <i class="bi bi-chevron-right"></i>
        </button>

        <div class="zyvora-editorial-controls" aria-label="Editorial showcase controls">
            @foreach ($editorialShowcases as $showcase)
                <button type="button"
                        class="{{ $loop->first ? 'is-active' : '' }}"
                        data-editorial-trigger
                        data-editorial-index="{{ $loop->index }}"
                        aria-label="Show {{ $showcase->title }}">
                    <img src="{{ $showcase->imageUrl() }}"
                         alt=""
                         style="object-position: {{ $showcase->image_position }};"
                         loading="lazy"
                         decoding="async">
                    <span class="zyvora-editorial-preview">
                        <img src="{{ $showcase->imageUrl() }}"
                             alt=""
                             style="object-position: {{ $showcase->image_position }};"
                             loading="lazy"
                             decoding="async">
                    </span>
                    <span>{{ str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT) }}</span>
                </button>
            @endforeach
        </div>

        <div class="zyvora-editorial-dots" aria-label="Editorial slider indicators">
            @foreach ($editorialShowcases as $showcase)
                <button type="button"
                        class="{{ $loop->first ? 'is-active' : '' }}"
                        data-editorial-dot
                        data-editorial-index="{{ $loop->index }}"
                        aria-label="Go to {{ $showcase->title }}"></button>
            @endforeach
        </div>
    @endif
</section>
@endif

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
