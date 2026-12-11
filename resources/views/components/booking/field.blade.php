@props(['name', 'label', 'icon' => null, 'type' => 'text', 'hint' => null, 'value' => null])

@php($error = $errors->first($name))

<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-gray-700">
        {{ $label }}@if ($attributes->get('required')) <span class="text-red-500">*</span>@endif
    </label>
    <div class="relative">
        @if ($icon)
            <x-dynamic-component :component="'heroicon-o-' . $icon"
                class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" />
        @endif
        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}"
               {{ $attributes->class(['input', 'pl-10' => $icon, 'border-red-400' => $error]) }}
               @if ($error) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif>
    </div>
    @if ($error)
        <p id="{{ $name }}-error" class="mt-1 text-xs text-red-600">{{ $error }}</p>
    @elseif ($hint)
        <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
    @endif
</div>
