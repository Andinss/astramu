import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Header CSRF dari meta tag (jika ada) supaya permintaan AJAX
// seperti DELETE selalu lolos validasi CSRF Laravel.
const csrfMeta = document.querySelector('meta[name="csrf-token"]');

if (csrfMeta) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN']
        = csrfMeta.getAttribute('content');
}
