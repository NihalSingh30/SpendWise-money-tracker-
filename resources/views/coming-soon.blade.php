@extends('layouts.app')

@section('title', $title)

@section('content')
    <section class="card empty-state">
        <h1>{{ $title }}</h1>
        <p>Halaman ini belum selesai dibuat.</p>
        <a class="button" href="{{ route(auth()->user()->homeRoute()) }}">Kembali ke Ringkasan</a>
    </section>
@endsection
