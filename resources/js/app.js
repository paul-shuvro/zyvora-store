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
