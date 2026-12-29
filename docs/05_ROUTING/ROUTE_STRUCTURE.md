# Routing

`routes/web.php` mendaftarkan halaman publik dari satu map dan area admin dari map kedua. Nama route menggunakan prefix `public.` dan `admin.`. Admin memakai middleware `auth`. Rute `/login` saat ini hanya menampilkan status bahwa autentikasi belum dibuat; belum ada form maupun proses login.
