@extends('layouts.customer')

@section('customer_content')
@php
    $transaction = $order->latestPaymentTransaction;
    $isPaid = $order->payment_status === 'paid';
    $isCancelled = $transaction?->status === 'cancelled';
@endphp

<section class="zyvora-payment-result-page">
    <div class="zyvora-payment-result-card">
        <div class="zyvora-payment-result-mark {{ $isPaid ? 'is-success' : 'is-pending' }}">
            <i class="bi {{ $isPaid ? 'bi-check2' : ($isCancelled ? 'bi-x-lg' : 'bi-clock-history') }}"></i>
        </div>

        <span class="zyvora-section-subtitle">{{ $isPaid ? 'Payment Confirmed' : ($isCancelled ? 'Payment Cancelled' : 'Payment Pending') }}</span>
        <h1>{{ $isPaid ? 'Your payment is secure.' : 'Your order is safely saved.' }}</h1>
        <p>{{ $isPaid ? 'SSLCommerz verified the payment and your order is now being processed.' : 'No duplicate order will be created. You can retry this payment safely whenever the gateway is available.' }}</p>

        <div class="zyvora-payment-result-meta">
            <span><small>Order Number</small><strong>{{ $order->order_number }}</strong></span>
            <span><small>Amount</small><strong>${{ number_format((float) $order->total, 2) }}</strong></span>
            <span><small>Payment Status</small><strong>{{ ucfirst($order->payment_status) }}</strong></span>
            <span><small>Order Status</small><strong>{{ ucfirst($order->status) }}</strong></span>
        </div>

        <div class="zyvora-payment-result-actions">
            <a href="{{ route('orders.show', $order) }}" class="zyvora-view-all-btn">View Order Details</a>

            @if (! $isPaid && $order->status !== 'cancelled' && $onlinePaymentAvailable)
                <form action="{{ route('payments.retry', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="zyvora-payment-retry-btn"><i class="bi bi-arrow-repeat"></i> Retry Payment</button>
                </form>
            @else
                <a href="{{ route('products.index') }}" class="zyvora-order-secondary-btn">Continue Shopping</a>
            @endif
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .zyvora-payment-result-page {
        min-height: calc(100vh - 136px);
        display: grid;
        place-items: center;
    }

    .zyvora-payment-result-card {
        width: min(100%, 920px);
        padding: 54px 42px;
        border: 1px solid #e5e1d5;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 18px 50px rgba(32,28,18,.08);
        text-align: center;
    }

    .zyvora-payment-result-mark {
        width: 82px;
        height: 82px;
        display: grid;
        place-items: center;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #fff0e6;
        color: #ff6600;
        font-size: 38px;
    }

    .zyvora-payment-result-mark.is-success {
        background: #daf4e5;
        color: #16784c;
    }

    .zyvora-payment-result-card h1 {
        margin: 24px 0 10px;
        font-size: 42px;
        font-weight: 900;
    }

    .zyvora-payment-result-card > p {
        max-width: 650px;
        margin: 0 auto;
        color: #69727c;
        line-height: 1.8;
    }

    .zyvora-payment-result-meta {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        margin: 34px 0;
        overflow: hidden;
        border: 1px solid #e5e1d5;
        border-radius: 8px;
    }

    .zyvora-payment-result-meta span {
        padding: 18px 12px;
        border-right: 1px solid #e5e1d5;
    }

    .zyvora-payment-result-meta span:last-child {
        border-right: 0;
    }

    .zyvora-payment-result-meta small,
    .zyvora-payment-result-meta strong {
        display: block;
    }

    .zyvora-payment-result-meta small {
        margin-bottom: 7px;
        color: #858d95;
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .zyvora-payment-result-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
    }

    .zyvora-payment-retry-btn {
        min-height: 54px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 28px;
        border: 0;
        border-radius: 50px;
        background: #111315;
        color: #fff;
        font-weight: 900;
    }

    @media (max-width: 720px) {
        .zyvora-payment-result-card {
            padding: 38px 18px;
        }

        .zyvora-payment-result-card h1 {
            font-size: 30px;
        }

        .zyvora-payment-result-meta {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .zyvora-payment-result-meta span:nth-child(2) {
            border-right: 0;
        }
    }
</style>
@endpush
