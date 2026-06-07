@extends('layouts.app')

@section('body_class', 'zyvora-admin-body')

@push('styles')
<style>
    .zyvora-admin-body {
        background: #f4f5f7;
        color: #17202a;
    }

    .zyvora-admin-body .zyvora-page-loader {
        display: none;
    }

    .zyvora-admin-shell {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 264px minmax(0, 1fr);
    }

    .zyvora-admin-menu-toggle {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .zyvora-admin-sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        display: flex;
        flex-direction: column;
        padding: 24px 18px;
        background: #111315;
        color: #fff;
        overflow-y: auto;
        z-index: 1050;
    }

    .zyvora-admin-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0 10px 22px;
        color: #fff;
        border-bottom: 1px solid rgba(255,255,255,.1);
    }

    .zyvora-admin-brand-mark {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 8px;
        object-fit: contain;
        padding: 2px;
        background: #f3efd9;
    }

    .zyvora-admin-brand strong,
    .zyvora-admin-brand small {
        display: block;
    }

    .zyvora-admin-brand strong {
        font-size: 17px;
        line-height: 1.15;
    }

    .zyvora-admin-brand small {
        margin-top: 3px;
        color: #aeb4bc;
        font-size: 11px;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .zyvora-admin-nav-label {
        margin: 24px 10px 8px;
        color: #737b85;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .zyvora-admin-nav {
        display: grid;
        gap: 4px;
    }

    .zyvora-admin-nav a,
    .zyvora-admin-nav button {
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

    .zyvora-admin-nav a:hover,
    .zyvora-admin-nav a.active,
    .zyvora-admin-nav button:hover {
        background: rgba(255,102,0,.14);
        color: #fff;
    }

    .zyvora-admin-nav a.active {
        box-shadow: inset 3px 0 #ff6600;
    }

    .zyvora-admin-nav i {
        width: 20px;
        color: #ff8a3d;
        font-size: 17px;
        text-align: center;
    }

    .zyvora-admin-sidebar-footer {
        margin-top: auto;
        padding-top: 22px;
    }

    .zyvora-admin-main {
        min-width: 0;
    }

    .zyvora-admin-topbar {
        min-height: 76px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 14px 30px;
        background: #fff;
        border-bottom: 1px solid #e3e6e9;
    }

    .zyvora-admin-topbar-copy strong,
    .zyvora-admin-topbar-copy span {
        display: block;
    }

    .zyvora-admin-topbar-copy strong {
        font-size: 17px;
    }

    .zyvora-admin-topbar-copy span {
        margin-top: 2px;
        color: #78818b;
        font-size: 12px;
    }

    .zyvora-admin-topbar-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .zyvora-admin-topbar-actions a {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border: 1px solid #dfe3e7;
        border-radius: 7px;
        color: #20262d;
        background: #fff;
        font-size: 13px;
        font-weight: 800;
    }

    .zyvora-admin-topbar-actions a:first-child {
        border-color: #ff6600;
        background: #ff6600;
        color: #fff;
    }

    .zyvora-admin-mobile-button {
        display: none;
        width: 40px;
        height: 40px;
        place-items: center;
        border: 1px solid #dfe3e7;
        border-radius: 7px;
        background: #fff;
        cursor: pointer;
    }

    .zyvora-admin-content {
        padding: 30px;
    }

    .zyvora-admin-content > section {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    .zyvora-admin-content .container {
        width: 100%;
        max-width: none;
        padding: 0;
    }

    .zyvora-admin-content .card,
    .zyvora-admin-content .table-responsive,
    .zyvora-admin-content .zyvora-order-surface,
    .zyvora-admin-content .zyvora-admin-order-table-wrap,
    .zyvora-admin-overview-card,
    .zyvora-admin-panel {
        border-color: #e2e5e8 !important;
        border-radius: 8px !important;
        box-shadow: 0 8px 28px rgba(19, 25, 31, .05);
    }

    .zyvora-admin-content .btn {
        border-radius: 6px;
        font-weight: 700;
    }

    .zyvora-admin-content .btn-dark,
    .zyvora-admin-content .zyvora-place-order-btn {
        border-color: #111315;
        background: #111315;
    }

    .zyvora-admin-content .btn-dark:hover,
    .zyvora-admin-content .zyvora-place-order-btn:hover {
        border-color: #ff6600;
        background: #ff6600;
    }

    .zyvora-admin-overview-head {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
    }

    .zyvora-admin-overview-head h1 {
        margin: 5px 0 7px;
        font-size: 30px;
        font-weight: 900;
    }

    .zyvora-admin-overview-head p {
        margin: 0;
        color: #68727d;
    }

    .zyvora-admin-kicker {
        color: #ff6600;
        font-size: 11px;
        font-weight: 900;
        letter-spacing: .1em;
        text-transform: uppercase;
    }

    .zyvora-admin-overview-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .zyvora-admin-overview-card {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 20px;
        border: 1px solid #e2e5e8;
        background: #fff;
    }

    .zyvora-admin-overview-card span,
    .zyvora-admin-overview-card small {
        display: block;
    }

    .zyvora-admin-overview-card span {
        color: #68727d;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .zyvora-admin-overview-card strong {
        display: block;
        margin: 8px 0 4px;
        font-size: 27px;
        line-height: 1;
    }

    .zyvora-admin-overview-card small {
        color: #8a929a;
        font-size: 11px;
    }

    .zyvora-admin-overview-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        flex: 0 0 42px;
        border-radius: 8px;
        background: #fff0e6;
        color: #ff6600;
        font-size: 19px;
    }

    .zyvora-admin-dashboard-columns {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(280px, .75fr);
        gap: 20px;
    }

    .zyvora-admin-panel {
        overflow: hidden;
        border: 1px solid #e2e5e8;
        background: #fff;
    }

    .zyvora-admin-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f2;
    }

    .zyvora-admin-panel-head h2 {
        margin: 0;
        font-size: 17px;
        font-weight: 900;
    }

    .zyvora-admin-panel-head a {
        color: #ff6600;
        font-size: 12px;
        font-weight: 900;
    }

    .zyvora-admin-recent-row,
    .zyvora-admin-stock-row {
        display: grid;
        align-items: center;
        gap: 12px;
        padding: 15px 20px;
        border-bottom: 1px solid #edf0f2;
    }

    .zyvora-admin-recent-row {
        grid-template-columns: minmax(130px, 1fr) minmax(130px, 1.3fr) auto auto;
    }

    .zyvora-admin-stock-row {
        grid-template-columns: minmax(0, 1fr) auto;
    }

    .zyvora-admin-recent-row:last-child,
    .zyvora-admin-stock-row:last-child {
        border-bottom: 0;
    }

    .zyvora-admin-recent-row strong,
    .zyvora-admin-recent-row small,
    .zyvora-admin-stock-row strong,
    .zyvora-admin-stock-row small {
        display: block;
    }

    .zyvora-admin-recent-row small,
    .zyvora-admin-stock-row small {
        margin-top: 3px;
        color: #8a929a;
        font-size: 11px;
    }

    .zyvora-admin-status {
        padding: 5px 8px;
        border-radius: 999px;
        background: #fff0e6;
        color: #c94f00;
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .zyvora-admin-empty {
        padding: 32px 20px;
        color: #8a929a;
        text-align: center;
    }

    .zyvora-admin-analytics-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(310px, .8fr);
        gap: 20px;
        margin-top: 20px;
    }

    .zyvora-admin-analytics-grid .zyvora-admin-panel-head p {
        margin: 4px 0 0;
        color: #8a929a;
        font-size: 11px;
    }

    .zyvora-admin-period {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border: 1px solid #e1e5e8;
        border-radius: 6px;
        background: #fff;
        color: #606a75;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .zyvora-admin-chart-wrap {
        min-height: 280px;
        display: flex;
        align-items: center;
        padding: 18px 20px 8px;
    }

    .zyvora-admin-sales-chart {
        width: 100%;
        height: auto;
        overflow: visible;
    }

    .zyvora-chart-grid-line {
        stroke: #edf0f2;
        stroke-width: 1;
    }

    .zyvora-chart-axis-label {
        fill: #9098a1;
        font-family: Georgia, serif;
        font-size: 9px;
    }

    .zyvora-chart-sales-line {
        fill: none;
        stroke: #ff6600;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-width: 3;
    }

    .zyvora-chart-sales-point {
        fill: #fff;
        stroke: #ff6600;
        stroke-width: 2.5;
    }

    .zyvora-admin-category-chart {
        min-height: 280px;
        display: grid;
        grid-template-columns: 150px minmax(0, 1fr);
        align-items: center;
        gap: 24px;
        padding: 28px 24px;
    }

    .zyvora-admin-donut {
        width: 150px;
        aspect-ratio: 1;
        display: grid;
        place-items: center;
        border-radius: 50%;
        position: relative;
    }

    .zyvora-admin-donut::after {
        content: '';
        position: absolute;
        inset: 29px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 0 0 1px #edf0f2;
    }

    .zyvora-admin-donut div {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .zyvora-admin-donut strong,
    .zyvora-admin-donut span {
        display: block;
    }

    .zyvora-admin-donut strong {
        font-size: 25px;
        line-height: 1;
    }

    .zyvora-admin-donut span {
        margin-top: 5px;
        color: #8a929a;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .zyvora-admin-category-legend {
        display: grid;
        gap: 16px;
    }

    .zyvora-admin-category-legend > div {
        display: grid;
        grid-template-columns: 10px minmax(0, 1fr) auto;
        align-items: center;
        gap: 9px;
        font-size: 12px;
    }

    .zyvora-admin-category-legend > div > span:last-child {
        color: #6d7680;
        font-weight: 900;
    }

    .zyvora-admin-category-legend p {
        margin: 0;
        color: #8a929a;
        font-size: 12px;
        line-height: 1.7;
    }

    .zyvora-admin-legend-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
    }

    @media (max-width: 1180px) {
        .zyvora-admin-overview-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .zyvora-admin-analytics-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 991px) {
        .zyvora-admin-shell {
            display: block;
        }

        .zyvora-admin-sidebar {
            position: fixed;
            left: 0;
            width: 264px;
            transform: translateX(-100%);
            transition: transform .25s ease;
        }

        .zyvora-admin-menu-toggle:checked ~ .zyvora-admin-sidebar {
            transform: translateX(0);
        }

        .zyvora-admin-mobile-button {
            display: grid;
        }

        .zyvora-admin-topbar {
            padding: 12px 18px;
        }

        .zyvora-admin-content {
            padding: 20px 18px;
        }

        .zyvora-admin-dashboard-columns {
            grid-template-columns: 1fr;
        }

        .zyvora-admin-chart-wrap {
            min-height: 220px;
            padding-left: 10px;
            padding-right: 10px;
        }
    }

    @media (max-width: 640px) {
        .zyvora-admin-topbar-copy span,
        .zyvora-admin-topbar-actions a:last-child span {
            display: none;
        }

        .zyvora-admin-topbar-actions a {
            width: 40px;
            padding: 8px;
            justify-content: center;
        }

        .zyvora-admin-overview-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .zyvora-admin-overview-grid {
            grid-template-columns: 1fr;
        }

        .zyvora-admin-recent-row {
            grid-template-columns: 1fr auto;
        }

        .zyvora-admin-recent-row > :nth-child(2) {
            display: none;
        }

        .zyvora-admin-category-chart {
            grid-template-columns: 1fr;
            justify-items: center;
        }

        .zyvora-admin-category-legend {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="zyvora-admin-shell">
    <input type="checkbox" id="zyvora-admin-menu" class="zyvora-admin-menu-toggle">

    <aside class="zyvora-admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="zyvora-admin-brand">
            <img src="{{ asset('assets/images/zyvora-logo.png') }}" class="zyvora-admin-brand-mark" alt="Zyvora logo">
            <span>
                <strong>Zyvora Admin</strong>
                <small>Store Control</small>
            </span>
        </a>

        <span class="zyvora-admin-nav-label">Overview</span>
        <nav class="zyvora-admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-bag-check-fill"></i> Orders
            </a>
            <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow"></i> Reports
            </a>
            <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Customers
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <i class="bi bi-star-fill"></i> Reviews
            </a>
        </nav>

        <span class="zyvora-admin-nav-label">Catalog</span>
        <nav class="zyvora-admin-nav">
            <a href="{{ route('admin.products.edit') }}" class="{{ request()->routeIs('admin.products.edit', 'admin.products.item.edit') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i> Products
            </a>
            <a href="{{ route('admin.products.create') }}" class="{{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
                <i class="bi bi-plus-square-fill"></i> Add Product
            </a>
            <a href="{{ route('admin.categories.edit') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill"></i> Categories
            </a>
            <a href="{{ route('admin.coupons.index') }}" class="{{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                <i class="bi bi-ticket-perforated-fill"></i> Coupons
            </a>
        </nav>

        <span class="zyvora-admin-nav-label">Storefront</span>
        <nav class="zyvora-admin-nav">
            <a href="{{ route('admin.hero.edit') }}" class="{{ request()->routeIs('admin.hero.*') ? 'active' : '' }}">
                <i class="bi bi-images"></i> Hero Images
            </a>
            <a href="{{ route('admin.homepage-sections.edit') }}" class="{{ request()->routeIs('admin.homepage-sections.*') ? 'active' : '' }}">
                <i class="bi bi-layout-text-window-reverse"></i> Homepage Sections
            </a>
            <a href="{{ route('admin.editorial-showcases.edit') }}" class="{{ request()->routeIs('admin.editorial-showcases.*') ? 'active' : '' }}">
                <i class="bi bi-film"></i> Editorial Showcase
            </a>
            <a href="{{ route('admin.announcements.edit') }}" class="{{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone-fill"></i> Announcements
            </a>
        </nav>

        <div class="zyvora-admin-sidebar-footer">
            <nav class="zyvora-admin-nav">
                <a href="{{ route('home') }}" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i> View Storefront
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit">
                        <i class="bi bi-box-arrow-left"></i> Sign Out
                    </button>
                </form>
            </nav>
        </div>
    </aside>

    <main class="zyvora-admin-main">
        <header class="zyvora-admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <label for="zyvora-admin-menu" class="zyvora-admin-mobile-button" aria-label="Open admin menu">
                    <i class="bi bi-list"></i>
                </label>
                <div class="zyvora-admin-topbar-copy">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Administrator workspace</span>
                </div>
            </div>

            <div class="zyvora-admin-topbar-actions">
                <a href="{{ route('admin.products.create') }}" title="Add product">
                    <i class="bi bi-plus-lg"></i><span>Add Product</span>
                </a>
                <a href="{{ route('home') }}" target="_blank" title="View storefront">
                    <i class="bi bi-shop"></i><span>View Store</span>
                </a>
            </div>
        </header>

        <div class="zyvora-admin-content">
            @yield('admin_content')
        </div>
    </main>
</div>
@endsection
