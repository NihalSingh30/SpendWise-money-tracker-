{{-- Isi <head> yang sama untuk semua halaman --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — SpendWise</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    {{-- Tema dipasang sebelum halaman digambar, supaya mode gelap tidak berkedip putih dulu. --}}
    <script>
        try { if (localStorage.getItem('theme') === 'dark') { document.documentElement.dataset.theme = 'dark'; } } catch (error) {}
    </script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
