import 'bootstrap/dist/js/bootstrap.bundle.min.js';

const pageLoader = document.querySelector('[data-page-loader]');

const showPageLoader = () => {
    pageLoader?.classList.remove('is-hidden');
};

const hidePageLoader = () => {
    pageLoader?.classList.add('is-hidden');
};

window.addEventListener('load', () => {
    window.setTimeout(hidePageLoader, 250);
});

window.addEventListener('beforeunload', showPageLoader);

document.querySelectorAll('[data-flash-message]').forEach((flash) => {
    const displayDuration = 2600;
    const exitDuration = 300;
    let remaining = displayDuration;
    let startedAt = Date.now();
    let dismissTimer;

    const dismiss = () => {
        flash.classList.add('is-leaving');
        window.setTimeout(() => flash.remove(), exitDuration);
    };

    const scheduleDismiss = () => {
        startedAt = Date.now();
        dismissTimer = window.setTimeout(dismiss, remaining);
    };

    flash.addEventListener('mouseenter', () => {
        window.clearTimeout(dismissTimer);
        remaining = Math.max(500, remaining - (Date.now() - startedAt));
        flash.classList.add('is-paused');
    });

    flash.addEventListener('mouseleave', () => {
        flash.classList.remove('is-paused');
        scheduleDismiss();
    });

    scheduleDismiss();
});

document.querySelectorAll('[data-announcement-bar]').forEach((bar) => {
    const messages = [...bar.querySelectorAll('[data-announcement-message]')];
    const toggle = bar.querySelector('[data-announcement-toggle]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let active = messages.findIndex((message) => message.classList.contains('is-active'));
    let paused = reduceMotion;
    let timer = null;

    if (messages.length <= 1) {
        return;
    }

    if (active < 0) {
        active = 0;
    }

    const show = (index) => {
        active = (index + messages.length) % messages.length;
        messages.forEach((message, messageIndex) => {
            message.classList.toggle('is-active', messageIndex === active);
        });
    };

    const stop = () => {
        if (timer) {
            window.clearInterval(timer);
        }

        timer = null;
    };

    const nextDelay = () => (active === messages.length - 1 ? 6000 : 5000);

    const schedule = () => {
        stop();

        if (!paused) {
            timer = window.setTimeout(() => {
                show(active + 1);
                schedule();
            }, nextDelay());
        }
    };

    const updateToggle = () => {
        toggle?.setAttribute('aria-pressed', paused ? 'true' : 'false');
        toggle?.setAttribute('aria-label', paused ? 'Resume announcement rotation' : 'Pause announcement rotation');
        const icon = toggle?.querySelector('i');

        if (icon) {
            icon.className = paused ? 'bi bi-play-fill' : 'bi bi-pause-fill';
        }
    };

    toggle?.addEventListener('click', () => {
        paused = !paused;
        updateToggle();
        schedule();
    });

    bar.addEventListener('mouseenter', stop);
    bar.addEventListener('mouseleave', schedule);
    bar.addEventListener('focusin', stop);
    bar.addEventListener('focusout', schedule);

    updateToggle();
    schedule();
});

document.querySelectorAll('[data-editorial-showcase]').forEach((showcase) => {
    const panels = [...showcase.querySelectorAll('[data-editorial-panel]')];
    const triggers = [...showcase.querySelectorAll('[data-editorial-trigger]')];
    const dots = [...showcase.querySelectorAll('[data-editorial-dot]')];
    const previous = showcase.querySelector('[data-editorial-prev]');
    const next = showcase.querySelector('[data-editorial-next]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let active = panels.findIndex((panel) => panel.classList.contains('is-active'));
    let timer = null;

    if (panels.length <= 1) {
        return;
    }

    if (active < 0) {
        active = 0;
    }

    const show = (index) => {
        active = (index + panels.length) % panels.length;
        panels.forEach((panel, panelIndex) => {
            panel.classList.toggle('is-active', panelIndex === active);
        });
        triggers.forEach((trigger, triggerIndex) => {
            trigger.classList.toggle('is-active', triggerIndex === active);
        });
        dots.forEach((dot, dotIndex) => {
            dot.classList.toggle('is-active', dotIndex === active);
        });
    };

    const stop = () => {
        if (timer) {
            window.clearInterval(timer);
        }

        timer = null;
    };

    const start = () => {
        stop();

        if (!reduceMotion) {
            timer = window.setInterval(() => show(active + 1), 6200);
        }
    };

    triggers.forEach((trigger, triggerIndex) => {
        trigger.addEventListener('click', () => {
            show(triggerIndex);
            start();
        });
    });

    dots.forEach((dot, dotIndex) => {
        dot.addEventListener('click', () => {
            show(dotIndex);
            start();
        });
    });

    previous?.addEventListener('click', () => {
        show(active - 1);
        start();
    });

    next?.addEventListener('click', () => {
        show(active + 1);
        start();
    });

    showcase.addEventListener('mouseenter', stop);
    showcase.addEventListener('mouseleave', start);
    showcase.addEventListener('focusin', stop);
    showcase.addEventListener('focusout', start);

    start();
});

document.querySelectorAll('[data-premium-header]').forEach((header) => {
    const toggle = header.querySelector('[data-search-toggle]');
    const search = header.querySelector('[data-premium-search]');
    const input = search?.querySelector('input');
    const updateHeader = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 12);
    };

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    toggle?.addEventListener('click', () => {
        search?.classList.toggle('is-open');

        if (search?.classList.contains('is-open')) {
            input?.focus();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            search?.classList.remove('is-open');
        }
    });
});

