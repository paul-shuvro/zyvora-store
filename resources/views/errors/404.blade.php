@extends('layouts.app')

@section('content')
<section class="zyvora-products-section">
    <div class="container text-center py-5">
        <span class="zyvora-section-subtitle">Page Missing</span>
        <h1 class="zyvora-section-title">404</h1>
        <p class="zyvora-section-text">The page or product you are looking for is not available.</p>
        <a href="{{ route('products.index') }}" class="zyvora-view-all-btn">Browse Products</a>
    </div>
</section>
@endsection
