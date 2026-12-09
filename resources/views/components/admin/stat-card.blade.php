@props(['label', 'value', 'icon' => 'chart-bar', 'hint' => null, 'href' => null, 'tone' => 'brand', 'trend' => null])

@php
    $tones = [
        'brand' => 'bg-brand-100 text-brand-700',
        'orange' => 'bg-orange-100 text-orange-700',
        'blue' => 'bg-sky-100 text-sky-700',
        'gray' => 'bg-gray-100 text-gray-600',
    ];
    $hintColor = ['up' => 'text-green-600', 'down' => 'text-red-600'][$trend] ?? 'text-gray-500';
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'flex items-start gap-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200' . ($href ? ' transition hover:shadow-md' : '')]) }}>
    <span class="rounded-lg p-2.5 {{ $tones[$tone] ?? $tones['brand'] }}">
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-6 w-6" />
    </span>
    <span class="min-w-0">
        <span class="block text-sm text-gray-500">{{ $label }}</span>
        <span class="mt-0.5 block text-2xl font-semibold text-gray-900">{{ $value }}</span>
        @if ($hint)
            <span class="mt-0.5 block text-xs {{ $hintColor }}">
                @if ($trend === 'up') &#9650; @elseif ($trend === 'down') &#9660; @endif
                {{ $hint }}
            </span>
        @endif
    </span>
</{{ $tag }}>