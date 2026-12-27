import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

// Vite builds the front-end files (CSS and JavaScript).
export default defineConfig({
    plugins: [
        // Laravel plugin: which files to build, auto-refresh and fonts.
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        // Tailwind CSS support.
        tailwindcss(),
    ],
    // Development server: ignore compiled Blade files to avoid needless reloads.
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
