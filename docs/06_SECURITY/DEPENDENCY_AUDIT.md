# Snapshot audit dependensi

Tanggal snapshot: 2026-12-29, berdasarkan output Composer yang dilampirkan. Advisory database berubah; jalankan kembali `composer audit` sebelum rilis.

## Paket yang teridentifikasi

| Paket terpasang | Versi | Temuan penting | Status |
|---|---:|---|---|
| `laravel/framework` | 10.50.5 | Banyak advisory; termasuk high CVE-2026-48019 untuk validasi email, dengan rentang terdampak Laravel `>=10,<11` | Tidak ada patch Laravel 10 yang dicantumkan pada advisory tersebut. Upgrade framework memerlukan keputusan terpisah. |
| `laravel/serializable-closure` | 1.3.7 | High, terdampak di bawah 2.0.16 | Dampak yang dijelaskan mensyaratkan `APP_KEY` kosong/terbocor serta payload mencapai jalur deserialisasi. Jangan tampilkan atau log key. |
| `nesbot/carbon` | 2.74.0 | Empat advisory pada tabel lengkap; beberapa rentang yang dilaporkan mencakup versi 2.x dan parsing input panjang | Penggunaan parser dari data pengguna belum ada di fondasi. Tetap audit sebelum fitur memakai parser dibuat. |
| `laravel/pint` | 1.20.0 (dev) | Medium, arbitrary file write; versi terdampak `<1.30.7` dan `1.31.x <1.32.2` | Tool development, bukan dependency runtime. Constraint root `^1.0` menerima rilis 1.x yang lebih baru; pembaruan belum diterapkan. |

Tabel lengkap yang dilampirkan merangkum 40 advisory pada tiga paket runtime (`laravel/framework`, `laravel/serializable-closure`, dan `nesbot/carbon`). Bagian awal output juga menampilkan temuan `laravel/pint` saat pemasangan.

## Keputusan dan tindak lanjut

- Laravel 10 tetap dipertahankan sesuai keputusan proyek. Advisory Laravel berstatus high yang mencakup semua versi 10.x tidak dapat dianggap selesai dengan pembaruan dependensi biasa; rencanakan upgrade ke major yang didukung sebagai perubahan terpisah.
- Jangan memaksa versi `laravel/serializable-closure` atau Carbon melewati constraint Laravel 10. Periksa kompatibilitas dan jalankan build/test setelah keputusan upgrade framework.
- Pint dapat dievaluasi sebagai pembaruan dev-only dalam major 1.x. Setelah registry tersedia, jalankan `composer update laravel/pint --with-all-dependencies`, lalu `composer audit` dan pemeriksaan proyek.
- Jalankan `composer audit` dan `composer audit --no-dev` sebelum rilis agar temuan development dapat dibedakan dari dependency runtime.
- Jangan mengabaikan advisory tanpa alasan tertulis dan pemeriksaan apakah jalur rentan digunakan.
