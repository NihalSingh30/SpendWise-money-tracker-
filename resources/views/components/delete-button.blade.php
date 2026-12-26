@props(['id', 'action', 'title', 'blocked' => null])

{{-- Hapus selalu meminta konfirmasi. Isi slot dipakai sebagai penjelasan di dialog. --}}
{{-- Kalau "blocked" diisi, dialog hanya menjelaskan kenapa datanya tidak bisa dihapus. --}}
<button class="button danger-button" type="button" aria-label="{{ $title }}" data-modal-open="{{ $id }}"><x-icon name="trash" /> Hapus</button>
<dialog class="dialog" id="{{ $id }}" aria-labelledby="{{ $id }}-title">
    <h2 id="{{ $id }}-title">{{ $blocked ? 'Belum bisa dihapus' : $title.'?' }}</h2>
    <p class="dialog-text">{{ $blocked ?? $slot }}</p>
    @if ($blocked)
        <div class="dialog-actions"><button class="button primary-button" type="button" data-modal-close>Mengerti</button></div>
    @else
        <form class="dialog-actions" action="{{ $action }}" method="POST">
            @csrf
            @method('DELETE')
            {{ $fields ?? '' }}
            <button class="button" type="button" data-modal-close>Batal</button>
            <button class="button danger-button danger-button--solid" type="submit">Ya, hapus</button>
        </form>
    @endif
</dialog>
