@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
    <main class="auth-main" id="main-content" tabindex="-1">
        @include('partials.auth-aside')
        <section class="auth-card">
            <header>
                <h1>Buat akun</h1>
                <p>Mulai catat dan atur belanjamu.</p>
            </header>
            <form class="auth-form" action="{{ route('register.submit') }}" method="POST">
                @csrf
                <x-text-input name="name" label="Nama lengkap" autocomplete="name" maxlength="100" />
                <x-text-input name="email" label="Email" type="email" autocomplete="email" maxlength="255" placeholder="nama@kampus.ac.id" />
                <x-password-input name="password" label="Kata sandi" autocomplete="new-password" help="Minimal 8 karakter." />
                <x-password-input name="password_confirmation" label="Ulangi kata sandi" autocomplete="new-password" />
                <button class="button primary-button" type="submit">Daftar</button>
            </form>
            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </section>
    </main>
@endsection
