@extends('layouts.admin')

@section('admin_content')
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Products</h1>
                <p class="text-muted mb-0">Manage product catalog, pricing, stock, and visibility.</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.products.create') }}" class="btn btn-dark">
                    Add Product
                </a>

                <a href="{{ route('admin.categories.edit') }}" class="btn btn-outline-secondary">
                    Categories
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

        <form action="{{ route('admin.products.edit') }}" method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-lg-5">
                <label for="search" class="form-label fw-bold">Search</label>
                <input type="text"
                       name="search"
                       id="search"
                       value="{{ $search }}"
                       class="form-control"
                       placeholder="Search by name, SKU, or brand">
            </div>

            <div class="col-lg-4">
                <label for="category" class="form-label fw-bold">Category</label>
                <select name="category" id="category" class="form-select">
                    <option value="">All categories</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected($selectedCategory === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-fill">
                    Filter
                </button>

                <a href="{{ route('admin.products.edit') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>

        <div class="table-responsive bg-white border rounded">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 86px;">Image</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th style="width: 190px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                @if ($product->imageUrl())
                                    <img src="{{ $product->imageUrl() }}"
                                         alt="{{ $product->name }}"
                                         class="rounded object-fit-cover"
                                         loading="lazy"
                                         decoding="async"
                                         style="width: 64px; height: 64px;">
                                @else
                                    <div class="rounded bg-light text-muted d-flex align-items-center justify-content-center text-center small"
                                         style="width: 64px; height: 64px;">
                                        No image
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $product->name }}</div>
                                <div class="text-muted small">
                                    SKU: {{ $product->sku ?: 'Not set' }}
                                </div>
                                <div class="text-muted small">
                                    Brand: {{ $product->brand ?: 'Not set' }}
                                </div>
                            </td>
                            <td>{{ $product->category_name }}</td>
                            <td>
                                <div class="fw-bold">${{ number_format((float) $product->price, 2) }}</div>

                                @if ($product->old_price)
                                    <div class="text-muted small text-decoration-line-through">
                                        ${{ number_format((float) $product->old_price, 2) }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if ($product->stock_quantity > 0)
                                    <span class="badge bg-success">
                                        {{ $product->stock_quantity }} in stock
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Out of stock
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @if ($product->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Hidden</span>
                                    @endif

                                    @if ($product->featured)
                                        <span class="badge bg-warning text-dark">Featured</span>
                                    @endif

                                    @if ($product->is_trending)
                                        <span class="badge bg-dark">Trending</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-secondary">
                                        View
                                    </a>

                                    <a href="{{ route('admin.products.item.edit', $product) }}" class="btn btn-sm btn-outline-dark">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product) }}"
                                          method="POST"
                                          data-confirm="Delete this product?">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <h2 class="h5 fw-bold mb-2">No products found</h2>
                                <p class="text-muted mb-3">Create a product or adjust your filters.</p>
                                <a href="{{ route('admin.products.create') }}" class="btn btn-dark">
                                    Add Product
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $products->links() }}
        </div>
    </div>
</section>
@endsection
