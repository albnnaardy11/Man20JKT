# Aturan AI Coding Agent

## Prinsip
- Audit file dan status proyek sebelum mengubahnya; pertahankan pekerjaan yang ada.
- Ikuti Laravel MVC dan Vue 3 Composition API dengan `<script setup>`.
- Jangan mengubah Laravel, database, `.env`, atau teknologi utama tanpa persetujuan.
- Buat abstraksi hanya bila ada tanggung jawab nyata.

## Efisiensi dan perubahan
- Baca hanya bagian yang relevan. Jangan mencetak file besar tanpa alasan.
- Sebelum mengubah file, pahami fungsi dan dependensi terkait.
- Diagnosis kegagalan sebelum mencoba lagi; jangan mengulang perintah buta.
- Jangan menambah Pinia atau dependensi lain tanpa kebutuhan.

## Standar dan keamanan
- Gunakan naming konsisten, validasi input dan otorisasi untuk fitur.
- Jangan menaruh secret di source atau menampilkan `.env`.
- Jangan menghapus proteksi untuk mengatasi error.
- Pertahankan database agnostik; tidak ada migrasi sebelum pilihan database.

## Verifikasi
- Jalankan pemeriksaan sintaks/build relevan setelah perubahan.
- Pisahkan hasil yang berhasil, gagal, belum diuji, dan terhambat.
- Jangan menyebut fitur tersedia sebelum benar-benar dapat dijalankan.
