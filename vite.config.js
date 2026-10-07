import tailwindcss from '@tailwindcss/vite';

import laravel from 'laravel-vite-plugin';

import { bunny } from 'laravel-vite-plugin/fonts';

import { defineConfig, lazyPlugins } from 'vite-plus';

export default defineConfig({
    plugins: lazyPlugins(() => [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/passkeys.js',
                'resources/js/pdf-compressor.js',
            ],

            refresh: true,

            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),

        tailwindcss(),
    ]),

    server: {
        host: '127.0.0.1',
        port: 5174,

        /*
         * Vite's development assets are served from :5174 while
         * Laravel serves the application from :8000.
         *
         * Web Workers require the worker script response to pass
         * the browser's CORS check.
         *
         * Allow Vite dev assets to be requested cross-origin during
         * local development.
         */
        cors: true,

        /*
         * Explicitly expose the Vite dev server origin.
         */
        origin: 'http://127.0.0.1:5174',

        hmr: {
            host: '127.0.0.1',
            port: 5174,
        },

        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/storage/framework/views/**',
                '**/vendor/**',
            ],
        },
    },
});