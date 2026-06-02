@extends('layouts.app')

@section('content')

<section class="zyvora-auth-page">
    <div class="container">
        <div class="zyvora-dashboard-head">
            <div>
                <span class="zyvora-section-subtitle">
                    Customer Dashboard
                </span>

                <h1 class="zyvora-auth-title">
                    Hello, {{ $user->name }}
                </h1>

                <p class="zyvora-auth-text">
                    Manage your Zyvora shopping journey from one clean account space.
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="zyvora-auth-logout">
                    Sign Out
                </button>
            </form>
        </div>

        <div class="zyvora-dashboard-grid">
            <div class="zyvora-dashboard-card">
                <span>Profile</span>
                <h2>{{ $user->name }}</h2>
                <p>{{ $user->email }}</p>
            </div>

            <div class="zyvora-dashboard-card">
                <span>Cart Items</span>
                <h2>{{ $cartCount }}</h2>
                <p>Products currently saved in your session cart.</p>

                <a href="{{ route('cart.index') }}">
                    View Cart
                </a>
            </div>

            <div class="zyvora-dashboard-card">
                <span>Orders</span>
                <h2>Coming Soon</h2>
                <p>Order history will be connected in Phase 5.</p>
            </div>
        </div>
    </div>
</section>

@endsection
