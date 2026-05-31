@extends('layouts.app')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Homepage Products</h1>
                <p class="text-muted mb-0">Manage homepage product cards, pricing, ratings, order, images, and sections.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.categories.edit') }}" class="btn btn-outline-secondary">
                    Categories
                </a>

                <a href="{{ route('admin.hero.edit') }}" class="btn btn-outline-secondary">
                    Hero Images
                </a>

                <a href="{{ route('home') }}" class="btn btn-outline-dark">
                    View Home
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                Please check the product details and upload valid image files up to 4MB.
            </div>
        @endif

        <form action="{{ route('admin.products.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                @foreach ($products as $product)
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100">
                            <img src="{{ $product->imageUrl() }}" class="card-img-top object-fit-cover" style="height: 220px;" alt="{{ $product->name }} preview">

                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="product_{{ $product->id }}_name" class="form-label fw-bold">Product Title</label>
                                    <input type="text"
                                           name="products[{{ $product->id }}][name]"
                                           id="product_{{ $product->id }}_name"
                                           value="{{ old("products.{$product->id}.name", $product->name) }}"
                                           class="form-control @error("products.{$product->id}.name") is-invalid @enderror">
                                    @error("products.{$product->id}.name")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="product_{{ $product->id }}_category_name" class="form-label fw-bold">Category Label</label>
                                    <input type="text"
                                           name="products[{{ $product->id }}][category_name]"
                                           id="product_{{ $product->id }}_category_name"
                                           value="{{ old("products.{$product->id}.category_name", $product->category_name) }}"
                                           class="form-control @error("products.{$product->id}.category_name") is-invalid @enderror">
                                    @error("products.{$product->id}.category_name")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row g-3">
                                    <div class="col-6">
                                        <label for="product_{{ $product->id }}_price" class="form-label fw-bold">Price</label>
                                        <input type="number"
                                               min="0"
                                               step="0.01"
                                               name="products[{{ $product->id }}][price]"
                                               id="product_{{ $product->id }}_price"
                                               value="{{ old("products.{$product->id}.price", $product->price) }}"
                                               class="form-control @error("products.{$product->id}.price") is-invalid @enderror">
                                    </div>

                                    <div class="col-6">
                                        <label for="product_{{ $product->id }}_old_price" class="form-label fw-bold">Old Price</label>
                                        <input type="number"
                                               min="0"
                                               step="0.01"
                                               name="products[{{ $product->id }}][old_price]"
                                               id="product_{{ $product->id }}_old_price"
                                               value="{{ old("products.{$product->id}.old_price", $product->old_price) }}"
                                               class="form-control @error("products.{$product->id}.old_price") is-invalid @enderror">
                                    </div>

                                    <div class="col-6">
                                        <label for="product_{{ $product->id }}_rating" class="form-label fw-bold">Rating</label>
                                        <input type="number"
                                               min="0"
                                               max="5"
                                               step="0.1"
                                               name="products[{{ $product->id }}][rating]"
                                               id="product_{{ $product->id }}_rating"
                                               value="{{ old("products.{$product->id}.rating", $product->rating) }}"
                                               class="form-control @error("products.{$product->id}.rating") is-invalid @enderror">
                                    </div>

                                    <div class="col-6">
                                        <label for="product_{{ $product->id }}_sort_order" class="form-label fw-bold">Order</label>
                                        <input type="number"
                                               min="0"
                                               name="products[{{ $product->id }}][sort_order]"
                                               id="product_{{ $product->id }}_sort_order"
                                               value="{{ old("products.{$product->id}.sort_order", $product->sort_order) }}"
                                               class="form-control @error("products.{$product->id}.sort_order") is-invalid @enderror">
                                    </div>
                                </div>

                                <div class="form-check form-switch mt-3">
                                    <input type="checkbox"
                                           name="products[{{ $product->id }}][is_trending]"
                                           value="1"
                                           id="product_{{ $product->id }}_is_trending"
                                           class="form-check-input"
                                           @checked(old("products.{$product->id}.is_trending", $product->is_trending))>
                                    <label for="product_{{ $product->id }}_is_trending" class="form-check-label">
                                        Show in Trending Products
                                    </label>
                                </div>

                                <div class="form-check form-switch mt-2">
                                    <input type="checkbox"
                                           name="products[{{ $product->id }}][is_best_seller]"
                                           value="1"
                                           id="product_{{ $product->id }}_is_best_seller"
                                           class="form-check-input"
                                           @checked(old("products.{$product->id}.is_best_seller", $product->is_best_seller))>
                                    <label for="product_{{ $product->id }}_is_best_seller" class="form-check-label">
                                        Show in Best Sellers
                                    </label>
                                </div>

                                <div class="form-check form-switch mt-2">
                                    <input type="checkbox"
                                           name="products[{{ $product->id }}][is_new_arrival]"
                                           value="1"
                                           id="product_{{ $product->id }}_is_new_arrival"
                                           class="form-check-input"
                                           @checked(old("products.{$product->id}.is_new_arrival", $product->is_new_arrival))>
                                    <label for="product_{{ $product->id }}_is_new_arrival" class="form-check-label">
                                        Show in New Arrivals
                                    </label>
                                </div>

                                <div class="mt-3">
                                    <label for="product_{{ $product->id }}_image" class="form-label fw-bold">Product Image</label>
                                    <input type="file"
                                           name="images[{{ $product->id }}]"
                                           id="product_{{ $product->id }}_image"
                                           class="form-control @error("images.{$product->id}") is-invalid @enderror"
                                           accept="image/*">
                                    @error("images.{$product->id}")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex gap-3">
                <button type="submit" class="btn btn-dark px-4">
                    Save Products
                </button>

                <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</section>
@endsection
