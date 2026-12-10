@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'bag' => 'default', 'useOld' => true])

@php
    $error = $errors->getBag($bag)->first($name);
    $id = 'f-' . preg_replace('/[^A-Za-z0-9_-]/', '', $name) . '-' . $bag;
    $current = $type === 'password' ? '' : ($useOld ? old($name, $value) : $value);
@endphp

<div>
    <label for="{{ $id }}" class="block text-sm font-medium text-gray-700">
        {{ $label }}@if ($attributes->get('required')) <span class="text-red-500">*</span>@endif
    </label>
    <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $current }}" {{ $attributes->class(['input mt-1', 'border-red-400' => $error]) }} @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error"
    @endif>
    @if ($error)
        <p id="{{ $id }}-error" class="mt-1 text-xs text-red-600">{{ $error }}</p>
    @elseif ($hint)
        <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
    @endif
</div>