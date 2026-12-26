@extends('layouts.app')

@section('title', 'User')

@section('content')
    <header class="page-heading">
        <div>
            <h1>User</h1>
            <p>Akun yang terdaftar di SpendWise. Data keuangannya tidak ditampilkan.</p>
        </div>
    </header>

    <form class="card" action="{{ route('admin.users') }}" method="GET" role="search">
        <div class="search-row">
            <div class="field"><label for="q">Cari user</label><input id="q" name="q" type="search" value="{{ $search }}" maxlength="255" placeholder="Nama atau email"></div>
            <button class="button primary-button" type="submit">Cari</button>
        </div>
    </form>

    @if ($users->isEmpty())
        <section class="card empty-state">
            <h2>{{ $search === '' ? 'Belum ada user' : 'User tidak ditemukan' }}</h2>
            <p>{{ $search === '' ? 'User akan muncul di sini setelah mendaftar.' : 'Coba kata pencarian lain.' }}</p>
            @if ($search !== '') <a class="button" href="{{ route('admin.users') }}">Tampilkan semua</a> @endif
        </section>
    @else
        <section class="card" aria-labelledby="users-title">
            <header class="card-heading">
                <div><h2 id="users-title">Daftar user</h2><p>{{ number_format($users->total(), 0, ',', '.') }} user</p></div>
                @if ($search !== '') <a href="{{ route('admin.users') }}">Tampilkan semua</a> @endif
            </header>
            <div class="table-scroll">
                <table class="data-table user-table stack-table">
                    <thead><tr><th scope="col">Nama</th><th scope="col">Email</th><th scope="col">Terdaftar</th></tr></thead>
                    <tbody>
                        @foreach ($users as $listedUser)
                            <tr>
                                <th scope="row" class="wide">{{ $listedUser->name }}</th>
                                <td class="wide">{{ $listedUser->email }}</td>
                                <td class="wide">{{ $listedUser->created_at?->translatedFormat('j M Y') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $users->links('partials.pagination') }}
        </section>
    @endif
@endsection
