# Website Profil MAN 20 Jakarta

Fondasi Laravel 10 untuk website profil madrasah. Database belum dipilih dan tidak ada migrasi aplikasi yang dijalankan.

## Kondisi setup

Laravel 10.50.5 tersedia. Vue 3, Inertia, Tailwind dan paket Vite belum dapat dipasang karena registry Composer/NPM tidak dapat diakses. Source konfigurasi sudah disiapkan, namun runtime belum dapat dijalankan sampai dependensi terpasang.

Setelah koneksi registry pulih, jalankan:

```sh
composer install
composer require inertiajs/inertia-laravel:^2.0
npm install
npm install vue@^3.5 @inertiajs/vue3@^2 @vitejs/plugin-vue@^5 tailwindcss@^3.4 postcss@^8 autoprefixer@^10
npm run dev
```

Production build: `npm run build`. Jangan jalankan migrasi sebelum pilihan database dibuat. Lihat folder `docs/` dan `AI_RULES.md`.
