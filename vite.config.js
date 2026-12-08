import { mkdirSync, writeFileSync } from 'node:fs';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        react(),
        laravel({
            input: ['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.jsx'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
        {
            name: 'publish-admin-styles',
            apply: 'build',
            writeBundle(_options, bundle) {
                const styles = Object.values(bundle).find((file) =>
                    file.type === 'asset' && (file.names ?? [file.name]).includes('admin.css')
                );

                if (!styles) {
                    this.error('The admin.css production stylesheet was not generated.');
                }

                const directory = new URL('./public/admin-sgi/', import.meta.url);
                mkdirSync(directory, { recursive: true });
                writeFileSync(new URL('admin.css', directory), styles.source);
            },
        },
    ],
    server: {
        proxy: { '/api': 'http://127.0.0.1:8000' },
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
