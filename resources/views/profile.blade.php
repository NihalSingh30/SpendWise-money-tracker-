@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Profil</h1>
            <p>Ubah nama, email, dan kata sandi akunmu.</p>
        </div>
    </header>
    <div class="card-grid">
        <section class="card" aria-labelledby="personal-title">
            <h2 id="personal-title">Informasi pribadi</h2>
            <form class="form-stack" action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <x-text-input name="name" label="Nama lengkap" :value="$user->name" autocomplete="name" maxlength="100" />
                <x-text-input name="email" label="Email" type="email" :value="$user->email" autocomplete="email" maxlength="255" />
                <button class="button primary-button" type="submit">Simpan perubahan</button>
            </form>
        </section>
        <section class="card" aria-labelledby="password-title">
            <h2 id="password-title">Ganti kata sandi</h2>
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
