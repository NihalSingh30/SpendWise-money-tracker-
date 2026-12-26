@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <main class="auth-main" id="main-content" tabindex="-1">
        <section class="card auth-card">
            <header>
                <h1>Masuk ke akunmu</h1>
                <p>Lihat berapa yang masih aman dibelanjakan hari ini.</p>
            </header>
            @if (session('status'))
                <p class="message message--success" role="status">{{ session('status') }}</p>
            @endif
            <form class="auth-form" action="{{ route('login.submit') }}" method="POST">
                @csrf
                <x-text-input name="email" label="Email" type="email" autocomplete="email" maxlength="255" placeholder="nama@kampus.ac.id" />
                <x-password-input name="password" label="Kata sandi" autocomplete="current-password" />
                <label class="check-field"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Ingat saya di perangkat ini</label>
                <button class="button primary-button" type="submit">Masuk</button>
            </form>
            <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
        </section>
    </main>
@endsection
