@extends('layouts.app')

@section('content')

<section class="zyvora-auth-page">
    <div class="container">
        <div class="zyvora-auth-shell">
            <div class="zyvora-auth-panel">
                <span class="zyvora-section-subtitle">
                    Admin Access
                </span>

                <h1 class="zyvora-auth-title">
                    Zyvora Control Room
                </h1>

                <p class="zyvora-auth-text">
                    Sign in with an authorized admin account to manage products, categories, homepage sections, and orders.
                </p>

                <form action="{{ route('admin.login.store') }}" method="POST" class="zyvora-auth-form">
                    @csrf

                    <div>
                        <label for="email">Admin Email</label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autocomplete="email"
                               autofocus>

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
                               autocomplete="current-password">

                        @error('password')
                            <div class="zyvora-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <label class="zyvora-check-row">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Keep admin session active</span>
                    </label>

                    <button type="submit" class="zyvora-auth-submit">
                        Enter Admin Panel
                    </button>
                </form>
            </div>

            <aside class="zyvora-auth-aside">
                <div class="zyvora-auth-icon">
                    <img src="{{ asset('assets/images/account-icon.svg') }}" alt="">
                </div>

                <h2>Protected management access.</h2>
                <p>Customer accounts cannot enter this area unless admin access has been granted.</p>
            </aside>
        </div>
    </div>
</section>

@endsection
