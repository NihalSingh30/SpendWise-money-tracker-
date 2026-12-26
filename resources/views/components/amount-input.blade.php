@props(['name', 'label', 'value' => null])

{{-- Titik ribuan ditambahkan saat mengetik (lihat app.js) dan dibuang lagi oleh plainAmount() di Controller. --}}
@php
    $value = old($name, $value);
    $value = is_numeric($value) && (int) $value == $value ? number_format((int) $value, 0, ',', '.') : $value;
@endphp
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="text" inputmode="numeric" autocomplete="off" maxlength="15" placeholder="0" value="{{ $value }}" required data-amount-input @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
    @error($name) <p class="field-error" id="{{ $name }}-error">{{ $message }}</p> @enderror
</div>
