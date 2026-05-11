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

            <!-- Category Item -->
            <div class="col-lg-4 col-md-6">

                <div class="zyvora-category-card">

                    <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?q=80&w=1200"
                         alt="Fashion">

                    <div class="zyvora-category-overlay"></div>

                    <div class="zyvora-category-content">

                        <span>120+ Products</span>

                        <h3>Fashion</h3>

                        <a href="#">
                            Explore Category
                        </a>

                    </div>

                </div>

            </div>

            <!-- Category Item -->
            <div class="col-lg-4 col-md-6">

                <div class="zyvora-category-card">

                    <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=1200"
                         alt="Electronics">

                    <div class="zyvora-category-overlay"></div>

                    <div class="zyvora-category-content">

                        <span>85+ Products</span>

                        <h3>Electronics</h3>

                        <a href="#">
                            Explore Category
                        </a>

                    </div>

                </div>

            </div>

            <!-- Category Item -->
            <div class="col-lg-4 col-md-6">

                <div class="zyvora-category-card">

                    <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?q=80&w=1200"
                         alt="Beauty">

                    <div class="zyvora-category-overlay"></div>

                    <div class="zyvora-category-content">

                        <span>60+ Products</span>

                        <h3>Beauty</h3>

                        <a href="#">
                            Explore Category
                        </a>

                    </div>

                </div>

            </div>

            <!-- Category Item -->
            <div class="col-lg-4 col-md-6">

                <div class="zyvora-category-card">

                    <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=1200"
                         alt="Sports">

                    <div class="zyvora-category-overlay"></div>

                    <div class="zyvora-category-content">

                        <span>90+ Products</span>

                        <h3>Sports</h3>

                        <a href="#">
                            Explore Category
                        </a>

                    </div>

                </div>

            </div>

            <!-- Category Item -->
            <div class="col-lg-4 col-md-6">

                <div class="zyvora-category-card">

                    <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=1200"
                         alt="Home Living">

                    <div class="zyvora-category-overlay"></div>

                    <div class="zyvora-category-content">

                        <span>75+ Products</span>

                        <h3>Home & Living</h3>

                        <a href="#">
                            Explore Category
                        </a>

                    </div>

                </div>

            </div>

            <!-- Category Item -->
            <div class="col-lg-4 col-md-6">

                <div class="zyvora-category-card">

                    <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=1200"
                         alt="Lifestyle">

                    <div class="zyvora-category-overlay"></div>

                    <div class="zyvora-category-content">

                        <span>110+ Products</span>

                        <h3>Lifestyle</h3>

                        <a href="#">
                            Explore Category
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
