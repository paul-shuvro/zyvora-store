@extends('layouts.customer')

@section('customer_content')

<canvas class="zyvora-confetti-canvas" data-confetti-canvas aria-hidden="true"></canvas>

<section class="zyvora-order-page">
    <div class="container">
        <div class="zyvora-order-success">
            <div class="zyvora-success-mark"><i class="bi bi-check2"></i></div>
            <span class="zyvora-section-subtitle">Order Confirmed</span>
            <h1>Thank You, {{ $order->customer_name }}</h1>
            <p>Your order is safely recorded. We will prepare it and contact you before delivery.</p>

            <div class="zyvora-confirmation-meta">
                <span><small>Order Number</small><strong>{{ $order->order_number }}</strong></span>
                <span><small>Order Total</small><strong>${{ number_format((float) $order->total, 2) }}</strong></span>
                <span><small>Payment</small><strong>{{ $order->paymentMethodLabel() }}</strong></span>
                <span><small>Status</small><strong>{{ ucfirst($order->status) }}</strong></span>
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('orders.show', $order) }}" class="zyvora-view-all-btn">View Order Details</a>
                <a href="{{ route('products.index') }}" class="zyvora-order-secondary-btn">Continue Shopping</a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
    .zyvora-confetti-canvas {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 1040;
    }

    @media (prefers-reduced-motion: reduce) {
        .zyvora-confetti-canvas {
            display: none;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    (() => {
        const canvas = document.querySelector('[data-confetti-canvas]');

        if (!canvas || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        const context = canvas.getContext('2d');
        const colors = ['#ff6600', '#ffb627', '#16784c', '#2f80ed', '#e84a8a', '#7b61ff'];
        const confetti = [];
        const maximumPieces = 95;
        let animationFrame;
        let lastSpawn = 0;

        const resize = () => {
            const pixelRatio = Math.min(window.devicePixelRatio || 1, 2);
            canvas.width = window.innerWidth * pixelRatio;
            canvas.height = window.innerHeight * pixelRatio;
            canvas.style.width = `${window.innerWidth}px`;
            canvas.style.height = `${window.innerHeight}px`;
            context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
        };

        const createPiece = () => ({
            x: Math.random() * window.innerWidth,
            y: -18,
            width: 5 + Math.random() * 6,
            height: 9 + Math.random() * 9,
            color: colors[Math.floor(Math.random() * colors.length)],
            speed: 1.4 + Math.random() * 2.2,
            sway: .6 + Math.random() * 1.4,
            phase: Math.random() * Math.PI * 2,
            rotation: Math.random() * Math.PI,
            rotationSpeed: -.08 + Math.random() * .16,
            opacity: .72 + Math.random() * .28,
        });

        const drawPiece = (piece) => {
            context.save();
            context.globalAlpha = piece.opacity;
            context.translate(piece.x, piece.y);
            context.rotate(piece.rotation);
            context.fillStyle = piece.color;
            context.fillRect(-piece.width / 2, -piece.height / 2, piece.width, piece.height);
            context.restore();
        };

        const animate = (timestamp) => {
            context.clearRect(0, 0, window.innerWidth, window.innerHeight);

            if (timestamp - lastSpawn > 75 && confetti.length < maximumPieces) {
                confetti.push(createPiece(), createPiece());
                lastSpawn = timestamp;
            }

            for (let index = confetti.length - 1; index >= 0; index--) {
                const piece = confetti[index];
                piece.phase += .025;
                piece.x += Math.sin(piece.phase) * piece.sway;
                piece.y += piece.speed;
                piece.rotation += piece.rotationSpeed;
                drawPiece(piece);

                if (piece.y > window.innerHeight + 24) {
                    confetti.splice(index, 1);
                }
            }

            animationFrame = window.requestAnimationFrame(animate);
        };

        resize();
        window.addEventListener('resize', resize);
        animationFrame = window.requestAnimationFrame(animate);

        window.addEventListener('pagehide', () => {
            window.cancelAnimationFrame(animationFrame);
        }, { once: true });
    })();
</script>
@endpush
