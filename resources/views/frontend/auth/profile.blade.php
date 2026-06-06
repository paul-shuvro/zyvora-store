@extends('layouts.customer')

@section('customer_content')
<div class="zyvora-customer-overview-head">
    <span class="zyvora-customer-kicker">Account Settings</span>
    <h1>My Profile</h1>
    <p>Keep your personal information accurate and protect your account with a secure password.</p>
</div>

<section class="zyvora-customer-panel zyvora-profile-picture-panel">
    <div class="zyvora-customer-panel-head">
        <div>
            <h2>Profile Picture</h2>
            <p>Upload your own photo or select one of Zyvora's ready-made 3D avatars.</p>
        </div>
        @if ($user->profilePictureUrl())
            <form action="{{ route('profile.picture.destroy') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="zyvora-profile-reset-btn"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
            </form>
        @endif
    </div>

    <div class="zyvora-profile-picture-content">
        <form action="{{ route('profile.picture.update') }}" method="POST" enctype="multipart/form-data" class="zyvora-profile-upload-box">
            @csrf

            <div class="zyvora-profile-current-picture">
                @if ($user->profilePictureUrl())
                    <img src="{{ $user->profilePictureUrl() }}" alt="{{ $user->name }}" loading="lazy" decoding="async">
                @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                @endif
            </div>

            <div>
                <h3>Upload Your Photo</h3>
                <p>Use a square JPG, PNG, or WebP image. Minimum 200 x 200px, maximum 3MB.</p>
                <label for="profile_image" class="zyvora-profile-file-button"><i class="bi bi-camera-fill"></i> Choose Photo</label>
                <input id="profile_image" type="file" name="profile_image" accept="image/jpeg,image/png,image/webp" required>
                <button type="submit" class="zyvora-profile-submit"><i class="bi bi-cloud-arrow-up-fill"></i> Upload Picture</button>
                @error('profile_image', 'profilePicture')
                    <span class="zyvora-profile-picture-error">{{ $message }}</span>
                @enderror
            </div>
        </form>

        <form action="{{ route('profile.avatar.update') }}" method="POST" class="zyvora-profile-avatar-form">
            @csrf
            @method('PUT')

            <div class="zyvora-profile-avatar-heading">
                <div><h3>Choose a 3D Avatar</h3><p>Select any avatar and make it your profile picture.</p></div>
                <button type="submit" class="zyvora-profile-submit"><i class="bi bi-check2-circle"></i> Use Avatar</button>
            </div>

            <div class="zyvora-profile-avatar-grid">
                @foreach ($avatars as $avatar)
                    <label class="zyvora-profile-avatar-option">
                        <input type="radio" name="profile_avatar" value="{{ $avatar }}" @checked(old('profile_avatar', $user->profile_avatar) === $avatar) required>
                        <span><img src="{{ asset('assets/images/avatars/'.$avatar) }}" alt="3D profile avatar {{ $loop->iteration }}" loading="lazy" decoding="async"></span>
                        <i class="bi bi-check-circle-fill"></i>
                    </label>
                @endforeach
            </div>

            @error('profile_avatar', 'profileAvatar')
                <span class="zyvora-profile-picture-error">{{ $message }}</span>
            @enderror
        </form>
    </div>
</section>

<div class="zyvora-profile-settings-grid">
    <section class="zyvora-customer-panel">
        <div class="zyvora-customer-panel-head">
            <div>
                <h2>Profile Information</h2>
                <p>Update the name and email connected to your customer account.</p>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="zyvora-profile-form">
            @csrf
            @method('PATCH')

            <div class="zyvora-profile-avatar-large">
                @if ($user->profilePictureUrl())
                    <img src="{{ $user->profilePictureUrl() }}" alt="{{ $user->name }}" loading="lazy" decoding="async">
                @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                @endif
            </div>

            <div class="zyvora-profile-field">
                <label for="profile_name">Full Name</label>
                <input id="profile_name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                @error('name')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div class="zyvora-profile-field">
                <label for="profile_email">Email Address</label>
                <input id="profile_email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                @error('email')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="zyvora-profile-submit">
                <i class="bi bi-check2-circle"></i> Save Profile
            </button>
        </form>
    </section>

    <section class="zyvora-customer-panel">
        <div class="zyvora-customer-panel-head">
            <div>
                <h2>Change Password</h2>
                <p>Confirm your current password before choosing a new one.</p>
            </div>
        </div>

        <form action="{{ route('profile.password.update') }}" method="POST" class="zyvora-profile-form">
            @csrf
            @method('PUT')

            <div class="zyvora-profile-security-icon"><i class="bi bi-shield-lock-fill"></i></div>

            <div class="zyvora-profile-field">
                <label for="current_password">Current Password</label>
                <input id="current_password" type="password" name="current_password" required autocomplete="current-password">
                @error('current_password', 'updatePassword')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div class="zyvora-profile-field">
                <label for="new_password">New Password</label>
                <input id="new_password" type="password" name="password" required autocomplete="new-password">
                @error('password', 'updatePassword')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div class="zyvora-profile-field">
                <label for="password_confirmation">Confirm New Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>

            <button type="submit" class="zyvora-profile-submit">
                <i class="bi bi-key-fill"></i> Update Password
            </button>
        </form>
    </section>
</div>
@endsection

