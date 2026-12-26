<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body>
    <a class="skip-link" href="#main-content">Langsung ke isi</a>
    @include('partials.toasts')
    <header class="guest-header">
        <a class="brand" href="{{ route('home') }}"><img class="brand-mark" src="{{ asset('images/logo.png') }}" alt="" width="40" height="40">SpendWise</a>
        <div class="guest-tools">
            <x-theme-toggle />
            @yield('header-actions')
        </div>
    </header>
    @yield('content')
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
