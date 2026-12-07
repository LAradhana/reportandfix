import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import { globSync } from 'node:fs';

export default defineConfig({
    plugins: [
        laravel({
            // Semua file CSS di resources/css ikut di-build (dipanggil lewat @vite di Blade),
            // jadi halaman tetap bergaya tanpa "npm run dev", termasuk saat dibuka dari ponsel.
            input: [
                ...globSync('resources/css/**/*.css').map((file) => file.replaceAll('\\', '/')),
                'resources/js/app.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
