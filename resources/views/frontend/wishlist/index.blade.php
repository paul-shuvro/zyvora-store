@extends('layouts.customer')

@section('customer_content')
<div class="zyvora-customer-overview-head zyvora-wishlist-heading">
    <div>
        <span class="zyvora-customer-kicker">Saved Collection</span>
        <h1>My Wishlist</h1>
        <p>Keep your favourite Zyvora products together and move them to cart whenever you are ready.</p>
    </div>
    <a href="{{ route('products.index') }}" class="zyvora-wishlist-browse-btn"><i class="bi bi-shop"></i> Browse Products</a>
</div>

@if ($products->isEmpty())
    <section class="zyvora-customer-panel zyvora-wishlist-empty">
        <div class="zyvora-wishlist-empty-icon"><i class="bi bi-heart"></i></div>
        <h2>Your wishlist is waiting</h2>
        <p>Save products you love and they will appear here for your next shopping moment.</p>
        <a href="{{ route('products.index') }}" class="zyvora-view-all-btn">Explore Products</a>
    </section>
@else
    <div class="zyvora-wishlist-grid">
        @foreach ($products as $product)
            <article class="zyvora-wishlist-card">
                <a href="{{ route('products.show', $product) }}" class="zyvora-wishlist-image">
                    @if ($product->imageUrl())
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
                    @else
                        <span>{{ $product->name }}</span>
                    @endif
                    <small>{{ $product->category_name }}</small>
                </a>

                <div class="zyvora-wishlist-info">
                    <div class="zyvora-wishlist-status-row">
                        <span class="{{ $product->status && $product->stock_quantity > 0 ? 'is-available' : 'is-unavailable' }}">
                            {{ $product->status && $product->stock_quantity > 0 ? 'In Stock' : 'Unavailable' }}
                        </span>
                        <span class="zyvora-wishlist-rating"><i class="bi bi-star-fill"></i> {{ number_format((float) $product->rating, 1) }}</span>
                    </div>

                    <h2><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h2>
                    <p>{{ $product->short_description ?: 'A premium selection saved for your next Zyvora order.' }}</p>

                    <div class="zyvora-wishlist-price">
                        <strong>${{ number_format((float) $product->price, 2) }}</strong>
                        @if ($product->old_price)
                            <span>${{ number_format((float) $product->old_price, 2) }}</span>
                        @endif
                    </div>

                    <div class="zyvora-wishlist-actions">
                        <form action="{{ route('wishlist.move-to-cart', $product) }}" method="POST">
                            @csrf
                            <button type="submit" class="zyvora-wishlist-cart-btn" @disabled(! $product->status || $product->stock_quantity <= 0)>
                                <i class="bi bi-cart-plus-fill"></i> Move to Cart
                            </button>
                        </form>

                        <form action="{{ route('wishlist.destroy', $product) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="zyvora-wishlist-remove-btn" title="Remove from wishlist">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
@endif
@endsection

@push('styles')
<style>
    .zyvora-wishlist-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 20px;
    }

    .zyvora-wishlist-browse-btn {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        border-radius: 7px;
        background: #111315;
        color: #fff;
        font-size: 12px;
        font-weight: 900;
        white-space: nowrap;
    }

    .zyvora-wishlist-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .zyvora-wishlist-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid #e5e1d5;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 8px 28px rgba(32,28,18,.05);
    }

    .zyvora-wishlist-image {
        position: relative;
        aspect-ratio: 4 / 3;
        display: block;
        overflow: hidden;
        background: #f1f1f1;
        color: #17191c;
    }

    .zyvora-wishlist-image img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        transition: transform .35s ease;
    }

    .zyvora-wishlist-card:hover .zyvora-wishlist-image img {
        transform: scale(1.04);
    }

    .zyvora-wishlist-image > span {
        height: 100%;
        display: grid;
        place-items: center;
        padding: 20px;
        text-align: center;
    }

    .zyvora-wishlist-image small {
        position: absolute;
        left: 12px;
        bottom: 12px;
        padding: 5px 8px;
        border-radius: 999px;
        background: #ff6600;
        color: #fff;
        font-size: 9px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .zyvora-wishlist-info {
        padding: 18px;
    }

    .zyvora-wishlist-status-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .zyvora-wishlist-status-row .is-available {
        color: #16784c;
    }

    .zyvora-wishlist-status-row .is-unavailable {
        color: #b42318;
    }

    .zyvora-wishlist-rating {
        color: #7b8188;
    }

    .zyvora-wishlist-rating i {
        color: #ffb000;
    }

    .zyvora-wishlist-info h2 {
        min-height: 48px;
        margin: 0 0 7px;
        font-size: 18px;
        font-weight: 900;
    }

    .zyvora-wishlist-info h2 a {
        color: #17191c;
    }

    .zyvora-wishlist-info p {
        min-height: 44px;
        margin: 0 0 14px;
        color: #7d858d;
        font-size: 11px;
        line-height: 1.6;
    }

    .zyvora-wishlist-price {
        display: flex;
        align-items: baseline;
        gap: 8px;
        margin-bottom: 16px;
    }

    .zyvora-wishlist-price strong {
        font-size: 20px;
    }

    .zyvora-wishlist-price span {
        color: #9a9fa4;
        font-size: 12px;
        text-decoration: line-through;
    }

    .zyvora-wishlist-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 42px;
        gap: 8px;
    }

    .zyvora-wishlist-cart-btn,
    .zyvora-wishlist-remove-btn {
        width: 100%;
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 0;
        border-radius: 6px;
        font-weight: 900;
    }

    .zyvora-wishlist-cart-btn {
        background: #111315;
        color: #fff;
        font-size: 11px;
    }

    .zyvora-wishlist-cart-btn:disabled {
        background: #c8c8c8;
        cursor: not-allowed;
    }

    .zyvora-wishlist-remove-btn {
        background: #fff0e6;
        color: #d65300;
    }

    .zyvora-wishlist-empty {
        padding: 70px 25px;
        text-align: center;
    }

    .zyvora-wishlist-empty-icon {
        width: 72px;
        height: 72px;
        display: grid;
        place-items: center;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #fff0e6;
        color: #ff6600;
        font-size: 30px;
    }

    .zyvora-wishlist-empty h2 {
        margin: 0 0 8px;
        font-size: 26px;
        font-weight: 900;
    }

    .zyvora-wishlist-empty p {
        margin: 0 0 24px;
        color: #7d858d;
    }

    @media (max-width: 1100px) {
        .zyvora-wishlist-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .zyvora-wishlist-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .zyvora-wishlist-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
