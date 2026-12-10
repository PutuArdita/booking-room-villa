@props(['label'])

<label {{ $attributes->merge(['class' => 'block text-xs font-medium text-gray-500']) }}>
    {{ $label }}
    <span class="mt-1 block">{{ $slot }}</span>
</label>