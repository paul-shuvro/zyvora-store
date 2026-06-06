@extends('layouts.app')

@section('content')
<section class="zyvora-business-page">
    <div class="container">
        <div class="zyvora-business-hero">
            <span class="zyvora-section-subtitle">{{ $page['title'] }}</span>
            <h1>{{ $page['heading'] }}</h1>
            <p>{{ $page['intro'] }}</p>
        </div>

        <div class="zyvora-business-grid">
            @foreach ($page['sections'] as [$title, $body])
                <article class="zyvora-business-card">
                    <h2>{{ $title }}</h2>
                    <p>{{ $body }}</p>
                </article>
            @endforeach
        </div>

        @if ($slug === 'contact')
            <div class="zyvora-business-panel">
                <h2>Customer Support</h2>
                <p>For order-specific support, include your order number and the email or phone used at checkout.</p>
                <a href="mailto:sudiptapaulshuvro12@gmail.com" class="zyvora-view-all-btn">Email Support</a>
            </div>
        @endif
    </div>
</section>
@endsection
