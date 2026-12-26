@extends('ui.layout')
@section('title','Profil')
@section('content')
<div class="page-heading"><div><h1>Profil</h1><p>Kelola informasi akun demo.</p></div></div>
<section class="card form-card"><h2>Informasi pribadi</h2><form class="stack" method="post" action="{{ route('preview.action','profile-save') }}">@csrf
<label>Nama<input name="name" required value="{{ old('name',$data['name']) }}"></label>
<label>Email<input name="email" type="email" required value="{{ old('email',$data['email']) }}"></label>
<button class="button primary">Simpan profil</button></form></section>
<section class="card form-card"><h2>Ganti kata sandi</h2><form class="stack" method="post" action="{{ route('preview.action','password-demo') }}">@csrf
<label>Kata sandi baru<input type="password" name="password" minlength="8" required></label>
<label>Konfirmasi kata sandi<input type="password" name="password_confirmation" required></label><button class="button">Periksa formulir</button>
<p class="muted">Kata sandi tidak disimpan dalam mode demo.</p></form></section>
<form method="post" action="{{ route('preview.action','logout') }}">@csrf<button class="button">Keluar dan reset demo</button></form>
@endsection
