<footer class="site-footer">
    <div class="container">

        <div class="footer-main">

            <div class="footer-brand">
    <img src="{{ asset('assets/images/zyvora-logo.png') }}"
         alt="Zyvora"
         class="footer-logo">
</div>

<div class="footer-about">

    <p class="footer-description">
        Zyvora is a modern global eCommerce destination built
        for smart shopping, premium products, and seamless
        online experiences worldwide.
    </p>

    <h5 class="follow-title">Follow Us</h5>

    <div class="social-icons">
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-twitter-x"></i></a>
        <a href="#"><i class="bi bi-youtube"></i></a>
    </div>
</div>

<div class="footer-contact">
    <h5>Contact</h5>

    <p><i class="bi bi-geo-alt"></i> 123 Shopping Street, Dhaka, Bangladesh</p>
    <p><i class="bi bi-envelope"></i> sudiptapaulshuvro12@gmail.com</p>
    <p><i class="bi bi-telephone"></i> 01617-886208</p>
    <p><i class="bi bi-globe"></i> www.zyvora.com</p>
</div>

<div class="footer-links">
    <h5>Shop</h5>

    <a href="{{ route('categories.show', 'fashion') }}">Fashion</a>
    <a href="{{ route('categories.show', 'electronic') }}">Electronic</a>
    <a href="{{ route('categories.show', 'beauty') }}">Beauty</a>
    <a href="{{ route('categories.show', 'lifestyle') }}">Lifestyle</a>
    <a href="{{ route('pages.show', 'about') }}">About</a>
    <a href="{{ route('pages.show', 'contact') }}">Contact</a>
</div>

        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Zyvora. All Rights Reserved.</p>

            <div class="footer-bottom-links">
                <a href="{{ route('pages.show', 'privacy') }}">Privacy Policy</a>
                <a href="{{ route('pages.show', 'terms') }}">Terms & Conditions</a>
                <a href="{{ route('pages.show', 'shipping') }}">Shipping Policy</a>
                <a href="{{ route('pages.show', 'returns') }}">Return Policy</a>
                <a href="{{ route('pages.show', 'faq') }}">FAQ</a>
            </div>
        </div>

    </div>
</footer>
