@props(['name', 'label', 'type' => 'text', 'value' => '', 'required' => true])

<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @required($required) @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror {{ $attributes }}>
    @error($name) <p class="field-error" id="{{ $name }}-error">{{ $message }}</p> @enderror
</div>
