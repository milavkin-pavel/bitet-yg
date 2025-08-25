import {
    defineConfig
} from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from "@tailwindcss/vite";
import imagemin from 'vite-plugin-imagemin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.min.js', 'resources/css/filament.css',],
            refresh: [`resources/views/**/*`],
        }),
        tailwindcss(),
        imagemin({
            gifsicle: { optimizationLevel: 7 },
            optipng: { optimizationLevel: 7 },
            mozjpeg: { quality: 85 },
            pngquant: { quality: [0.8, 0.9] },
            webp: { quality: 85 },
            avif: { quality: 85 }
        })
    ],
    server: {
        cors: true,
    },
});