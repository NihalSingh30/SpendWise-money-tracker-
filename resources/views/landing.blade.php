<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SpendWise membantu mahasiswa mencatat transaksi, mengatur anggaran, dan merencanakan belanja.">
    <title>SpendWise — Pengelolaan keuangan pribadi</title>
    @include('partials.theme-assets')
</head>
<body>
    <header class="login-header">
        <a class="brand" href="{{ route('welcome') }}"><span class="brand-mark"><x-icon name="brand" /></span>SpendWise</a>
        <div class="header-actions">
            @include('partials.theme-toggle')
            <a class="button" href="{{ route('login') }}">Masuk</a>
        </div>
    </header>
    <main class="landing-main">
        <section class="landing-hero">
            <div>
                <h1>Tahu ke mana uangmu pergi.</h1>
                <p>Catat pengeluaran, atur anggaran, dan cari tahu berapa yang masih bisa kamu belanjakan sampai akhir bulan.</p>
                <div class="landing-actions">
                    <a class="button primary-button" href="{{ route('login', ['mode' => 'register']) }}">Mulai atur keuangan <x-icon name="arrow" /></a>
                    <a class="text-button" href="{{ route('dashboard') }}">Lihat demo</a>
                </div>
            </div>
            <dl class="metric-card balance-card">
                <dt><span class="metric-icon"><x-icon name="chart" /></span> Contoh batas harian</dt>
                <dd class="stat-value">Rp162.857</dd>
                <dd class="stat-note">7 hari tersisa dalam bulan ini</dd>
            </dl>
        </section>
        <section class="landing-features" aria-labelledby="landing-flow">
            <h2 id="landing-flow">Cara kerja SpendWise</h2>
            <div>
                <article class="panel"><span class="metric-icon metric-icon--income"><x-icon name="transactions" /></span><h3>Catat transaksi</h3><p>Kelompokkan pemasukan dan pengeluaran agar mudah ditelusuri.</p></article>
                <article class="panel"><span class="metric-icon metric-icon--budget"><x-icon name="wallet" /></span><h3>Tentukan anggaran</h3><p>Lihat sisa anggaran bulanan dan batas pengeluaran harianmu.</p></article>
                <article class="panel"><span class="metric-icon metric-icon--expense"><x-icon name="report" /></span><h3>Cek rencana pembelian</h3><p>Lihat dampak pembelian pada sisa anggaran sebelum membelanjakan uang.</p></article>
            </div>
        </section>
    </main>
    <footer class="login-footer"><p>© {{ now()->year }} SpendWise</p></footer>
</body>
</html>
