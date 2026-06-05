@extends('layouts.app')

@section('content')
<section class="zyvora-products-section">
    <div class="container text-center py-5">
        <span class="zyvora-section-subtitle">Access Denied</span>
        <h1 class="zyvora-section-title">403</h1>
        <p class="zyvora-section-text">You do not have permission to open this Zyvora area.</p>
        <a href="{{ route('home') }}" class="zyvora-view-all-btn">Back to Home</a>
    </div>
</section>
@endsection
