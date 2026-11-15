import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/welcome.js',
                'resources/js/landing-loader.js',
                'resources/js/landing-calendar.js',
                'resources/css/welcome.css'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        rollupOptions: {
            output: {
                // CSS slim-select memakai varian selector yang sama
                // (.ss-main, .ss-single, .ss-content). Satu bundle CSS
                // menjamin urutannya tetap: CSS paket dulu, aturan tema
                // AstraMU di app.css sesudahnya.
                manualChunks: undefined,
            },
        },
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
