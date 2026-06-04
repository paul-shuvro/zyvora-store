@extends('layouts.app')

@section('body_class', 'zyvora-customer-body')

@push('styles')
<style>
    .zyvora-customer-body {
        background: #f5f2e6;
        color: #17191c;
    }

    .zyvora-customer-body .zyvora-page-loader {
        display: none;
    }

    .zyvora-customer-shell {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 248px minmax(0, 1fr);
    }

    .zyvora-customer-menu-toggle {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .zyvora-customer-sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        display: flex;
        flex-direction: column;
        padding: 24px 18px;
        overflow-y: auto;
        background: #111315;
        color: #fff;
        z-index: 1050;
    }

    .zyvora-customer-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0 10px 22px;
        border-bottom: 1px solid rgba(255,255,255,.1);
        color: #fff;
    }

    .zyvora-customer-brand img {
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        object-fit: contain;
        padding: 2px;
        border-radius: 7px;
        background: #f3efd9;
    }

    .zyvora-customer-brand strong,
    .zyvora-customer-brand small {
        display: block;
    }

    .zyvora-customer-brand strong {
        font-size: 16px;
    }

    .zyvora-customer-brand small {
        margin-top: 3px;
        color: #aeb4bc;
        font-size: 10px;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .zyvora-customer-nav-label {
        margin: 24px 10px 8px;
        color: #737b85;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .zyvora-customer-nav {
        display: grid;
        gap: 4px;
    }

    .zyvora-customer-nav a,
    .zyvora-customer-nav button {
        width: 100%;
        min-height: 44px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: #c8cdd3;
        font-size: 14px;
        font-weight: 700;
        text-align: left;
        transition: background .2s ease, color .2s ease;
    }

    .zyvora-customer-nav a:hover,
    .zyvora-customer-nav a.active,
    .zyvora-customer-nav button:hover {
        background: rgba(255,102,0,.14);
        color: #fff;
    }

    .zyvora-customer-nav a.active {
        box-shadow: inset 3px 0 #ff6600;
    }

    .zyvora-customer-nav i {
        width: 20px;
        color: #ff8a3d;
        font-size: 17px;
        text-align: center;
    }

    .zyvora-customer-nav-badge {
        min-width: 20px;
        margin-left: auto;
        padding: 2px 6px;
        border-radius: 20px;
        background: #ff6600;
        color: #fff;
        font-size: 10px;
        text-align: center;
    }

    .zyvora-customer-sidebar-footer {
        margin-top: auto;
        padding-top: 22px;
    }

    .zyvora-customer-main {
        min-width: 0;
    }

    .zyvora-customer-topbar {
        min-height: 76px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 14px 30px;
        border-bottom: 1px solid #e4dfcf;
        background: #fff;
    }

    .zyvora-customer-topbar strong,
    .zyvora-customer-topbar span {
        display: block;
    }

    .zyvora-customer-topbar strong {
        font-size: 17px;
    }

    .zyvora-customer-topbar-user {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .zyvora-customer-user-picture {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        flex: 0 0 42px;
        overflow: hidden;
        border-radius: 50%;
        background: #fff0e6;
        color: #ff6600;
        font-size: 16px;
        font-weight: 900;
    }

    .zyvora-customer-user-picture img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
    }

    .zyvora-customer-topbar span {
        margin-top: 2px;
        color: #78818b;
        font-size: 12px;
    }

    .zyvora-customer-topbar-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .zyvora-customer-topbar-actions a {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border: 1px solid #e1ddd0;
        border-radius: 7px;
        background: #fff;
        color: #20262d;
        font-size: 13px;
        font-weight: 800;
    }

    .zyvora-customer-topbar-actions a:first-child {
        border-color: #ff6600;
        background: #ff6600;
        color: #fff;
    }

    .zyvora-customer-mobile-button {
        display: none;
        width: 40px;
        height: 40px;
        place-items: center;
        border: 1px solid #e1ddd0;
        border-radius: 7px;
        background: #fff;
        cursor: pointer;
    }

    .zyvora-customer-content {
        padding: 30px;
    }

    .zyvora-customer-content > section {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    .zyvora-customer-content .container {
        width: 100%;
        max-width: none;
        padding: 0;
    }

    .zyvora-customer-overview-head {
        margin-bottom: 24px;
    }

    .zyvora-customer-overview-head h1 {
        margin: 5px 0 7px;
        font-size: 30px;
        font-weight: 900;
    }

    .zyvora-customer-overview-head p {
        margin: 0;
        color: #68727d;
    }

    .zyvora-customer-kicker {
        color: #ff6600;
        font-size: 11px;
        font-weight: 900;
        letter-spacing: .1em;
        text-transform: uppercase;
    }

    .zyvora-customer-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .zyvora-customer-stat,
    .zyvora-customer-panel {
        border: 1px solid #e5e1d5;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 8px 28px rgba(32, 28, 18, .05);
    }

    .zyvora-customer-stat {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 20px;
        color: #17191c;
    }

    .zyvora-customer-stat span,
    .zyvora-customer-stat small {
        display: block;
    }

    .zyvora-customer-stat span {
        color: #68727d;
        font-size: 11px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .zyvora-customer-stat strong {
        display: block;
        margin: 8px 0 4px;
        font-size: 25px;
        line-height: 1;
    }

    .zyvora-customer-stat small {
        color: #92989e;
        font-size: 11px;
    }

    .zyvora-customer-stat i {
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        border-radius: 7px;
        background: #fff0e6;
        color: #ff6600;
        font-size: 18px;
    }

    .zyvora-customer-dashboard-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(280px, .75fr);
        gap: 20px;
    }

    .zyvora-customer-panel {
        overflow: hidden;
    }

    .zyvora-customer-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 18px 20px;
        border-bottom: 1px solid #efede5;
    }

    .zyvora-customer-panel-head h2 {
        margin: 0;
        font-size: 17px;
        font-weight: 900;
    }

    .zyvora-customer-panel-head a {
        color: #ff6600;
        font-size: 12px;
        font-weight: 900;
    }

    .zyvora-customer-order-row {
        display: grid;
        grid-template-columns: minmax(130px, 1fr) auto auto;
        align-items: center;
        gap: 14px;
        padding: 15px 20px;
        border-bottom: 1px solid #efede5;
        color: #17191c;
    }

    .zyvora-customer-order-row:last-child {
        border-bottom: 0;
    }

    .zyvora-customer-order-row strong,
    .zyvora-customer-order-row small {
        display: block;
    }

    .zyvora-customer-order-row small {
        margin-top: 3px;
        color: #92989e;
        font-size: 11px;
    }

    .zyvora-customer-profile {
        padding: 22px 20px;
    }

    .zyvora-customer-profile-avatar {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        margin-bottom: 16px;
        overflow: hidden;
        border-radius: 50%;
        background: #fff0e6;
        color: #ff6600;
        font-size: 22px;
        font-weight: 900;
    }

    .zyvora-customer-profile-avatar img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
    }

    .zyvora-customer-profile h3 {
        margin: 0 0 5px;
        font-size: 20px;
        font-weight: 900;
    }

    .zyvora-customer-profile p {
        margin: 0;
        color: #68727d;
        overflow-wrap: anywhere;
    }

    .zyvora-customer-empty {
        padding: 34px 20px;
        color: #8a929a;
        text-align: center;
    }

    .zyvora-customer-content .zyvora-order-page,
    .zyvora-customer-content .zyvora-checkout-page {
        padding: 0;
    }

    @media (max-width: 1100px) {
        .zyvora-customer-stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 991px) {
        .zyvora-customer-shell {
            display: block;
        }

        .zyvora-customer-sidebar {
            position: fixed;
            left: 0;
            width: 248px;
            transform: translateX(-100%);
            transition: transform .25s ease;
        }

        .zyvora-customer-menu-toggle:checked ~ .zyvora-customer-sidebar {
            transform: translateX(0);
        }

        .zyvora-customer-mobile-button {
            display: grid;
        }

        .zyvora-customer-topbar {
            padding: 12px 18px;
        }

        .zyvora-customer-content {
            padding: 20px 18px;
        }

        .zyvora-customer-dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .zyvora-customer-topbar span,
        .zyvora-customer-topbar-actions a:last-child span {
            display: none;
        }

        .zyvora-customer-topbar-actions a {
            width: 40px;
            justify-content: center;
            padding: 8px;
        }

        .zyvora-customer-stat-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="zyvora-customer-shell">
    <input type="checkbox" id="zyvora-customer-menu" class="zyvora-customer-menu-toggle">

    <aside class="zyvora-customer-sidebar">
        <a href="{{ route('dashboard') }}" class="zyvora-customer-brand">
            <img src="{{ asset('assets/images/zyvora-logo.png') }}" alt="Zyvora logo">
            <span><strong>My Zyvora</strong><small>Customer Account</small></span>
        </a>

        <span class="zyvora-customer-nav-label">My Account</span>
        <nav class="zyvora-customer-nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> My Profile
            </a>
            <a href="{{ route('addresses.index') }}" class="{{ request()->routeIs('addresses.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt-fill"></i> Addresses
            </a>
            <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*', 'payments.*') ? 'active' : '' }}">
                <i class="bi bi-bag-check-fill"></i> My Orders
            </a>
            <a href="{{ route('wishlist.index') }}" class="{{ request()->routeIs('wishlist.*') ? 'active' : '' }}">
                <i class="bi bi-heart-fill"></i> My Wishlist
            </a>
            <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.index') ? 'active' : '' }}">
                <i class="bi bi-cart3"></i> My Cart
            </a>
            <a href="{{ route('checkout.create') }}" class="{{ request()->routeIs('checkout.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card-fill"></i> Checkout
            </a>
            <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="bi bi-bell-fill"></i> Notifications
                @php($unreadNotificationCount = auth()->user()->customerNotifications()->whereNull('read_at')->count())
                @if ($unreadNotificationCount)
                    <span class="zyvora-customer-nav-badge">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                @endif
            </a>
            <a href="{{ route('account-activity.index') }}" class="{{ request()->routeIs('account-activity.*') ? 'active' : '' }}">
                <i class="bi bi-shield-check"></i> Account Activity
            </a>
        </nav>

        <span class="zyvora-customer-nav-label">Shopping</span>
        <nav class="zyvora-customer-nav">
            <a href="{{ route('products.index') }}"><i class="bi bi-shop"></i> Browse Products</a>
            <a href="{{ route('home') }}"><i class="bi bi-house-door-fill"></i> Store Home</a>
        </nav>

        <div class="zyvora-customer-sidebar-footer">
            <nav class="zyvora-customer-nav">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"><i class="bi bi-box-arrow-left"></i> Sign Out</button>
                </form>
            </nav>
        </div>
    </aside>

    <main class="zyvora-customer-main">
        <header class="zyvora-customer-topbar">
            <div class="d-flex align-items-center gap-3">
                <label for="zyvora-customer-menu" class="zyvora-customer-mobile-button" aria-label="Open account menu">
                    <i class="bi bi-list"></i>
                </label>
                <div class="zyvora-customer-topbar-user">
                    <div class="zyvora-customer-user-picture">
                        @if (auth()->user()->profilePictureUrl())
                            <img src="{{ auth()->user()->profilePictureUrl() }}" alt="{{ auth()->user()->name }}">
                        @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>Customer account workspace</span>
                    </div>
                </div>
            </div>

            <div class="zyvora-customer-topbar-actions">
                <a href="{{ route('products.index') }}"><i class="bi bi-bag-plus"></i><span>Shop Now</span></a>
                <a href="{{ route('cart.index') }}"><i class="bi bi-cart3"></i><span>Cart</span></a>
            </div>
        </header>

        <div class="zyvora-customer-content">
            @yield('customer_content')
        </div>
    </main>
</div>
@endsection
