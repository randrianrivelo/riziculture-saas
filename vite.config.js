import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/tokens.css',
                'resources/css/public.css',
                'resources/css/app-private.css',
                'resources/css/components.css',
                'resources/css/shell.css',
                'resources/js/app.js',
                'resources/js/theme.js',
                'resources/js/accueil.js',
                'resources/js/shell.js',
            ],
            refresh: true,
        }),
    ],
});