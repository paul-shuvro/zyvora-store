@php
    $cartCount = collect(session('cart', []))->sum();
    $navItems = [
        ['label' => 'New', 'url' => route('products.index')],
        ['label' => 'Fashion', 'url' => route('categories.show', 'fashion')],
        ['label' => 'Beauty', 'url' => route('categories.show', 'beauty')],
        ['label' => 'Electronic', 'url' => route('categories.show', 'electronic')],
        ['label' => 'Kit', 'url' => route('categories.show', 'kit')],
        ['label' => 'Sport', 'url' => route('categories.show', 'sport')],
        ['label' => 'Lifestyle', 'url' => route('categories.show', 'lifestyle')],
    ];
@endphp

<header class="zyvora-premium-header {{ request()->routeIs('home') ? 'is-home' : 'is-static-light' }}" data-premium-header>
    <nav class="zyvora-premium-nav" aria-label="Primary navigation">
        <div class="zyvora-premium-left">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
            @endforeach
        </div>

        <a href="{{ route('home') }}" class="zyvora-premium-brand" aria-label="Zyvora home">
            ZYVORA
        </a>

        <div class="zyvora-premium-actions">
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="zyvora-premium-icon" aria-label="Avatar">
                <i class="bi bi-person"></i>
                <span class="zyvora-premium-tooltip">Avatar</span>
            </a>

            <button type="button" class="zyvora-premium-icon" data-search-toggle aria-label="Magnifying class">
                <i class="bi bi-search"></i>
                <span class="zyvora-premium-tooltip">Magnifying class</span>
            </button>

            <a href="{{ auth()->check() && ! auth()->user()->is_admin ? route('wishlist.index') : route('login') }}" class="zyvora-premium-icon zyvora-premium-count" aria-label="Wishlist">
                <i class="bi bi-heart"></i>
                <span class="zyvora-premium-tooltip">Wishlist</span>
                @if (($wishlistCount ?? 0) > 0)
                    <span>{{ $wishlistCount }}</span>
                @endif
            </a>

            <a href="{{ route('cart.index') }}" class="zyvora-premium-icon zyvora-premium-count" aria-label="Cart">
                <i class="bi bi-bag"></i>
                <span class="zyvora-premium-tooltip">Bag</span>
                @if ($cartCount > 0)
                    <span>{{ $cartCount }}</span>
                @endif
            </a>
        </div>
    </nav>

    <form action="{{ route('products.search') }}" method="GET" class="zyvora-premium-search" data-premium-search>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search Zyvora" aria-label="Search products">
        <button type="submit" aria-label="Submit search"><i class="bi bi-arrow-right"></i></button>
    </form>
</header>
