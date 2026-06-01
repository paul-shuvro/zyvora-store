@extends('layouts.app')

@section('content')

<section class="zyvora-products-section">
    <div class="container">

        <div class="zyvora-section-header">
            <span class="zyvora-section-subtitle">
                Category
            </span>

            <h1 class="zyvora-section-title">
                {{ $category->name }}
            </h1>

            <p class="zyvora-section-text">
                Explore {{ $category->name }} products from Zyvora's premium collection.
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
                <p class="text-muted mb-4">
                    Products for this category will be added soon.
                </p>

                <a href="{{ route('products.index') }}" class="zyvora-view-all-btn">
                    Browse All Products
                </a>
            </div>
        @endif

    </div>
</section>

@endsection