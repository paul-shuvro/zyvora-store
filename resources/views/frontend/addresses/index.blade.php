@extends('layouts.customer')

@push('styles')
<style>
    .zyvora-xp-grid{display:grid;grid-template-columns:360px minmax(0,1fr);gap:20px}
    .zyvora-xp-card{padding:22px;border:1px solid #e5e1d5;border-radius:8px;background:#fff;box-shadow:0 8px 28px rgba(32,28,18,.05)}
    .zyvora-xp-card h2{margin:0 0 6px;font-size:20px}.zyvora-xp-card>p{color:#727982;font-size:13px}
    .zyvora-xp-form{display:grid;gap:13px}.zyvora-xp-form label{display:grid;gap:6px;font-size:12px;font-weight:800}
    .zyvora-xp-form input,.zyvora-xp-form textarea{width:100%;padding:11px 12px;border:1px solid #ddd8c9;border-radius:6px;background:#fff}
    .zyvora-xp-button{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:11px 16px;border:0;border-radius:6px;background:#ff6600;color:#fff;font-weight:800}
    .zyvora-xp-button.is-light{border:1px solid #ddd8c9;background:#fff;color:#20262d}.zyvora-xp-button.is-danger{background:#fff0ed;color:#aa2d22}
    .zyvora-address-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
    .zyvora-address-head{display:flex;justify-content:space-between;gap:10px}.zyvora-address-head span{padding:4px 8px;border-radius:20px;background:#fff0e6;color:#ff6600;font-size:10px;font-weight:900}
    .zyvora-address-actions{display:flex;gap:8px;margin-top:16px}.zyvora-address-actions form{margin:0}
    @media(max-width:1050px){.zyvora-xp-grid{grid-template-columns:1fr}.zyvora-address-list{grid-template-columns:1fr}}
</style>
@endpush

@section('customer_content')
<div class="zyvora-customer-overview-head">
    <span class="zyvora-customer-kicker">Delivery Book</span>
    <h1>Saved Addresses</h1>
    <p>Keep trusted delivery locations ready for a faster checkout.</p>
</div>

<div class="zyvora-xp-grid">
    <form action="{{ route('addresses.store') }}" method="POST" class="zyvora-xp-card zyvora-xp-form">
        @csrf
        <h2>Add New Address</h2>
        <label>Label<input name="label" value="{{ old('label') }}" placeholder="Home, Office..." required></label>
        <label>Recipient Name<input name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required></label>
        <label>Phone<input name="phone" value="{{ old('phone') }}" required></label>
        <label>Full Address<textarea name="address" rows="3" required>{{ old('address') }}</textarea></label>
        <label>City<input name="city" value="{{ old('city') }}" required></label>
        <label>Postal Code<input name="postal_code" value="{{ old('postal_code') }}"></label>
        <label class="d-flex align-items-center gap-2"><input type="checkbox" name="is_default" value="1" style="width:auto" @checked(old('is_default'))> Make default address</label>
        @if ($errors->any())<small class="text-danger">{{ $errors->first() }}</small>@endif
        <button class="zyvora-xp-button" type="submit"><i class="bi bi-plus-circle"></i> Save Address</button>
    </form>

    <div class="zyvora-address-list">
        @forelse ($addresses as $address)
            <article class="zyvora-xp-card">
                <div class="zyvora-address-head"><h2>{{ $address->label }}</h2>@if($address->is_default)<span>DEFAULT</span>@endif</div>
                <p><strong>{{ $address->recipient_name }}</strong><br>{{ $address->phone }}</p>
                <p>{{ $address->address }}<br>{{ $address->city }}{{ $address->postal_code ? ', '.$address->postal_code : '' }}</p>
                <details>
                    <summary class="zyvora-xp-button is-light">Edit address</summary>
                    <form action="{{ route('addresses.update', $address) }}" method="POST" class="zyvora-xp-form mt-3">
                        @csrf @method('PUT')
                        <label>Label<input name="label" value="{{ $address->label }}" required></label>
                        <label>Recipient Name<input name="recipient_name" value="{{ $address->recipient_name }}" required></label>
                        <label>Phone<input name="phone" value="{{ $address->phone }}" required></label>
                        <label>Full Address<textarea name="address" rows="3" required>{{ $address->address }}</textarea></label>
                        <label>City<input name="city" value="{{ $address->city }}" required></label>
                        <label>Postal Code<input name="postal_code" value="{{ $address->postal_code }}"></label>
                        <label class="d-flex align-items-center gap-2"><input type="checkbox" name="is_default" value="1" style="width:auto" @checked($address->is_default)> Make default</label>
                        <button class="zyvora-xp-button" type="submit">Update Address</button>
                    </form>
                </details>
                <div class="zyvora-address-actions">
                    <form action="{{ route('addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('Remove this saved address?')">
                        @csrf @method('DELETE')
                        <button class="zyvora-xp-button is-danger" type="submit"><i class="bi bi-trash3"></i> Remove</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="zyvora-xp-card"><h2>No saved addresses yet</h2><p>Your first saved location will appear here.</p></div>
        @endforelse
    </div>
</div>
@endsection
