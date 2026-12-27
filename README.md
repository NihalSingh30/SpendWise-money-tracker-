<img src="public/images/logo.png" alt="Logo SpendWise" width="96">

# SpendWise

**Know where your money goes. Know what you can afford.**

SpendWise adalah website pengelolaan keuangan pribadi untuk mahasiswa dengan budget bulanan terbatas. SpendWise tidak hanya mencatat uang masuk dan keluar, tetapi juga menghitung berapa yang masih aman dibelanjakan hari ini.

**Buka website:** https://spend-wise-money-tracker.vercel.app

## Latar belakang

Banyak orang tahu berapa sisa uangnya, tetapi tidak tahu berapa yang masih boleh dibelanjakan supaya cukup sampai akhir bulan. SpendWise membantu dengan cara:

- menghitung batas belanja harian dari budget,
- memperkirakan total pengeluaran sampai akhir bulan,
- memberi peringatan sebelum budget habis,
- menilai dampak suatu pembelian sebelum uangnya dipakai.

## Fitur

### User

| Fitur | Fungsi |
|---|---|
| Dashboard | Melihat batas belanja hari ini, sisa budget, prediksi, saldo, dan peringatan |
| Transaksi | Mencatat, mengubah, dan menghapus pemasukan atau pengeluaran, lewat kalender atau daftar dengan filter |
| Budget | Mengatur budget bulanan dan membaginya ke beberapa kategori |
| Kategori | Memakai kategori bawaan atau membuat kategori pribadi |
| Analisis | Melihat grafik pengeluaran harian, mingguan, dan bulanan |
| Cek belanja | Mengecek apakah suatu barang aman dibeli: Aman, Pertimbangkan, atau Tidak aman |
| Profil | Mengubah nama, email, dan kata sandi |

Tampilannya bisa dipakai di laptop dan HP, dengan mode terang dan gelap.

### Admin

- Mengelola kategori bawaan untuk semua user.
- Melihat daftar user dan statistik pemakaian.
- Tidak bisa melihat transaksi, saldo, atau budget milik user.

## Cara kerja

1. User mendaftar, lalu mengatur budget bulanan.
2. User mencatat pemasukan dan pengeluaran.
3. SpendWise menghitung batas harian, prediksi, dan status budget.
4. User mengecek rencana pembelian sebelum membeli.

Batas belanja hari ini dihitung seperti ini:

```text
Batas hari ini = (sisa budget + belanja hari ini − tagihan yang belum dibayar) / sisa hari
```

Contoh: sisa budget Rp750.000, belum belanja hari ini, tidak ada tagihan, dan bulan tersisa 15 hari. Batas hari ini adalah Rp750.000 / 15 = **Rp50.000**.

SpendWise tidak terhubung ke bank atau e-wallet. Semua transaksi dicatat sendiri oleh user.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Tampilan | Blade, Bootstrap 5.3, CSS, JavaScript |
| Database | PostgreSQL (Neon) |
| Hosting | Vercel |
| Pengujian | PHPUnit |

## Struktur database

| Tabel | Isi |
|---|---|
| `users` | Akun user dan admin |
| `categories` | Kategori bawaan dan kategori pribadi user |
| `transactions` | Pemasukan dan pengeluaran |
| `budgets` | Budget bulanan |
| `category_budgets` | Pembagian budget ke tiap kategori |

```mermaid
erDiagram
    users ||--o{ transactions : mencatat
    users ||--o{ budgets : mengatur
    users |o--o{ categories : membuat
    categories ||--o{ transactions : mengelompokkan
    budgets ||--o{ category_budgets : dibagi
    categories ||--o{ category_budgets : dibatasi
```

## Menjalankan di komputer sendiri

Yang dibutuhkan: PHP 8.2 atau lebih baru dengan ekstensi `pdo_pgsql`, Composer, dan database PostgreSQL.

1. Ambil project dan pasang library:

   ```bash
   git clone https://github.com/NihalSingh30/SpendWise-money-tracker-.git
   cd SpendWise-money-tracker-
   composer install
   ```

2. Salin `.env.example` menjadi `.env`, lalu buat kunci aplikasi:

   ```bash
   php artisan key:generate
   ```

3. Isi bagian `DB_` di `.env` dengan data database PostgreSQL milikmu. Isi juga `ADMIN_EMAIL` dan `ADMIN_PASSWORD` untuk membuat akun admin.

4. Buat tabel dan data awal, lalu jalankan:

   ```bash
   php artisan migrate --seed
   php artisan serve
   ```

5. Buka http://localhost:8000.


## Pengujian

```bash
php artisan test
```
