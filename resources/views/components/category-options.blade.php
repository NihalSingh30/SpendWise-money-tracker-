@props(['categories', 'selected' => null])

@foreach (['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $type => $label)
    @if (isset($categories[$type]))
        <optgroup label="{{ $label }}" data-for-type="{{ $type }}">
            @foreach ($categories[$type] as $category)
                <option value="{{ $category->id }}" @selected((string) $selected === (string) $category->id)>{{ $category->optionLabel() }}</option>
            @endforeach
        </optgroup>
    @endif
@endforeach
