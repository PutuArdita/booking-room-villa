@props(['tone' => 'gray', 'dot' => true])

@php
    $tones = [
        'green' => 'bg-green-50 text-green-700 ring-green-600/20',
        'yellow' => 'bg-yellow-50 text-yellow-800 ring-yellow-600/20',
        'orange' => 'bg-orange-50 text-orange-700 ring-orange-600/20',
        'blue' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'red' => 'bg-red-50 text-red-700 ring-red-600/20',
        'gray' => 'bg-gray-100 text-gray-600 ring-gray-500/20',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset ' . ($tones[$tone] ?? $tones['gray'])]) }}>
    @if ($dot)
        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    @endif
    {{ $slot }}
</span>