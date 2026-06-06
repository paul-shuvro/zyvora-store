@extends('layouts.admin')

@section('admin_content')
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Featured Categories</h1>
                <p class="text-muted mb-0">Manage homepage category cards, counts, order, and images.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.products.edit') }}" class="btn btn-outline-secondary">
                    Products
                </a>

                <a href="{{ route('admin.hero.edit') }}" class="btn btn-outline-secondary">
                    Hero Images
                </a>

                <a href="{{ route('admin.homepage-sections.edit') }}" class="btn btn-outline-secondary">
                    Sections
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
                Please check the category details and upload a valid image file up to 4MB.
            </div>
        @endif

        <form action="{{ route('admin.categories.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                @foreach ($categories as $category)
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100">
                            <img src="{{ $category->imageUrl() }}" class="card-img-top object-fit-cover" style="height: 220px;" alt="{{ $category->name }} preview" loading="lazy" decoding="async">

                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="category_{{ $category->id }}_name" class="form-label fw-bold">Category Name</label>
                                    <input type="text"
                                           name="categories[{{ $category->id }}][name]"
                                           id="category_{{ $category->id }}_name"
                                           value="{{ old("categories.{$category->id}.name", $category->name) }}"
                                           class="form-control @error("categories.{$category->id}.name") is-invalid @enderror">
                                    @error("categories.{$category->id}.name")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row g-3">
                                    <div class="col-6">
                                        <label for="category_{{ $category->id }}_product_count" class="form-label fw-bold">Products</label>
                                        <input type="number"
                                               min="0"
                                               name="categories[{{ $category->id }}][product_count]"
                                               id="category_{{ $category->id }}_product_count"
                                               value="{{ old("categories.{$category->id}.product_count", $category->product_count) }}"
                                               class="form-control @error("categories.{$category->id}.product_count") is-invalid @enderror">
                                    </div>

                                    <div class="col-6">
                                        <label for="category_{{ $category->id }}_sort_order" class="form-label fw-bold">Order</label>
                                        <input type="number"
                                               min="0"
                                               name="categories[{{ $category->id }}][sort_order]"
                                               id="category_{{ $category->id }}_sort_order"
                                               value="{{ old("categories.{$category->id}.sort_order", $category->sort_order) }}"
                                               class="form-control @error("categories.{$category->id}.sort_order") is-invalid @enderror">
                                    </div>
                                </div>

                                <div class="form-check form-switch mt-3">
                                    <input type="checkbox"
                                           name="categories[{{ $category->id }}][status]"
                                           value="1"
                                           id="category_{{ $category->id }}_status"
                                           class="form-check-input"
                                           @checked(old("categories.{$category->id}.status", $category->status))>
                                    <label for="category_{{ $category->id }}_status" class="form-check-label">
                                        Show on homepage
                                    </label>
                                </div>

                                <div class="mt-3">
                                    <label for="category_{{ $category->id }}_image" class="form-label fw-bold">Category Image</label>
                                    <input type="file"
                                           name="images[{{ $category->id }}]"
                                           id="category_{{ $category->id }}_image"
                                           class="form-control @error("images.{$category->id}") is-invalid @enderror"
                                           accept="image/*">
                                    @error("images.{$category->id}")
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
                    Save Categories
                </button>

                <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</section>
@endsection
