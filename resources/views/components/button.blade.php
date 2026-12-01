{{-- @props(['variant' => 'primary', 'href' => null, 'type' => 'submit'])

@php
$classes = 'inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold transition
focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 disabled:opacity-50 ' .
match ($variant) {
'secondary' => 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50',
'danger' => 'bg-red-600 text-white hover:bg-red-700',
default => 'bg-brand-600 text-white hover:bg-brand-700',
};
@endphp

@if ($href)
<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif --}}

@props(['variant' => 'primary', 'href' => null, 'type' => 'submit'])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 text-sm font-reguler transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 disabled:opacity-50';

    $variantClasses = match ($variant) {
        // Varian secondary: tanpa background/kotak, hanya teks + garis bawah animasi
        'secondary' => 'group relative py-2 px-1 text-gray-700 hover:text-brand-600 after:content-[\'\'] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:h-[2px] after:w-6 after:bg-brand-600 after:transition-all after:duration-300 hover:after:w-full',

        'cta' => 'px-6 py-2.5 border rounded-none border-brand-600 bg-transparent text-brand-600 hover:bg-brand-700 hover:text-white',
        'danger' => 'px-5 py-2.5 bg-red-600 text-white hover:bg-red-700',
        default => 'px-5 py-2.5 bg-brand-600 text-white hover:bg-brand-700 rounded-sm',
    };

    $classes = $baseClasses . ' ' . $variantClasses;
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif