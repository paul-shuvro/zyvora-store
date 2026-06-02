@extends('layouts.app')

@section('content')

<section class="zyvora-auth-page">
    <div class="container">
        <div class="zyvora-dashboard-head">
            <div>
                <span class="zyvora-section-subtitle">
                    Admin Dashboard
                </span>

                <h1 class="zyvora-auth-title">
                    Store Management
                </h1>

                <p class="zyvora-auth-text">
                    Manage the core Zyvora storefront from one protected admin space.
                </p>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="zyvora-auth-logout">
                    Admin Sign Out
                </button>
            </form>
        </div>

        <div class="zyvora-dashboard-grid">
            <div class="zyvora-dashboard-card">
                <span>Products</span>
                <h2>{{ $totalProducts }}</h2>
                <p>{{ $activeProducts }} active products, {{ $outOfStockProducts }} out of stock.</p>

                <a href="{{ route('admin.products.edit') }}">
                    Manage Products
                </a>
            </div>

            <div class="zyvora-dashboard-card">
                <span>Trending</span>
                <h2>{{ $trendingProducts }}</h2>
                <p>Products currently marked for trending sections.</p>

                <a href="{{ route('admin.homepage-sections.edit') }}">
                    Manage Sections
                </a>
            </div>

            <div class="zyvora-dashboard-card">
                <span>Storefront</span>
                <h2>Ready</h2>
                <p>Hero, categories, and homepage controls are protected now.</p>

                <a href="{{ route('admin.categories.edit') }}">
                    Manage Categories
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
