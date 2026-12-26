<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — SpendWise</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Langsung ke isi</a>
    <header class="guest-header">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark"><x-icon name="brand" /></span>SpendWise</a>
        @yield('header-actions')
    </header>
    @yield('content')
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
