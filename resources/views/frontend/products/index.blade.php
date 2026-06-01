@extends('layouts.app')

@section('content')

<section class="zyvora-products-section">
    <div class="container">

        <div class="zyvora-section-header">
            <span class="zyvora-section-subtitle">
                Shop Collection
            </span>

            <h1 class="zyvora-section-title">
                All Products
            </h1>

            <p class="zyvora-section-text">
                Explore premium products selected for modern shopping.
            </p>
        </div>

        @if ($products->count())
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
                <p class="text-muted mb-0">Please check back soon for new arrivals.</p>
            </div>
        @endif

    </div>
</section>

@endsection