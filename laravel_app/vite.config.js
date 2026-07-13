import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import fs from 'node:fs';
import path from 'node:path';

function normalizeLaravelManifestKeys() {
    return {
        name: 'normalize-laravel-manifest-keys',
        closeBundle() {
            const manifestPath = path.resolve('public/build/manifest.json');

            if (!fs.existsSync(manifestPath)) {
                return;
            }

            const manifest = JSON.parse(fs.readFileSync(manifestPath, 'utf8'));
            const expectedInputs = ['resources/css/app.css', 'resources/js/app.js'];

            for (const key of Object.keys(manifest)) {
                const normalizedKey = key.replaceAll('\\', '/');

                for (const input of expectedInputs) {
                    if (normalizedKey.endsWith(input) && key !== input) {
                        manifest[input] = {
                            ...manifest[key],
                            src: input,
                        };

                        delete manifest[key];
                    }
                }
            }

            fs.writeFileSync(manifestPath, `${JSON.stringify(manifest, null, 2)}\n`);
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
        normalizeLaravelManifestKeys(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
