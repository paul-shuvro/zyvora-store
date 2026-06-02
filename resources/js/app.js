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
