<!-- Announcement Bar -->
<div class="zyvora-announcement-bar" data-announcement-bar>
    <button type="button" class="zyvora-announcement-control" data-announcement-toggle aria-label="Pause announcement rotation" aria-pressed="false">
        <i class="bi bi-pause-fill" aria-hidden="true"></i>
    </button>

    <div class="zyvora-announcement-track" aria-live="polite">
        @foreach ([
            'Free standard shipping on orders over $100',
            'Get $10 off when you refer a friend',
            'New arrivals are live',
            'Premium picks updated weekly',
            'Secure checkout with Zyvora',
            'Zyvora wishes you a joyful shopping journey filled with premium picks and happy moments',
        ] as $index => $message)
            <p class="zyvora-announcement-message {{ $index === 0 ? 'is-active' : '' }}" data-announcement-message>
                {{ $message }}
            </p>
        @endforeach
    </div>
</div>

<!-- Main Header -->
<div class="main-header">
    <div class="container">
        <div class="row align-items-center">

            <!-- Logo -->
            <div class="col-lg-2">
                <a href="{{ route('home') }}" class="logo">
                    <img src="{{ asset('assets/images/zyvora-logo.png') }}" 
                       alt="Zyvora" 
                       class="logo-img">
                </a>
            </div>

            <!-- Search -->
            <div class="col-lg-6">
                <form action="{{ route('products.search') }}" method="GET" class="search-box">
                          <input type="text"
                                 name="q"
                                 value="{{ request('q') }}"
                                 class="form-control"
                                 placeholder="Search products...">

                          <button class="search-btn" type="submit" aria-label="Search products">
                                 <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>

            <!-- Icons -->
            <div class="col-lg-4 text-end">
                <div class="header-icons">

                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}">
                        <img src="{{ asset('assets/images/account-icon.svg') }}"
                             alt="Account"
                             class="header-account-icon">
                    </a>

                    <a href="{{ auth()->check() && ! auth()->user()->is_admin ? route('wishlist.index') : route('login') }}" class="header-wishlist-link">
                        <img src="{{ asset('assets/images/wishlist-icon.svg') }}"
                             alt="Wishlist"
                             class="header-wishlist-icon">

                        @if (($wishlistCount ?? 0) > 0)
                            <span class="header-wishlist-count">{{ $wishlistCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('cart.index') }}" class="header-cart-link">
                        <img src="{{ asset('assets/images/cart-icon.svg') }}"
                             alt="Cart"
                             class="header-cart-icon">

                        @php
                            $cartCount = collect(session('cart', []))->sum();
                        @endphp

                        @if ($cartCount > 0)
                            <span class="header-cart-count">{{ $cartCount }}</span>
                        @endif
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Navbar -->
<div class="navbar-area">
    <div class="container">

        <nav class="navbar navbar-expand-lg">

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#zyvoraMenu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                 id="zyvoraMenu">

                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.show', 'fashion') }}">Fashion</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.show', 'electronic') }}">Electronic</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.show', 'beauty') }}">Beauty</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.show', 'sport') }}">Sport</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.show', 'kit') }}">Kit</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.show', 'lifestyle') }}">Lifestyle</a>
                    </li>

                </ul>

            </div>

        </nav>

    </div>
</div>
