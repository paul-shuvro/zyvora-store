@extends('layouts.admin')

@section('admin_content')
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Homepage Sections</h1>
                <p class="text-muted mb-0">Manage Best Sellers, New Arrivals, section text, product selection, and order.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.products.edit') }}" class="btn btn-outline-secondary">
                    Products
                </a>

                <a href="{{ route('admin.categories.edit') }}" class="btn btn-outline-secondary">
                    Categories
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
                Please check the section details and selected products.
            </div>
        @endif

        <form action="{{ route('admin.homepage-sections.update') }}" method="POST">
            @csrf

            <div class="row g-4">
                @foreach ($sections as $section)
                    @php
                        $selectedProducts = $section->products->keyBy('id');
                    @endphp

                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                                    <div>
                                        <h2 class="h5 fw-bold mb-1">{{ $section->name }}</h2>
                                        <p class="text-muted mb-0">{{ $section->slug }}</p>
                                    </div>

                                    <div class="form-check form-switch">
                                        <input type="checkbox"
                                               name="sections[{{ $section->id }}][status]"
                                               value="1"
                                               id="section_{{ $section->id }}_status"
                                               class="form-check-input"
                                               @checked(old("sections.{$section->id}.status", $section->status))>
                                        <label for="section_{{ $section->id }}_status" class="form-check-label">
                                            Show section
                                        </label>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-lg-3 col-md-6">
                                        <label for="section_{{ $section->id }}_subtitle" class="form-label fw-bold">Subtitle</label>
                                        <input type="text"
                                               name="sections[{{ $section->id }}][subtitle]"
                                               id="section_{{ $section->id }}_subtitle"
                                               value="{{ old("sections.{$section->id}.subtitle", $section->subtitle) }}"
                                               class="form-control @error("sections.{$section->id}.subtitle") is-invalid @enderror">
                                    </div>

                                    <div class="col-lg-3 col-md-6">
                                        <label for="section_{{ $section->id }}_title" class="form-label fw-bold">Title</label>
                                        <input type="text"
                                               name="sections[{{ $section->id }}][title]"
                                               id="section_{{ $section->id }}_title"
                                               value="{{ old("sections.{$section->id}.title", $section->title) }}"
                                               class="form-control @error("sections.{$section->id}.title") is-invalid @enderror">
                                    </div>

                                    <div class="col-lg-3 col-md-6">
                                        <label for="section_{{ $section->id }}_button_text" class="form-label fw-bold">Button Text</label>
                                        <input type="text"
                                               name="sections[{{ $section->id }}][button_text]"
                                               id="section_{{ $section->id }}_button_text"
                                               value="{{ old("sections.{$section->id}.button_text", $section->button_text) }}"
                                               class="form-control @error("sections.{$section->id}.button_text") is-invalid @enderror">
                                    </div>

                                    <div class="col-lg-3 col-md-6">
                                        <label for="section_{{ $section->id }}_sort_order" class="form-label fw-bold">Section Order</label>
                                        <input type="number"
                                               min="0"
                                               name="sections[{{ $section->id }}][sort_order]"
                                               id="section_{{ $section->id }}_sort_order"
                                               value="{{ old("sections.{$section->id}.sort_order", $section->sort_order) }}"
                                               class="form-control @error("sections.{$section->id}.sort_order") is-invalid @enderror">
                                    </div>

                                    <div class="col-12">
                                        <label for="section_{{ $section->id }}_description" class="form-label fw-bold">Description</label>
                                        <textarea name="sections[{{ $section->id }}][description]"
                                                  id="section_{{ $section->id }}_description"
                                                  rows="2"
                                                  class="form-control @error("sections.{$section->id}.description") is-invalid @enderror">{{ old("sections.{$section->id}.description", $section->description) }}</textarea>
                                    </div>
                                </div>

                                <div class="table-responsive mt-4">
                                    <table class="table align-middle">
                                        <thead>
                                            <tr>
                                                <th style="width: 120px;">Show</th>
                                                <th>Product</th>
                                                <th style="width: 160px;">Order</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($products as $product)
                                                @php
                                                    $selectedProduct = $selectedProducts->get($product->id);
                                                @endphp

                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                            <input type="checkbox"
                                                                   name="products[{{ $section->id }}][]"
                                                                   value="{{ $product->id }}"
                                                                   id="section_{{ $section->id }}_product_{{ $product->id }}"
                                                                   class="form-check-input"
                                                                   @checked($selectedProduct)>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <label for="section_{{ $section->id }}_product_{{ $product->id }}" class="fw-semibold">
                                                            {{ $product->name }}
                                                        </label>
                                                        <div class="text-muted small">{{ $product->category_name }}</div>
                                                    </td>
                                                    <td>
                                                        <input type="number"
                                                               min="0"
                                                               name="product_orders[{{ $section->id }}][{{ $product->id }}]"
                                                               value="{{ old("product_orders.{$section->id}.{$product->id}", $selectedProduct?->pivot->sort_order ?? $product->sort_order) }}"
                                                               class="form-control">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex gap-3">
                <button type="submit" class="btn btn-dark px-4">
                    Save Sections
                </button>

                <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</section>
@endsection
