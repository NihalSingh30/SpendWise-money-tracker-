# SpendWise

Aplikasi keuangan pribadi untuk mahasiswa: mencatat transaksi, mengatur budget, dan melihat berapa yang masih aman dibelanjakan. Dibuat dengan Laravel 12, Blade, CSS biasa, dan PostgreSQL (Neon).

## Status halaman

| Halaman | Status |
|---|---|
| `/`, `/login`, `/register`, `/profile` | Selesai, memakai database |
| `/transactions` (catat, ubah, hapus, cari, filter) | Selesai, memakai database |
| `/categories` (kategori pribadi user) | Selesai, memakai database |
| `/admin/categories` (kategori bawaan) | Selesai, memakai database |
| `/admin` | Ringkasan jumlah total, memakai database |
| `/dashboard`, `/budgets` | Tampilan selesai, angkanya masih contoh |
| `/analytics`, `/spending-control`, `/admin/users`, `/admin/analytics` | Belum dibuat |

## Susunan kode

- `resources/views/layouts/app.blade.php`: kerangka halaman setelah login. Menunya ada di `partials/sidebar.blade.php`.
- `resources/views/layouts/guest.blade.php`: kerangka halaman publik.
- `app/Http/Controllers/TransactionController.php` dan `CategoryController.php`: pola CRUD yang bisa dicontoh untuk fitur berikutnya.
- `resources/views/components/`: bagian yang dipakai berulang, seperti status budget, format rupiah, dan input form.
- `public/css/app.css`: semua gaya. Warna utama diatur di bagian `:root`.
- `role:user` dan `role:admin` di `routes/web.php`: pembatas halaman menurut role.
- `lang/id/`: pesan error bahasa Indonesia.
