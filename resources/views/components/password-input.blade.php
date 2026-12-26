@props(['name', 'label', 'autocomplete', 'help' => null])

@php($id = str_replace('_', '-', $name))
<div class="field">
    <label for="{{ $id }}">{{ $label }}</label>
    <div class="password-field">
        <input id="{{ $id }}" name="{{ $name }}" type="password" autocomplete="{{ $autocomplete }}" required @error($name) aria-invalid="true" @enderror aria-describedby="{{ $id }}-note">
        <button type="button" aria-label="Tampilkan {{ mb_strtolower($label) }}" aria-controls="{{ $id }}" aria-pressed="false" data-password-toggle><x-icon name="eye" /><x-icon name="eye-off" /></button>
    </div>
    <div id="{{ $id }}-note">
        @if ($errors->has($name))
            <p class="field-error">{{ $errors->first($name) }}</p>
        @elseif ($help)
            <p class="form-note">{{ $help }}</p>
        @endif
    </div>
</div>
