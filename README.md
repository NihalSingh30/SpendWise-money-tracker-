# SpendWise

Prototipe antarmuka pengelolaan keuangan pribadi dengan Laravel 12, PHP 8.2+, Blade, CSS, dan JavaScript biasa. Tidak memerlukan Node atau proses build frontend.

## Menjalankan lokal

1. Jalankan `composer install`.
2. Salin `.env.example` menjadi `.env`.
3. Jalankan `php artisan key:generate`.
4. Jalankan `php artisan serve`, lalu buka alamat yang ditampilkan.

Halaman awal menyediakan tautan **Jelajahi demo**. Dashboard juga dapat dibuka di `/dashboard`. Pilih **Lihat demo admin** di sidebar untuk melihat halaman administrasi.

## Cakupan prototipe

- Landing, formulir masuk dan daftar, dashboard, transaksi, budget, analisis, cek belanja, profil, dan tampilan admin.
- Transaksi, kategori, budget, serta profil demo dapat diubah selama sesi browser berlangsung. Keluar dari profil mereset demo.
- Perhitungan batas harian, tagihan, prediksi, dan status berada di `app/Support/SpendWisePreview.php`.
- Form masuk, daftar, dan perubahan kata sandi adalah simulasi antarmuka. Belum ada akun nyata atau integrasi database.

## Tahap berikutnya

Hubungkan formulir dan data ke model serta layanan aplikasi ketika integrasi backend dimulai. Supabase menggunakan PostgreSQL. Dokumen requirements v3 masih menetapkan MySQL dan mencatat bahwa penggunaan PostgreSQL memerlukan persetujuan dosen.

## Pemeriksaan

Jalankan `php artisan test` setelah memasang dependensi pengembangan dengan `composer install`.
