@extends('layouts.admin')

@push('styles')
<style>
    .zyvora-admin-gallery-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px}
    .zyvora-admin-gallery-slot{overflow:hidden;border:1px solid #ded9ca;border-radius:8px;background:#fff}
    .zyvora-admin-gallery-preview{height:150px;display:grid;place-items:center;overflow:hidden;background:#f5f4ef;color:#999;font-size:12px;text-align:center}
    .zyvora-admin-gallery-preview img{width:100%;height:100%;display:block;object-fit:cover}
    .zyvora-admin-gallery-controls{padding:12px}.zyvora-admin-gallery-controls strong{display:block;margin-bottom:8px;font-size:13px}
    .zyvora-admin-gallery-remove{display:flex;align-items:center;gap:7px;margin-top:9px;color:#a12620;font-size:12px;font-weight:700}
    @media(max-width:1200px){.zyvora-admin-gallery-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:700px){.zyvora-admin-gallery-grid{grid-template-columns:1fr 1fr}}
</style>
@endpush

@section('admin_content')
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">{{ $formTitle }}</h1>
                <p class="text-muted mb-0">Add or update product details, primary image, and five optional gallery images.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.products.edit') }}" class="btn btn-outline-secondary">
                    Products
                </a>

                @if ($product->exists)
                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-dark">
                        View Product
                    </a>
                @endif
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                Please check the product details and upload a valid image file up to 4MB.
            </div>
        @endif

        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if ($formMethod !== 'POST')
                @method($formMethod)
            @endif

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card">
                        @if ($product->imageUrl())
                            <img src="{{ $product->imageUrl() }}"
                                 class="card-img-top object-fit-cover"
                                 style="height: 260px;"
                                 loading="lazy"
                                 decoding="async"
                                 alt="{{ $product->name }} preview">
                        @else
                            <div class="card-img-top d-flex align-items-center justify-content-center text-center text-muted bg-light px-3"
                                 style="height: 260px;">
                                No product image uploaded
                            </div>
                        @endif

                        <div class="card-body">
                            <label for="image" class="form-label fw-bold">Product Image</label>
                            <input type="file"
                                   name="image"
                                   id="image"
                                   class="form-control @error('image') is-invalid @enderror"
                                   accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">Primary image used on product cards and as the first gallery image.</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-bold">Product Title</label>
                                    <input type="text"
                                           name="name"
                                           id="name"
                                           value="{{ old('name', $product->name) }}"
                                           class="form-control @error('name') is-invalid @enderror">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="category_name" class="form-label fw-bold">Category Label</label>
                                    <input type="text"
                                           name="category_name"
                                           id="category_name"
                                           value="{{ old('category_name', $product->category_name) }}"
                                           class="form-control @error('category_name') is-invalid @enderror">
                                    @error('category_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="sku" class="form-label fw-bold">SKU</label>
                                    <input type="text"
                                           name="sku"
                                           id="sku"
                                           value="{{ old('sku', $product->sku) }}"
                                           class="form-control @error('sku') is-invalid @enderror">
                                    @error('sku')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="brand" class="form-label fw-bold">Brand</label>
                                    <input type="text"
                                           name="brand"
                                           id="brand"
                                           value="{{ old('brand', $product->brand) }}"
                                           class="form-control @error('brand') is-invalid @enderror">
                                    @error('brand')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="short_description" class="form-label fw-bold">Short Description</label>
                                    <input type="text"
                                           name="short_description"
                                           id="short_description"
                                           value="{{ old('short_description', $product->short_description) }}"
                                           class="form-control @error('short_description') is-invalid @enderror">
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label fw-bold">Description</label>
                                    <textarea name="description"
                                              id="description"
                                              rows="5"
                                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                                </div>

                                <div class="col-md-4">
                                    <label for="price" class="form-label fw-bold">Price</label>
                                    <input type="number"
                                           min="0"
                                           step="0.01"
                                           name="price"
                                           id="price"
                                           value="{{ old('price', $product->price) }}"
                                           class="form-control @error('price') is-invalid @enderror">
                                </div>

                                <div class="col-md-4">
                                    <label for="old_price" class="form-label fw-bold">Old Price</label>
                                    <input type="number"
                                           min="0"
                                           step="0.01"
                                           name="old_price"
                                           id="old_price"
                                           value="{{ old('old_price', $product->old_price) }}"
                                           class="form-control @error('old_price') is-invalid @enderror">
                                </div>

                                <div class="col-md-4">
                                    <label for="stock_quantity" class="form-label fw-bold">Stock</label>
                                    <input type="number"
                                           min="0"
                                           name="stock_quantity"
                                           id="stock_quantity"
                                           value="{{ old('stock_quantity', $product->stock_quantity) }}"
                                           class="form-control @error('stock_quantity') is-invalid @enderror">
                                </div>

                                <div class="col-md-6">
                                    <label for="rating" class="form-label fw-bold">Rating</label>
                                    <input type="number"
                                           min="0"
                                           max="5"
                                           step="0.1"
                                           name="rating"
                                           id="rating"
                                           value="{{ old('rating', $product->rating) }}"
                                           class="form-control @error('rating') is-invalid @enderror">
                                </div>

                                <div class="col-md-6">
                                    <label for="sort_order" class="form-label fw-bold">Order</label>
                                    <input type="number"
                                           min="0"
                                           name="sort_order"
                                           id="sort_order"
                                           value="{{ old('sort_order', $product->sort_order) }}"
                                           class="form-control @error('sort_order') is-invalid @enderror">
                                </div>

                                <div class="col-12 d-flex flex-wrap gap-4">
                                    <div class="form-check form-switch">
                                        <input type="checkbox"
                                               name="status"
                                               value="1"
                                               id="status"
                                               class="form-check-input"
                                               @checked(old('status', $product->status))>
                                        <label for="status" class="form-check-label">
                                            Active product
                                        </label>
                                    </div>

                                    <div class="form-check form-switch">
                                        <input type="checkbox"
                                               name="featured"
                                               value="1"
                                               id="featured"
                                               class="form-check-input"
                                               @checked(old('featured', $product->featured))>
                                        <label for="featured" class="form-check-label">
                                            Mark as Featured
                                        </label>
                                    </div>

                                    <div class="form-check form-switch">
                                        <input type="checkbox"
                                               name="is_trending"
                                               value="1"
                                               id="is_trending"
                                               class="form-check-input"
                                               @checked(old('is_trending', $product->is_trending))>
                                        <label for="is_trending" class="form-check-label">
                                            Show in Trending Products
                                        </label>
                                    </div>
                                </div>
                            </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <h2 class="h5 fw-bold mb-1">Product Gallery</h2>
                            <p class="text-muted mb-0">Upload up to five additional views. Empty slots will stay hidden from customers.</p>
                        </div>
                        <span class="badge text-bg-dark">5 Optional Slots</span>
                    </div>

                    <div class="zyvora-admin-gallery-grid">
                        @foreach (range(1, 5) as $slot)
                            @php($galleryImage = $gallerySlots->get($slot))
                            <div class="zyvora-admin-gallery-slot">
                                <div class="zyvora-admin-gallery-preview">
                                    @if ($galleryImage?->imageUrl())
                                        <img src="{{ $galleryImage->imageUrl() }}" alt="Gallery image {{ $slot }}" loading="lazy" decoding="async">
                                    @else
                                        <span>Gallery slot {{ $slot }}<br>Currently empty</span>
                                    @endif
                                </div>
                                <div class="zyvora-admin-gallery-controls">
                                    <strong>Gallery Image {{ $slot }}</strong>
                                    <input type="file"
                                           name="gallery_images[{{ $slot }}]"
                                           class="form-control form-control-sm @error('gallery_images.'.$slot) is-invalid @enderror"
                                           accept="image/*">
                                    @error('gallery_images.'.$slot)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if ($galleryImage)
                                        <label class="zyvora-admin-gallery-remove">
                                            <input type="checkbox" name="remove_gallery[]" value="{{ $slot }}">
                                            Remove this image
                                        </label>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-3">
                        <button type="submit" class="btn btn-dark px-4">
                            Save Product
                        </button>

                        <a href="{{ route('admin.products.edit') }}" class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
