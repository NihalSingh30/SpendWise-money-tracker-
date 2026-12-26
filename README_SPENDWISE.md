# SpendWise

Aplikasi keuangan pribadi untuk mahasiswa: mencatat transaksi, mengatur budget, dan melihat berapa yang masih aman dibelanjakan. Dibuat dengan Laravel 12, Blade, CSS biasa, dan PostgreSQL (Neon).

## Status halaman

| Halaman | Status |
|---|---|
| `/`, `/login`, `/register`, `/profile` | Selesai, memakai database |
| `/transactions` (catat, ubah, hapus, cari, filter, kalender) | Selesai, memakai database |
| `/categories` (kategori pribadi user) | Selesai, memakai database |
| `/admin/categories` (kategori bawaan) | Selesai, memakai database |
| `/admin` | Selesai, memakai database |
| `/budgets` (budget bulanan dan per kategori) | Selesai, memakai database |
| `/spending-control` (Cek belanja) | Selesai, memakai database |
| `/dashboard` (batas harian, prediksi, peringatan, saldo) | Selesai, memakai database |
| `/analytics` (grafik pengeluaran dan perbandingan) | Selesai, memakai database |
| `/admin/users`, `/admin/analytics` | Selesai, memakai database |

## Susunan kode

- `resources/views/layouts/app.blade.php`: kerangka halaman setelah login. Menunya ada di `partials/sidebar.blade.php`.
- `resources/views/layouts/guest.blade.php`: kerangka halaman publik.
- `app/Http/Controllers/TransactionController.php` dan `CategoryController.php`: pola CRUD yang bisa dicontoh untuk fitur berikutnya.
- `app/Services/BudgetSummary.php`: semua rumus budget, batas harian, prediksi, peringatan, dan Cek belanja.
- `app/Services/SpendingReport.php`: data grafik dan halaman Analisis.
- `resources/views/components/`: bagian yang dipakai berulang, seperti status budget, format rupiah, dan input form.
- `public/css/app.css`: semua gaya. Warna utama diatur di bagian `:root`.
- `role:user` dan `role:admin` di `routes/web.php`: pembatas halaman menurut role.
- `lang/id/`: pesan error bahasa Indonesia.
