# Arsitektur backend

Gunakan controller tipis per area `Public` dan `Admin`. Form Request untuk validasi kompleks; policy atau middleware mengatur akses. Tambahkan service/action bila ada logika yang layak dipisahkan. Model dan migrasi menunggu keputusan database.