@push('styles')
<style>
    .zyvora-profile-settings-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .zyvora-profile-picture-panel {
        margin-bottom: 20px;
    }

    .zyvora-profile-picture-panel .zyvora-customer-panel-head p,
    .zyvora-profile-settings-grid .zyvora-customer-panel-head p {
        margin: 4px 0 0;
        color: #8a929a;
        font-size: 11px;
    }

    .zyvora-profile-reset-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        border: 1px solid #ddd9cd;
        border-radius: 6px;
        background: #fff;
        color: #555f69;
        font-size: 11px;
        font-weight: 900;
    }

    .zyvora-profile-picture-content {
        display: grid;
        grid-template-columns: minmax(280px, .8fr) minmax(0, 1.5fr);
        gap: 24px;
        padding: 24px 20px;
    }

    .zyvora-profile-upload-box {
        display: grid;
        grid-template-columns: 110px minmax(0, 1fr);
        align-items: start;
        gap: 18px;
        padding: 18px;
        border: 1px solid #e8e4d9;
        border-radius: 8px;
        background: #faf9f5;
    }

    .zyvora-profile-current-picture {
        width: 110px;
        height: 110px;
        display: grid;
        place-items: center;
        overflow: hidden;
        border: 4px solid #fff;
        border-radius: 50%;
        background: #fff0e6;
        color: #ff6600;
        box-shadow: 0 8px 24px rgba(30, 25, 14, .12);
        font-size: 34px;
        font-weight: 900;
    }

    .zyvora-profile-current-picture img,
    .zyvora-profile-avatar-large img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
    }

    .zyvora-profile-upload-box h3,
    .zyvora-profile-avatar-heading h3 {
        margin: 0 0 5px;
        font-size: 15px;
        font-weight: 900;
    }

    .zyvora-profile-upload-box p,
    .zyvora-profile-avatar-heading p {
        margin: 0 0 13px;
        color: #7d858d;
        font-size: 11px;
        line-height: 1.6;
    }

    .zyvora-profile-upload-box input[type="file"] {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
        pointer-events: none;
    }

    .zyvora-profile-file-button {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin: 0 7px 8px 0;
        padding: 8px 11px;
        border: 1px solid #ddd9cd;
        border-radius: 6px;
        background: #fff;
        color: #17191c;
        font-size: 11px;
        font-weight: 900;
        cursor: pointer;
    }

    .zyvora-profile-upload-box .zyvora-profile-submit {
        min-height: 40px;
        padding: 8px 11px;
        font-size: 11px;
    }

    .zyvora-profile-avatar-form {
        min-width: 0;
    }

    .zyvora-profile-avatar-heading {
        display: flex;
        align-items: start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 14px;
    }

    .zyvora-profile-avatar-heading .zyvora-profile-submit {
        min-height: 40px;
        padding: 8px 13px;
        font-size: 11px;
        white-space: nowrap;
    }

    .zyvora-profile-avatar-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(70px, 1fr));
        gap: 10px;
    }

    .zyvora-profile-avatar-option {
        position: relative;
        aspect-ratio: 1;
        margin: 0;
        cursor: pointer;
    }

    .zyvora-profile-avatar-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .zyvora-profile-avatar-option span {
        width: 100%;
        height: 100%;
        display: block;
        overflow: hidden;
        border: 3px solid transparent;
        border-radius: 8px;
        background: #f3efd9;
        transition: border-color .2s ease, transform .2s ease;
    }

    .zyvora-profile-avatar-option img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
    }

    .zyvora-profile-avatar-option i {
        position: absolute;
        right: 6px;
        bottom: 6px;
        color: #ff6600;
        font-size: 18px;
        opacity: 0;
        transform: scale(.7);
        transition: opacity .2s ease, transform .2s ease;
    }

    .zyvora-profile-avatar-option:hover span,
    .zyvora-profile-avatar-option input:checked + span {
        border-color: #ff6600;
        transform: translateY(-2px);
    }

    .zyvora-profile-avatar-option input:checked ~ i {
        opacity: 1;
        transform: scale(1);
    }

    .zyvora-profile-picture-error {
        display: block;
        margin-top: 7px;
        color: #b42318;
        font-size: 11px;
        font-weight: 700;
    }

    .zyvora-profile-form {
        display: grid;
        gap: 18px;
        padding: 24px 20px;
    }

    .zyvora-profile-avatar-large,
    .zyvora-profile-security-icon {
        width: 64px;
        height: 64px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #fff0e6;
        color: #ff6600;
        font-size: 24px;
        font-weight: 900;
        overflow: hidden;
    }

    .zyvora-profile-security-icon {
        border-radius: 8px;
    }

    .zyvora-profile-field {
        display: grid;
        gap: 7px;
    }

    .zyvora-profile-field label {
        font-size: 12px;
        font-weight: 900;
    }

    .zyvora-profile-field input {
        width: 100%;
        height: 48px;
        padding: 0 14px;
        border: 1px solid #ddd9cd;
        border-radius: 7px;
        outline: none;
        background: #fff;
        color: #17191c;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .zyvora-profile-field input:focus {
        border-color: #ff6600;
        box-shadow: 0 0 0 3px rgba(255,102,0,.12);
    }

    .zyvora-profile-field span {
        color: #b42318;
        font-size: 11px;
        font-weight: 700;
    }

    .zyvora-profile-submit {
        min-height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 20px;
        border: 0;
        border-radius: 7px;
        background: #111315;
        color: #fff;
        font-weight: 900;
        transition: background .2s ease;
    }

    .zyvora-profile-submit:hover {
        background: #ff6600;
    }

    @media (max-width: 900px) {
        .zyvora-profile-picture-content,
        .zyvora-profile-settings-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .zyvora-profile-upload-box {
            grid-template-columns: 1fr;
        }

        .zyvora-profile-avatar-grid {
            grid-template-columns: repeat(3, minmax(70px, 1fr));
        }

        .zyvora-profile-avatar-heading {
            align-items: stretch;
            flex-direction: column;
        }
    }
</style>
@endpush
