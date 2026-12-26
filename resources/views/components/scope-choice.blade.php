@props(['selected', 'legend' => 'Berlaku untuk'])

<fieldset>
    <legend>{{ $legend }}</legend>
    <div class="choice-group">
        @foreach (['month' => 'Bulan ini saja', 'onward' => 'Bulan ini dan seterusnya'] as $value => $label)
            <label class="check-field"><input type="radio" name="scope" value="{{ $value }}" @checked($selected === $value) required> {{ $label }}</label>
        @endforeach
    </div>
    @error('scope') <p class="field-error">{{ $message }}</p> @enderror
</fieldset>
