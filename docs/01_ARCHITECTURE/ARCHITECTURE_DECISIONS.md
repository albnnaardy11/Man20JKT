# Keputusan arsitektur

- Pertahankan Laravel 10; jangan upgrade otomatis. PHP saat audit 8.1.10.
- Target Vue 3, Inertia, Tailwind 3.4, Vite 5.
- Database belum dipilih; jangan ubah `.env`, tambah driver khusus, atau migrasi.
- Registry tidak tersedia saat implementasi sehingga dependency belum diverifikasi.
- Laravel 10 sudah melewati dukungan keamanan resmi menurut konteks proyek; jadwalkan upgrade terencana sebagai pekerjaan terpisah.
