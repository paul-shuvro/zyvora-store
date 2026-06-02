@extends('layouts.app')

@section('content')

<section class="zyvora-auth-page">
    <div class="container">
        <div class="zyvora-auth-shell">
            <div class="zyvora-auth-panel">
                <span class="zyvora-section-subtitle">
                    Customer Account
                </span>

                <h1 class="zyvora-auth-title">
                    Join Zyvora
                </h1>

                <p class="zyvora-auth-text">
                    Create your account for a smoother cart, checkout, and order experience.
                </p>

                <form action="{{ route('register.store') }}" method="POST" class="zyvora-auth-form">
                    @csrf

                    <div>
                        <label for="name">Full Name</label>
                        <input id="name"
                               type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autocomplete="name"
                               autofocus>

                        @error('name')
                            <div class="zyvora-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="email">Email Address</label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autocomplete="email">

                        @error('email')
                            <div class="zyvora-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="password">Password</label>
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="new-password">

                        @error('password')
                            <div class="zyvora-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation">Confirm Password</label>
                        <input id="password_confirmation"
                               type="password"
                               name="password_confirmation"
                               required
                               autocomplete="new-password">
                    </div>

                    <button type="submit" class="zyvora-auth-submit">
                        Create Account
                    </button>
                </form>

                <p class="zyvora-auth-switch">
                    Already have an account?
                    <a href="{{ route('login') }}">Sign in</a>
                </p>
            </div>

            <aside class="zyvora-auth-aside">
                <div class="zyvora-auth-icon">
                    <img src="{{ asset('assets/images/account-icon.svg') }}" alt="">
                </div>

                <h2>A smarter account for your collection.</h2>
                <p>Password needs at least 8 characters with letters and numbers.</p>
            </aside>
        </div>
    </div>
</section>

@endsection
