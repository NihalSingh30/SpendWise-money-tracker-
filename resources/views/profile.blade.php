@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Profil</h1>
            <p>Ubah nama, email, dan kata sandi akunmu.</p>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="button danger-button" type="submit"><x-icon name="logout" /> Keluar dari akun</button>
        </form>
    </header>
    <div class="card-grid">
        <div class="profile-side">
            <section class="card profile-card" aria-label="Akunmu">
                <span class="avatar" aria-hidden="true">{{ $user->initials() }}</span>
                <div>
                    <p class="profile-name">{{ $user->name }}</p>
                    <p>{{ $user->email }}</p>
                    @if ($user->created_at)
                        <p>Bergabung sejak {{ $user->created_at->translatedFormat('j F Y') }}</p>
                    @endif
                </div>
            </section>
            <section class="card" aria-labelledby="personal-title">
                <header class="card-title"><x-icon-tile name="user" /><div><h2 id="personal-title">Informasi pribadi</h2><p class="form-note">Email ini dipakai untuk masuk.</p></div></header>
                <form class="form-stack" action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <x-text-input name="name" label="Nama lengkap" :value="$user->name" autocomplete="name" maxlength="100" />
                    <x-text-input name="email" label="Email" type="email" :value="$user->email" autocomplete="email" maxlength="255" />
                    <button class="button primary-button" type="submit">Simpan perubahan</button>
                </form>
            </section>
        </div>
        <section class="card" aria-labelledby="password-title">
            <header class="card-title"><x-icon-tile name="lock" /><div><h2 id="password-title">Ganti kata sandi</h2><p class="form-note">Isi hanya kalau ingin menggantinya.</p></div></header>
            <form class="form-stack" action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')
                <x-password-input name="current_password" label="Kata sandi saat ini" autocomplete="current-password" />
                <x-password-input name="password" label="Kata sandi baru" autocomplete="new-password" help="Minimal 8 karakter." />
                <x-password-input name="password_confirmation" label="Ulangi kata sandi baru" autocomplete="new-password" />
                <button class="button primary-button" type="submit">Ganti kata sandi</button>
            </form>
        </section>
    </div>
@endsection
