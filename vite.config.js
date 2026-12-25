import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { local } from 'laravel-vite-plugin/fonts';
import { defineConfig } from 'vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.ts'],
            refresh: true,
            fonts: [
                local('Geist', {
                    variants: [
                        {
                            src: 'resources/fonts/geist/Geist-Variable.woff2',
                            weight: '100 900',
                        },
                    ],
                    // Needs the optional "fontaine" package.
                    optimizedFallbacks: false,
                }),
            ],
        }),
        vue({
            template: {
                // Let the Laravel plugin resolve asset URLs.
                transformAssetUrls: { base: null, includeAbsolute: false },
            },
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
