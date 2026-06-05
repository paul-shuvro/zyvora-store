@extends('layouts.app')

@section('content')
<section class="zyvora-products-section">
    <div class="container text-center py-5">
        <span class="zyvora-section-subtitle">Session Expired</span>
        <h1 class="zyvora-section-title">419</h1>
        <p class="zyvora-section-text">Please refresh the page and try the action again securely.</p>
        <a href="{{ route('home') }}" class="zyvora-view-all-btn">Refresh Journey</a>
    </div>
</section>
@endsection
