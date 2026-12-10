@props(['name', 'label', 'value' => null, 'rows' => 3, 'hint' => null, 'bag' => 'default'])

@php
    $error = $errors->getBag($bag)->first($name);
    $id = 'f-' . preg_replace('/[^A-Za-z0-9_-]/', '', $name) . '-' . $bag;
@endphp

<div>
    <label for="{{ $id }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" {{ $attributes->class(['input mt-1', 'border-red-400' => $error]) }} @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error"
    @endif>{{ old($name, $value) }}</textarea>
    @if ($error)
        <p id="{{ $id }}-error" class="mt-1 text-xs text-red-600">{{ $error }}</p>
    @elseif ($hint)
        <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
    @endif
</div>