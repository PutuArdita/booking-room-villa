@props(['name', 'label', 'hint' => null, 'bag' => 'default'])

@php
    $error = $errors->getBag($bag)->first($name);
    $id = 'f-' . preg_replace('/[^A-Za-z0-9_-]/', '', $name) . '-' . $bag;
@endphp

<div>
    <label for="{{ $id }}" class="block text-sm font-medium text-gray-700">
        {{ $label }}@if ($attributes->get('required')) <span class="text-red-500">*</span>@endif
    </label>
    <select id="{{ $id }}" name="{{ $name }}"
            {{ $attributes->class(['input mt-1', 'border-red-400' => $error]) }}
            @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>
        {{ $slot }}
    </select>
    @if ($error)
        <p id="{{ $id }}-error" class="mt-1 text-xs text-red-600">{{ $error }}</p>
    @elseif ($hint)
        <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
    @endif
</div>
