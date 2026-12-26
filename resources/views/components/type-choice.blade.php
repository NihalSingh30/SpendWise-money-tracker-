@props(['legend', 'selected'])

{{-- Elemen dengan data-for-type="expense" atau "income" di form yang sama ikut menyesuaikan pilihan ini (lihat app.js). --}}
<fieldset>
    <legend>{{ $legend }}</legend>
    <div class="choice-group">
        @foreach (['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $value => $label)
            <label class="check-field"><input type="radio" name="type" value="{{ $value }}" @checked($selected === $value) required> {{ $label }}</label>
        @endforeach
    </div>
    @error('type') <p class="field-error">{{ $message }}</p> @enderror
</fieldset>
