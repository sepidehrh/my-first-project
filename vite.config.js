// import { defineConfig } from 'vite';
// import laravel from 'laravel-vite-plugin';

// export default defineConfig({
//     plugins: [
//         laravel({
//             input: ['resources/css/app.css', 'resources/js/app.js'],
//             refresh: true,
//         }),
//     ],
// });
// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // اینجا میتونید فایل های JS و CSS دیگه ای هم اضافه کنید
            ],
            refresh: true,
        }),
    ],
    build: {
        outDir: 'public/build', // مطمئن شوید که این مسیر درست است
        manifest: true,
    },
});