document.querySelectorAll('[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('[name="saved_address_choice"]').forEach((choice) => {
    const fillCheckoutFields = () => {
        const fields = {
            customer_name: 'name',
            phone: 'phone',
            address: 'address',
            city: 'city',
            postal_code: 'postal',
        };

        Object.entries(fields).forEach(([id, key]) => {
            const input = document.getElementById(id);

            if (input) {
                input.value = choice.dataset[key] || '';
            }
        });
    };

    choice.addEventListener('change', fillCheckoutFields);

    if (choice.checked) {
        fillCheckoutFields();
    }
});

document.querySelectorAll('[data-product-gallery]').forEach((gallery) => {
    const thumbs = [...gallery.querySelectorAll('[data-gallery-index]')];
    const images = thumbs
        .map((thumb) => thumb.querySelector('img')?.getAttribute('src'))
        .filter(Boolean);
    const main = gallery.querySelector('[data-gallery-main]');
    const stage = gallery.querySelector('[data-gallery-stage]');
    const count = gallery.querySelector('[data-gallery-count]');

    if (!images.length || !main || !stage || !count) {
        return;
    }

    let active = 0;
    let startX = 0;

    const show = (index) => {
        active = (index + images.length) % images.length;
        stage.classList.add('is-changing');

        window.setTimeout(() => {
            main.src = images[active];
            count.textContent = `${active + 1} / ${images.length}`;
            thumbs.forEach((thumb, thumbIndex) => {
                thumb.classList.toggle('is-active', thumbIndex === active);
                thumb.setAttribute('aria-pressed', thumbIndex === active ? 'true' : 'false');
            });
            stage.classList.remove('is-changing');
        }, 110);
    };

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => show(Number(thumb.dataset.galleryIndex)));
    });
    gallery.querySelector('[data-gallery-previous]')?.addEventListener('click', () => show(active - 1));
    gallery.querySelector('[data-gallery-next]')?.addEventListener('click', () => show(active + 1));

    stage.addEventListener('pointerdown', (event) => {
        startX = event.clientX;
        stage.setPointerCapture(event.pointerId);
    });
    stage.addEventListener('pointerup', (event) => {
        const distance = event.clientX - startX;

        if (images.length > 1 && Math.abs(distance) > 45) {
            show(active + (distance < 0 ? 1 : -1));
        }
    });
    gallery.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            show(active - 1);
        }

        if (event.key === 'ArrowRight') {
            show(active + 1);
        }
    });
});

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
        sway: 0.6 + Math.random() * 1.4,
        phase: Math.random() * Math.PI * 2,
        rotation: Math.random() * Math.PI,
        rotationSpeed: -0.08 + Math.random() * 0.16,
        opacity: 0.72 + Math.random() * 0.28,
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
            piece.phase += 0.025;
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
