@extends('layouts.app')

@push('styles')
<style>
    .zyvora-review-wrap{margin-top:64px;padding-top:42px;border-top:1px solid #ddd8c9}.zyvora-review-grid{display:grid;grid-template-columns:300px minmax(0,1fr);gap:24px}
    .zyvora-review-summary,.zyvora-review-card,.zyvora-review-form{padding:22px;border:1px solid #e5e1d5;border-radius:8px;background:#fff}
    .zyvora-review-score{font-size:48px;font-weight:900;line-height:1}.zyvora-review-list{display:grid;gap:12px}.zyvora-review-card header{display:flex;justify-content:space-between;gap:12px}.zyvora-review-card p{margin:12px 0 0;color:#606871;line-height:1.7}
    .zyvora-review-stars{color:#ff8a00}.zyvora-review-form{margin-top:16px}.zyvora-review-form-grid{display:grid;grid-template-columns:140px minmax(0,1fr);gap:12px}.zyvora-review-form textarea{min-height:110px}
    @media(max-width:800px){.zyvora-review-grid,.zyvora-review-form-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')

<section class="zyvora-products-section">
    <div class="container">

        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <div class="zyvora-product-card">
                    <div class="zyvora-product-image" style="height: 520px;">
                        @if ($product->imageUrl())
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                        @else
                            <div class="zyvora-product-image-placeholder">
                                {{ $product->name }}
                            </div>
                        @endif

                        @if ($product->discountPercentage())
                            <span class="zyvora-discount-badge">
                                -{{ $product->discountPercentage() }}%
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="zyvora-section-subtitle mb-0">
                        {{ $product->category_name }}
                    </span>

                    @if ($product->featured)
                        <span class="zyvora-section-subtitle mb-0">
                            Featured
                        </span>
                    @endif

                    @if ($product->stock_quantity > 0)
                        <span class="zyvora-section-subtitle mb-0 bg-success">
                            In Stock
                        </span>
                    @else
                        <span class="zyvora-section-subtitle mb-0 bg-danger">
                            Out of Stock
                        </span>
                    @endif
                </div>

                <h1 class="zyvora-section-title text-start mb-3">
                    {{ $product->name }}
                </h1>

                @php($displayRating = $product->approvedReviews->isNotEmpty() ? $product->approvedReviews->avg('rating') : $product->rating)
                <div class="zyvora-product-rating mb-3">
                    @for ($star = 1; $star <= 5; $star++)
                        @if ($displayRating >= $star)
                            <i class="bi bi-star-fill"></i>
                        @elseif ($displayRating >= $star - 0.5)
                            <i class="bi bi-star-half"></i>
                        @else
                            <i class="bi bi-star"></i>
                        @endif
                    @endfor
                    <span>({{ number_format((float) $displayRating, 1) }}){{ $product->approvedReviews->isNotEmpty() ? ' / '.$product->approvedReviews->count().' verified review(s)' : '' }}</span>
                </div>

                <div class="zyvora-product-price mb-4">
                    <span class="new-price">
                        ${{ number_format((float) $product->price, 2) }}
                    </span>

                    @if ($product->old_price)
                        <span class="old-price">
                            ${{ number_format((float) $product->old_price, 2) }}
                        </span>
                    @endif
                </div>

                @if ($product->short_description)
                    <p class="zyvora-section-text text-start mx-0 mb-4">
                        {{ $product->short_description }}
                    </p>
                @else
                    <p class="zyvora-section-text text-start mx-0 mb-4">
                        Discover {{ $product->name }} from Zyvora's premium {{ $product->category_name }} collection.
                    </p>
                @endif

                <div class="row g-3 mb-4">
                    @if ($product->brand)
                        <div class="col-sm-6">
                            <div class="p-3 bg-white border rounded">
                                <div class="text-muted small">Brand</div>
                                <div class="fw-bold">{{ $product->brand }}</div>
                            </div>
                        </div>
                    @endif

                    @if ($product->sku)
                        <div class="col-sm-6">
                            <div class="p-3 bg-white border rounded">
                                <div class="text-muted small">SKU</div>
                                <div class="fw-bold">{{ $product->sku }}</div>
                            </div>
                        </div>
                    @endif

                    <div class="col-sm-6">
                        <div class="p-3 bg-white border rounded">
                            <div class="text-muted small">Availability</div>

                            @if ($product->stock_quantity > 0)
                                <div class="fw-bold text-success">
                                    In Stock ({{ $product->stock_quantity }})
                                </div>
                            @else
                                <div class="fw-bold text-danger">
                                    Out of Stock
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    @if ($product->stock_quantity > 0)
                        <form action="{{ route('cart.store', $product) }}" method="POST">
                            @csrf

                            <button type="submit" class="zyvora-cart-btn px-4">
                                <i class="bi bi-cart3"></i>
                                Add to Cart
                            </button>
                        </form>
                    @else
                        <span class="zyvora-cart-btn px-4 bg-secondary">
                            <i class="bi bi-cart3"></i>
                            Out of Stock
                        </span>
                    @endif

                    @php
                        $isWishlisted = auth()->check() && ! auth()->user()->is_admin
                            ? auth()->user()->wishlistProducts()->whereKey($product->id)->exists()
                            : false;
                    @endphp
                    <form action="{{ $isWishlisted ? route('wishlist.destroy', $product) : route('wishlist.store', $product) }}" method="POST">
                        @csrf
                        @if ($isWishlisted)
                            @method('DELETE')
                        @endif
                        <button type="submit" class="zyvora-btn-light px-4 border-0">
                            <i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                            {{ $isWishlisted ? 'Saved to Wishlist' : 'Add to Wishlist' }}
                        </button>
                    </form>
                </div>

                @php
                    $detailItems = $product->detailItems();
                    $descriptionIntro = $product->descriptionIntro();
                @endphp

                @if ($product->description)
                    <div class="mb-4">
                        @if ($descriptionIntro)
                            <div class="mb-4">
                                <h2 class="h5 fw-bold mb-2">Description:</h2>
                                <p class="text-muted lh-lg mb-0">
                                    {{ $descriptionIntro }}
                                </p>
                            </div>
                        @endif

                        @if (count($detailItems))
                            <h2 class="h5 fw-bold mb-3">Product Details:</h2>
                            <ul class="zyvora-product-detail-list text-muted lh-lg mb-0">
                                @foreach ($detailItems as $item)
                                    <li>
                                        <span>{{ $item['label'] }}:</span>
                                        {{ $item['value'] }}
                                    </li>
                                @endforeach
                            </ul>
                        @elseif (! $descriptionIntro)
                            <p class="text-muted lh-lg mb-0">
                                {{ $product->description }}
                            </p>
                        @endif
                    </div>
                @endif

                <a href="{{ route('products.index') }}" class="zyvora-view-all-btn">
                    Back to Products
                </a>
            </div>
        </div>

        <div class="zyvora-review-wrap">
            <div class="zyvora-section-header text-start">
                <span class="zyvora-section-subtitle">Verified Buyers</span>
                <h2 class="zyvora-section-title text-start">Customer Reviews</h2>
            </div>
            <div class="zyvora-review-grid">
                <aside class="zyvora-review-summary">
                    <div class="zyvora-review-score">{{ number_format((float) $displayRating, 1) }}</div>
                    <div class="zyvora-review-stars">
                        @for($star=1;$star<=5;$star++)<i class="bi {{ $displayRating >= $star ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
                    </div>
                    <p class="text-muted mt-2 mb-0">{{ $product->approvedReviews->count() }} verified customer review(s).</p>
                </aside>
                <div>
                    <div class="zyvora-review-list">
                        @forelse($product->approvedReviews->sortByDesc('created_at') as $review)
                            <article class="zyvora-review-card">
                                <header><div><strong>{{ $review->title ?: 'Verified purchase review' }}</strong><small class="d-block text-muted">{{ $review->user->name }} / Verified Buyer</small></div><span class="zyvora-review-stars">{{ str_repeat('★', $review->rating) }}</span></header>
                                <p>{{ $review->comment }}</p>
                            </article>
                        @empty
                            <div class="zyvora-review-card text-muted">No verified reviews yet.</div>
                        @endforelse
                    </div>
                    @if($canReview)
                        <form action="{{ route('products.reviews.store', $product) }}" method="POST" class="zyvora-review-form">
                            @csrf
                            <h3 class="h5 fw-bold">Share your verified purchase experience</h3>
                            <div class="zyvora-review-form-grid">
                                <div class="zyvora-field"><label>Rating</label><select name="rating" required>@foreach(range(5,1) as $rating)<option value="{{ $rating }}" @selected(old('rating', $customerReview?->rating) == $rating)>{{ $rating }} stars</option>@endforeach</select></div>
                                <div class="zyvora-field"><label>Review Title</label><input name="title" value="{{ old('title', $customerReview?->title) }}"></div>
                            </div>
                            <div class="zyvora-field mt-3"><label>Review</label><textarea name="comment" required>{{ old('comment', $customerReview?->comment) }}</textarea></div>
                            @if($errors->any())<small class="text-danger d-block my-2">{{ $errors->first() }}</small>@endif
                            <button class="zyvora-cart-btn border-0 mt-3" type="submit">Save Review</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        @if ($relatedProducts->count())
            <div class="zyvora-section-header mt-5 pt-5">
                <span class="zyvora-section-subtitle">
                    Related Items
                </span>

                <h2 class="zyvora-section-title">
                    You May Also Like
                </h2>

                <p class="zyvora-section-text">
                    More products from the same collection.
                </p>
            </div>

            <div class="row g-4">
                @foreach ($relatedProducts as $relatedProduct)
                    <div class="col-lg-3 col-md-6">
                        <x-product-card :product="$relatedProduct" />
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>

@endsection
