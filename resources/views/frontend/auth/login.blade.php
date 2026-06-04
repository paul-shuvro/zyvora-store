@extends('layouts.app')

@section('content')

<section class="zyvora-auth-page">
    <div class="container">
        <div class="zyvora-auth-shell">
            <div class="zyvora-auth-panel">
                <span class="zyvora-section-subtitle">
                    Customer Login
                </span>

                <h1 class="zyvora-auth-title">
                    Welcome Back
                </h1>

                <p class="zyvora-auth-text">
                    Sign in to manage your cart, checkout faster, and follow your Zyvora orders.
                </p>

                <form action="{{ route('login.store') }}" method="POST" class="zyvora-auth-form">
                    @csrf

                    <div>
                        <label for="email">Email Address</label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autocomplete="email"
                               autofocus>

                        @error('email')
                            <div class="zyvora-field-error">{{ $message }}@if ($message === 'The provided credentials do not match our records.')<span class="zyvora-login-live-emoji" aria-hidden="true">🥺</span>@endif</div>
                        @enderror
                    </div>

                    <div>
                        <label for="password">Password</label>
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password">

                        @error('password')
                            <div class="zyvora-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <label class="zyvora-check-row">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Keep me signed in</span>
                    </label>

                    <button type="submit" class="zyvora-auth-submit">
                        Sign In
                    </button>
                </form>

                <p class="zyvora-auth-switch">
                    New to Zyvora?
                    <a href="{{ route('register') }}">Create an account</a>
                </p>
            </div>

            <aside class="zyvora-auth-aside">
                <div class="zyvora-auth-icon">
                    <img src="{{ asset('assets/images/account-icon.svg') }}" alt="">
                </div>

                <h2>Premium shopping, neatly saved.</h2>
                <p>Your cart and future orders stay connected to your customer profile.</p>
            </aside>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
    .zyvora-login-live-emoji {
        display: inline-block;
        margin-left: 0;
        transform-origin: center;
        animation: zyvoraLoginLiveReaction 1.8s ease-in-out infinite;
    }

    @keyframes zyvoraLoginLiveReaction {
        0%, 100% {
            transform: translateY(0) rotate(0) scale(1);
        }

        25% {
            transform: translateY(-2px) rotate(-6deg) scale(1.08);
        }

        50% {
            transform: translateY(0) rotate(0) scale(.96);
        }

        75% {
            transform: translateY(-2px) rotate(6deg) scale(1.08);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .zyvora-login-live-emoji {
            animation: none;
        }
    }
</style>
@endpush
