# Setup pengembangan

Audit: PHP 8.1.10, Composer 2.10.3, Node 24.21.0, NPM 11.19.0, Laravel 10.50.5. Paket frontend tercatat di `package.json`. Dari root proyek jalankan `npm install`, lalu `npm run dev`; build production memakai `npm run build`. NPM perlu registry untuk paket baru. Adapter Laravel Inertia perlu `composer require inertiajs/inertia-laravel:^2.0`. Jangan migrasi.
