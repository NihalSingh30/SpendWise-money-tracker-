@php
    use App\Support\SpendWisePreview as P;
    $admin = str_starts_with($page, 'admin');
    $nav = $admin
        ? ['admin'=>'Ringkasan','admin-users'=>'User','admin-categories'=>'Kategori','admin-analytics'=>'Statistik']
        : ['dashboard'=>'Ringkasan','transactions'=>'Transaksi','budgets'=>'Budget','analytics'=>'Analisis','spending-control'=>'Cek belanja','profile'=>'Profil'];
    $icons = ['dashboard'=>'grid','transactions'=>'arrows','budgets'=>'wallet','analytics'=>'chart','spending-control'=>'check','profile'=>'user','admin'=>'grid','admin-users'=>'user','admin-categories'=>'tag','admin-analytics'=>'chart'];
@endphp
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') · SpendWise</title>
<link rel="stylesheet" href="{{ asset('css/minimal.css') }}">
</head>
<body>
<a class="skip" href="#content">Langsung ke isi</a>
<div class="shell">
<aside class="sidebar">
    <a class="brand" href="{{ P::url($admin ? 'admin' : 'dashboard') }}"><span class="brand-icon">@include('ui.icon',['icon'=>'brand'])</span>SpendWise</a>
    <div class="nav-label">{{ $admin ? 'ADMINISTRASI' : 'RUANG PRIBADI' }}</div>
    <nav aria-label="Navigasi utama">
    @foreach($nav as $key=>$label)
        @php $active = $page === $key || ($key === 'transactions' && str_starts_with($page,'transaction-')); @endphp
        <a class="nav-item {{ $active ? 'active' : '' }}" href="{{ P::url($key) }}" @if($active) aria-current="page" @endif>
            @include('ui.icon',['icon'=>$icons[$key]]) {{ $label }}
        </a>
    @endforeach
    </nav>
    <div class="side-bottom">
        <a href="{{ P::url($admin ? 'dashboard' : 'admin') }}" class="switch-link">{{ $admin ? 'Lihat demo pengguna' : 'Lihat demo admin' }} <span>↗</span></a>
        <a class="person" href="{{ P::url('profile') }}"><span class="avatar">{{ mb_substr($data['name'],0,1) }}</span><span><strong>{{ $admin ? 'Admin demo' : $data['name'] }}</strong><small>{{ $admin ? 'Administrasi' : 'Akun pribadi' }}</small></span></a>
    </div>
</aside>
<div class="workspace">
    <div class="topbar">
        <details class="mobile-menu"><summary aria-label="Buka menu">@include('ui.icon',['icon'=>'menu']) Menu</summary>
        <nav aria-label="Menu seluler">
        @foreach($nav as $key=>$label)<a href="{{ P::url($key) }}">{{ $label }}</a>@endforeach
        <a href="{{ P::url($admin ? 'dashboard' : 'admin') }}">{{ $admin ? 'Demo pengguna' : 'Demo admin' }}</a>
        </nav></details>
        <span class="top-context">{{ $admin ? 'Administrasi' : 'Keuangan pribadi' }}</span>
        <span class="demo-label"><i></i> Mode demo</span>
    </div>
    <main id="content" class="content">
        @if(session('notice')) <div class="notice" role="status">{{ session('notice') }}</div> @endif
        @if($errors->any()) <div class="errors" role="alert"><strong>Periksa kembali isian.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
        @yield('content')
    </main>
</div>
</div>
@if(!$admin && $page !== 'transaction-create') <a class="mobile-record" href="{{ P::url('transaction-create') }}">@include('ui.icon',['icon'=>'plus']) Catat transaksi</a> @endif
</body>
</html>
