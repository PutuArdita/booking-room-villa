@props(['name', 'label', 'hint' => null])

@php($id = 'f-' . preg_replace('/[^A-Za-z0-9_-]/', '', $name))

<div>
    <label for="{{ $id }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    <input id="{{ $id }}" type="file" name="{{ $name }}" {{ $attributes->class(['mt-1 block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm text-gray-600 file:mr-4 file:cursor-pointer file:border-0 file:bg-brand-50 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-brand-700 hover:file:bg-brand-100']) }}>
    @if ($hint)
        <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
    @endif
</div>