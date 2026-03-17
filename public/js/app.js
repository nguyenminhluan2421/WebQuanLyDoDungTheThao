// Minimal JS fallback for pages (no npm)
if (window.axios) {
    window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
}
console.log('public/js/app.js loaded');
