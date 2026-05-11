@extends('layouts.app')

@section('content')

<!-- HERO SECTION START -->
<section class="zyvora-hero-section">
    <div class="container">

        <div class="row g-4 align-items-stretch">

            <!-- Main Hero Banner -->
            <div class="col-lg-8">
                <div class="zyvora-hero-main">

                    <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?q=80&w=1600"
                         alt="Zyvora Premium Shopping"
                         class="zyvora-hero-img">

                    <div class="zyvora-hero-overlay"></div>

                    <div class="zyvora-hero-content">
                        <span class="zyvora-hero-badge">
                            Step Into Summer 2026
                        </span>

                        <h1>
                            Elevate Your Lifestyle With Zyvora
                        </h1>

                        <p>
                            Discover fashion, electronics, lifestyle products and more with a modern global shopping experience.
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
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=1000"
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
                    <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=1000"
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

@endsection