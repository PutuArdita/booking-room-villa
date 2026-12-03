@php
    $bookUrl = route('booking.create', [
        'tipe' => $type->slug,
        'check_in' => request('check_in'),
        'check_out' => request('check_out'),
        'guests' => request('guests'),
    ]);
    $left = $type->availableRooms->count();
@endphp

<article class="flex flex-col rounded-3xl bg-white p-3 shadow-sm ring-1 ring-sand-100 transition hover:shadow-lg">
    <a href="{{ route('rooms.show', $type->slug) }}" aria-label="{{ $type->name }}"
        class="group relative block aspect-[4/3] overflow-hidden rounded-2xl bg-sand-100">
        @if ($type->images->first())
            <img src="{{ $type->images->first()->url }}" alt="{{ $type->name }}" loading="lazy"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-sm text-gray-400">
                {{ __('Belum ada foto') }}
            </div>
        @endif

        <span @class([
            'absolute left-3 top-3 rounded-full px-3 py-1 text-xs font-semibold shadow-sm',
            'bg-red-500 text-white' => $left === 1,
            'bg-white/90 text-gray-800' => $left !== 1,
        ])>
            {{ $left === 1 ? __('Tersisa 1 kamar') : $left . ' ' . __('kamar tersedia') }}
        </span>
    </a>

    <div class="flex flex-1 flex-col px-2 pb-1 pt-4">
        <h2 class="font-display text-xl font-semibold text-gray-900">
            <a href="{{ route('rooms.show', $type->slug) }}" class="hover:underline">{{ $type->name }}</a>
        </h2>
        <p class="mt-0.5 text-sm text-gray-600">
            Rp {{ number_format($type->base_price, 0, ',', '.') }} / {{ __('malam') }}
        </p>
        <p class="mt-1 flex items-center gap-1 text-xs text-gray-500">
            <x-heroicon-o-users class="h-4 w-4" /> {{ __('Maks.') }} {{ $type->capacity }} {{ __('tamu') }}
        </p>

        {{-- @if ($type->localized_description)
        <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-gray-600">{{ $type->localized_description }}</p>
        @endif --}}
        @if ($type->localized_description)
            <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-gray-600">{{ $type->localized_description }}</p>
        @endif

        <a href="{{ route('rooms.show', $type->slug) }}"
            class="group/link mt-2 inline-flex w-fit items-center gap-1 text-sm font-medium text-brand-700 hover:underline">
            {{ __('Lihat detail') }}
            <x-heroicon-o-arrow-right class="h-4 w-4 transition group-hover/link:translate-x-1" />
        </a>

        <div class="mt-auto pt-4">
            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-2xl bg-sand-100 px-3 py-3 text-center">
                    <p class="text-xs text-gray-500">{{ ucfirst(__('malam')) }}</p>
                    <p class="text-base font-semibold text-gray-900">{{ $nights }}</p>
                </div>
                <div class="rounded-2xl bg-sand-100 px-3 py-3 text-center">
                    <p class="text-xs text-gray-500">Total</p>
                    <p class="text-base font-semibold text-gray-900">
                        Rp {{ number_format($type->base_price * $nights, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <a href="{{ $bookUrl }}"
                class="mt-4 flex w-full items-center justify-center rounded-2xl bg-brand-900 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">
                {{ __('Pesan') }}
            </a>
        </div>
    </div>
</article>