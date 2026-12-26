@props(['legend', 'selected'])

<fieldset>
    <legend>{{ $legend }}</legend>
    <div class="choice-group">
        @foreach (['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $value => $label)
            <label class="check-field"><input type="radio" name="type" value="{{ $value }}" @checked($selected === $value) required> {{ $label }}</label>
        @endforeach
    </div>
    @error('type') <p class="field-error">{{ $message }}</p> @enderror
</fieldset>
