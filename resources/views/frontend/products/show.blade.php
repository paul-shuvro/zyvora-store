@extends('layouts.app')

@push('styles')
<style>
    .zyvora-review-wrap{margin-top:64px;padding-top:42px;border-top:1px solid #ddd8c9}.zyvora-review-grid{display:grid;grid-template-columns:300px minmax(0,1fr);gap:24px}
    .zyvora-review-summary,.zyvora-review-card,.zyvora-review-form{padding:22px;border:1px solid #e5e1d5;border-radius:8px;background:#fff}
    .zyvora-review-score{font-size:48px;font-weight:900;line-height:1}.zyvora-review-list{display:grid;gap:12px}.zyvora-review-card header{display:flex;justify-content:space-between;gap:12px}.zyvora-review-card p{margin:12px 0 0;color:#606871;line-height:1.7}
    .zyvora-review-stars{color:#ff8a00}.zyvora-review-form{margin-top:16px}.zyvora-review-form-grid{display:grid;grid-template-columns:140px minmax(0,1fr);gap:12px}.zyvora-review-form textarea{min-height:110px}
    .zyvora-product-gallery{display:grid;grid-template-columns:76px minmax(0,560px);justify-content:center;align-items:start;gap:16px;min-width:0}
    .zyvora-gallery-thumbs{display:grid;align-content:start;gap:10px}.zyvora-gallery-thumb{width:76px;aspect-ratio:1;padding:0;overflow:hidden;border:2px solid transparent;border-radius:7px;background:#fff;cursor:pointer;transition:border-color .2s ease,box-shadow .2s ease}
    .zyvora-gallery-thumb:hover,.zyvora-gallery-thumb.is-active{border-color:#ff6600;box-shadow:0 5px 18px rgba(255,102,0,.15)}.zyvora-gallery-thumb img{width:100%;height:100%;display:block;object-fit:cover}
    .zyvora-gallery-stage{position:relative;width:min(100%,560px);aspect-ratio:1/1;justify-self:center;overflow:hidden;border:1px solid #ded9ca;border-radius:8px;background:#f2f1ec;box-shadow:0 12px 35px rgba(32,28,18,.08);touch-action:pan-y}.zyvora-gallery-stage>img{width:100%;height:100%;display:block;object-fit:cover;object-position:center;transition:opacity .18s ease,transform .3s ease}
    .zyvora-gallery-stage.is-changing>img{opacity:.35;transform:scale(.985)}.zyvora-gallery-count{position:absolute;top:15px;left:15px;padding:6px 10px;border-radius:20px;background:rgba(255,255,255,.92);font-size:11px;font-weight:800}
    .zyvora-gallery-arrows{position:absolute;right:15px;bottom:15px;display:flex;gap:8px}.zyvora-gallery-arrow{width:46px;height:46px;display:grid;place-items:center;border:1px solid #ddd8c9;border-radius:50%;background:#fff;color:#171717;font-size:20px;cursor:pointer;transition:.2s}.zyvora-gallery-arrow:hover{background:#171717;color:#fff}
    @media(max-width:800px){.zyvora-review-grid,.zyvora-review-form-grid{grid-template-columns:1fr}.zyvora-product-gallery{grid-template-columns:minmax(0,560px);justify-content:center}.zyvora-gallery-thumbs{grid-template-columns:repeat(6,minmax(0,1fr));order:2}.zyvora-gallery-thumb{width:100%}}
    @media(max-width:520px){.zyvora-gallery-arrow{width:42px;height:42px}}
</style>
@endpush

@section('content')

<section class="zyvora-products-section">
    <div class="container">

        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                @if ($galleryImages->isNotEmpty())
                    <div class="zyvora-product-gallery" data-product-gallery>
                        <div class="zyvora-gallery-thumbs">
                            @foreach ($galleryImages as $galleryIndex => $galleryImage)
                                <button type="button" class="zyvora-gallery-thumb {{ $galleryIndex === 0 ? 'is-active' : '' }}" data-gallery-index="{{ $galleryIndex }}" aria-label="View image {{ $galleryIndex + 1 }}">
                                    <img src="{{ $galleryImage }}" alt="">
                                </button>
                            @endforeach
                        </div>
                        <div class="zyvora-gallery-stage" data-gallery-stage>
                            <img src="{{ $galleryImages->first() }}" alt="{{ $product->name }}" data-gallery-main>
                            <span class="zyvora-gallery-count" data-gallery-count>1 / {{ $galleryImages->count() }}</span>
                            @if ($galleryImages->count() > 1)
                                <div class="zyvora-gallery-arrows">
                                    <button type="button" class="zyvora-gallery-arrow" data-gallery-previous aria-label="Previous image"><i class="bi bi-chevron-left"></i></button>
                                    <button type="button" class="zyvora-gallery-arrow" data-gallery-next aria-label="Next image"><i class="bi bi-chevron-right"></i></button>
                                </div>
                            @endif
                            @if ($product->discountPercentage())
                                <span class="zyvora-discount-badge">-{{ $product->discountPercentage() }}%</span>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="zyvora-product-card"><div class="zyvora-product-image" style="height:520px"><div class="zyvora-product-image-placeholder">{{ $product->name }}</div></div></div>
                @endif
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

@push('scripts')
<script>
    document.querySelectorAll('[data-product-gallery]').forEach((gallery) => {
        const images = @json($galleryImages);
        const main = gallery.querySelector('[data-gallery-main]');
        const stage = gallery.querySelector('[data-gallery-stage]');
        const count = gallery.querySelector('[data-gallery-count]');
        const thumbs = [...gallery.querySelectorAll('[data-gallery-index]')];
        let active = 0;
        let startX = 0;

        const show = (index) => {
            active = (index + images.length) % images.length;
            stage.classList.add('is-changing');
            window.setTimeout(() => {
                main.src = images[active];
                count.textContent = `${active + 1} / ${images.length}`;
                thumbs.forEach((thumb, thumbIndex) => thumb.classList.toggle('is-active', thumbIndex === active));
                stage.classList.remove('is-changing');
            }, 110);
        };

        thumbs.forEach((thumb) => thumb.addEventListener('click', () => show(Number(thumb.dataset.galleryIndex))));
        gallery.querySelector('[data-gallery-previous]')?.addEventListener('click', () => show(active - 1));
        gallery.querySelector('[data-gallery-next]')?.addEventListener('click', () => show(active + 1));
        stage.addEventListener('pointerdown', (event) => {
            startX = event.clientX;
            stage.setPointerCapture(event.pointerId);
        });
        stage.addEventListener('pointerup', (event) => {
            const distance = event.clientX - startX;
            if (images.length > 1 && Math.abs(distance) > 45) show(active + (distance < 0 ? 1 : -1));
        });
        gallery.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') show(active - 1);
            if (event.key === 'ArrowRight') show(active + 1);
        });
    });
</script>
@endpush
