{{-- Notifikasi setelah user melakukan aksi. Hilang sendiri, dan bisa ditutup lewat tombol X. --}}
@php
    $failed = session('error');
    if (! $failed && $errors->any()) {
        $failed = $errors->count() === 1 ? $errors->first() : 'Periksa lagi isian yang ditandai merah.';
    }
@endphp

<div class="toasts">
    @if (session('status'))
        <div class="toast toast--success" role="status" data-toast="3">
            <span class="toast-icon"><x-icon name="check" /></span>
            <p><strong>Berhasil</strong>{{ session('status') }}</p>
            <button class="icon-button" type="button" aria-label="Tutup notifikasi" data-toast-close><x-icon name="close" /></button>
        </div>
    @endif
    @if ($failed)
        <div class="toast toast--error" role="alert" data-toast="5">
            <span class="toast-icon"><x-icon name="alert" /></span>
            <p><strong>Gagal</strong>{{ $failed }}</p>
            <button class="icon-button" type="button" aria-label="Tutup notifikasi" data-toast-close><x-icon name="close" /></button>
        </div>
    @endif
</div>
