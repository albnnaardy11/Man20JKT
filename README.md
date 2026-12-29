# Website Profil MAN 20 Jakarta

Fondasi Laravel 10 untuk website profil madrasah. Database belum dipilih dan tidak ada migrasi aplikasi yang dijalankan.

## Kondisi setup

Laravel 10.50.5 tersedia. Vue 3, Inertia, Tailwind dan paket Vite belum dapat dipasang karena registry Composer/NPM tidak dapat diakses. Source konfigurasi sudah disiapkan, namun runtime belum dapat dijalankan sampai dependensi terpasang.

Setelah koneksi registry pulih, jalankan:

```sh
composer install
npm install
npm run dev
```

Dependensi JavaScript dicatat di `package.json`; `npm install` membuat `node_modules` dan `package-lock.json`. Adapter Laravel Inertia masih perlu dipasang dengan `composer require inertiajs/inertia-laravel:^2.0` setelah akses Packagist pulih.

Production build: `npm run build`. Jangan jalankan migrasi sebelum pilihan database dibuat. Lihat folder `docs/` dan `AI_RULES.md`.
