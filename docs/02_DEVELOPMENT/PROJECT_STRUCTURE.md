# Struktur proyek

Backend route dan controller per area ada di `routes/web.php` serta `app/Http/Controllers/{Public,Admin}`. Komponen Vue reusable dikelompokkan di `resources/js/Components/{UI,Public,Admin}`; layout ada di `resources/js/Layouts`; halaman Inertia mengikuti area dan modul di `resources/js/Pages`. `Constants`, `Composables`, dan `Utils` dipakai oleh navigasi. `Stores` hanya berisi catatan bahwa store belum diperlukan. CSS dasar ada di `resources/css/`, sedangkan root Blade Inertia ada di `resources/views/app.blade.php`.

Halaman modul selain beranda/dashboard saat ini memakai kerangka konten yang menjelaskan bahwa datanya belum tersedia. Struktur tersebut menyiapkan routing dan layout tanpa mengklaim CMS sudah dibuat.
