@php use App\Support\SpendWisePreview as P; @endphp
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>SpendWise</title><link rel="stylesheet" href="{{ asset('css/minimal.css') }}"></head>
<body class="public-body">
<header class="public-header"><a class="brand" href="{{ P::url('landing') }}"><span class="brand-icon">@include('ui.icon',['icon'=>'brand'])</span>SpendWise</a>
<a class="button" href="{{ P::url($page==='landing'?'login':'dashboard') }}">{{ $page==='landing'?'Masuk':'Lihat demo' }}</a></header>
<main class="public-main">
@if($page==='landing')
<div class="landing-copy"><div class="eyebrow blue">KEUANGAN PRIBADI</div><h1>Lebih jelas mengatur uang bulanan.</h1>
<p>Catat pemasukan dan pengeluaran, atur budget, lalu lihat berapa yang masih aman untuk dibelanjakan hari ini.</p>
<div class="form-actions"><a class="button primary" href="{{ P::url('register') }}">Daftar</a><a class="button" href="{{ P::url('dashboard') }}">Jelajahi demo</a></div></div>
<section class="card landing-sample"><div class="muted">Ringkasan demo</div><h2>Masih aman dibelanjakan hari ini</h2><div class="daily-amount">Rp45.000</div><p>Contoh batas belanja harian</p>
<div class="progress"><span style="width:42%"></span></div><div class="row-between muted"><span>Budget bulanan</span><span>42% terpakai</span></div></section>
@else
<section class="card auth-card"><div class="eyebrow blue">SPENDWISE</div><h1>{{ $page==='register'?'Buat akun':'Masuk' }}</h1><p>{{ $page==='register'?'Isi data untuk mencoba alur pendaftaran.':'Masuk ke ruang demo keuangan.' }}</p>
@if($errors->any())<div class="errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form class="stack" method="post" action="{{ route('preview.action',$page) }}">@csrf
@if($page==='register')<label>Nama<input name="name" required value="{{ old('name') }}"></label>@endif
<label>Email<input name="email" type="email" required value="{{ old('email') }}"></label>
<label>Kata sandi<input name="password" type="password" minlength="8" required></label>
@if($page==='register')<label>Konfirmasi kata sandi<input name="password_confirmation" type="password" required></label>@endif
<button class="button primary">{{ $page==='register'?'Daftar':'Masuk' }}</button></form>
<p class="muted">Form demo. Akun dan kata sandi belum disimpan.</p>
<a class="text-link" href="{{ P::url($page==='register'?'login':'register') }}">{{ $page==='register'?'Sudah punya akun? Masuk':'Belum punya akun? Daftar' }}</a>
</section>
@endif
</main></body></html>
