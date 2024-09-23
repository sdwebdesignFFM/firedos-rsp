import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';

export default defineConfig({
    plugins: [
        laravel({
            input: 'resources/js/app.ts',
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/js',
            '@components': '/resources/js/Components',
            '@composables': '/resources/js/Composables',
            '@models': '/resources/js/types',
            '@ui': '/resources/js/Components/ui',
            '@utils': '/resources/js/lib/utils',
            '@layouts': '/resources/js/Layouts',
        },
    },
});
