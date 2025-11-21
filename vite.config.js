import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/filament/admin/theme.css',
                'resources/images/checkmark.svg',
                'resources/images/image1.webp',
                'resources/images/image2.webp',
                'resources/images/line.svg',
                'resources/images/welcome.svg',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
