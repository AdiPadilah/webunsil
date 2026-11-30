import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import fs from 'node:fs';
import path from 'node:path';

function copyPublicSiteCss() {
    return {
        name: 'copy-public-site-css',
        closeBundle() {
            const assetsDir = path.resolve('public/build/assets');
            if (!fs.existsSync(assetsDir)) return;
            const cssFile = fs.readdirSync(assetsDir).find((f) => f.startsWith('app-') && f.endsWith('.css'));
            if (!cssFile) return;
            fs.mkdirSync(path.resolve('public/css'), { recursive: true });
            fs.copyFileSync(path.join(assetsDir, cssFile), path.resolve('public/css/site.css'));
        },
    };
}

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
        copyPublicSiteCss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
