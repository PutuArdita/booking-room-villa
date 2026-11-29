@php
    $mobile = $mobile ?? false;
    $types = $navRoomTypes ?? collect();
    $routeType = request()->route('roomType');
    $currentSlug = is_object($routeType) ? $routeType->slug : null;
    $roomsActive = request()->routeIs('rooms.*');

    $before = [
        [route('home'), __('Beranda'), request()->routeIs('home')],
    ];
    $after = [
        [route('facilities.index'), __('Fasilitas'), request()->routeIs('facilities.*')],
        [route('gallery.index'), __('Galeri'), request()->routeIs('gallery.*')],
        [route('contact.index'), __('Kontak'), request()->routeIs('contact.*')],
    ];
@endphp

@foreach ($before as [$url, $label, $active])
    <a href="{{ $url }}" @class(['nav-link', 'is-active' => $active])>{{ $label }}</a>
@endforeach

{{-- Kamar: tautan ke semua kamar + dropdown tipe --}}
{{-- Kamar: satu tautan (label + panah), hover membuka daftar tipe --}}
<div data-dropdown @class(['relative' => !$mobile])>
    <a href="{{ route('rooms.index') }}" data-dropdown-toggle aria-haspopup="true" aria-expanded="false" @class([
        'nav-link inline-flex items-center gap-1',
        'is-active' => $roomsActive,
        'w-full justify-between' => $mobile,
    ])>
        {{ __('Kamar') }}
        <x-heroicon-o-chevron-down class="h-4 w-4" />
    </a>

    <div data-dropdown-panel @class(['hidden', 'absolute left-0 top-full z-50 pt-3' => !$mobile, 'mt-2' => $mobile])>
        <ul @class([
            'text-sm',
            'w-64 overflow-hidden rounded-xl bg-white py-2 text-gray-800 shadow-xl ring-1 ring-black/5' => !$mobile,
            'space-y-1 border-l-2 border-brand-100 pl-4' => $mobile,
        ])>
            <li>
                <a href="{{ route('rooms.index') }}" @class(['block py-2 font-medium', 'px-4 hover:bg-brand-50' => !$mobile])>{{ __('Semua kamar') }}</a>
            </li>

            @if (!$mobile && $types->isNotEmpty())
                <li class="my-1 border-t border-gray-100"></li>
            @endif

            @foreach ($types as $type)
            @php($isCurrent = $currentSlug === $type->slug)
            <li>
                <a href="{{ route('rooms.show', $type->slug) }}" @class([
                    'block py-2',
                    'px-4 hover:bg-brand-50' => !$mobile,
                    'font-semibold text-brand-700' => $isCurrent,
                    'bg-brand-50' => $isCurrent && !$mobile,
                ])>{{ $type->name }}</a>
            </li>
            @endforeach
        </ul>
    </div>
</div>

@foreach ($after as [$url, $label, $active])
    <a href="{{ $url }}" @class(['nav-link', 'is-active' => $active])>{{ $label }}</a>
@endforeach

<span class="flex items-center gap-1 text-xs">
    @foreach (['id' => 'ID', 'en' => 'EN'] as $code => $name)
        <a href="{{ route('locale', $code) }}" @class([
            'rounded px-2 py-1 font-semibold transition',
            'bg-brand-600 text-white' => app()->getLocale() === $code,
            'hover:bg-black/10' => app()->getLocale() !== $code,
        ])>{{ $name }}</a>
    @endforeach
</span>