@extends('layouts.app')

@section('content')

<section class="zyvora-products-section">
    <div class="container">

        <div class="zyvora-section-header">
            <span class="zyvora-section-subtitle">
                Search
            </span>

            <h1 class="zyvora-section-title">
                Search Results
            </h1>

            @if ($query !== '')
                <p class="zyvora-section-text">
                    Showing results for "{{ $query }}".
                </p>
            @else
                <p class="zyvora-section-text">
                    Type a product name or category to find what you're looking for.
                </p>
            @endif
        </div>

        @if ($query === '')
            <div class="text-center py-5">
                <h2 class="h4 fw-bold mb-2">Start your search</h2>
                <p class="text-muted mb-4">
                    Use the search box above to find products.
                </p>

                <a href="{{ route('products.index') }}" class="zyvora-view-all-btn">
                    Browse All Products
                </a>
            </div>
        @elseif ($products->count())
            <div class="row g-4">
                @foreach ($products as $product)
                    <div class="col-lg-3 col-md-6">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <h2 class="h4 fw-bold mb-2">No products found</h2>
                <p class="text-muted mb-4">
                    Try searching with a different product or category name.
                </p>

                <a href="{{ route('products.index') }}" class="zyvora-view-all-btn">
                    Browse All Products
                </a>
            </div>
        @endif

    </div>
</section>

@endsection