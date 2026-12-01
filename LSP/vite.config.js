import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import { bunny } from 'laravel-vite-plugin/fonts';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],

            refresh: true,

            fonts: [
                bunny('Instrument Sans', {
                    alias: 'sans',
                    weights: [400, 500, 600, 700],
                    display: 'swap',
                    fallbacks: ['system-ui', 'sans-serif'],
                }),
            ],
        }),

        tailwindcss(),
    ],
});