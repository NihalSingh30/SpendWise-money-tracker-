@extends('layouts.guest')

@section('content')
    <main class="error-main" id="main-content" tabindex="-1">
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <a class="button primary-button" href="{{ route('home') }}">Kembali ke beranda</a>
    </main>
@endsection
