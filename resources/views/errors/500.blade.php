@extends('layouts.app')

@section('content')
<section class="zyvora-products-section">
    <div class="container text-center py-5">
        <span class="zyvora-section-subtitle">Store Error</span>
        <h1 class="zyvora-section-title">500</h1>
        <p class="zyvora-section-text">Something went wrong on our side. Please try again in a moment.</p>
        <a href="{{ route('home') }}" class="zyvora-view-all-btn">Back to Home</a>
    </div>
</section>
@endsection
