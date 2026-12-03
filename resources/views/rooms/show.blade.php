@extends('layouts.public')

@section('title', $roomType->name . ' - ' . config('villa.name'))

@section('content')
    @php
        $images = $roomType->images;
        $bookUrl = route('availability.index', ['tipe' => $roomType->slug]);
    @endphp

    <div class="mx-auto max-w-7xl px-4 pb-28 pt-8 lg:px-6">
        {{-- <a href="{{ route('rooms.index') }}" class="text-sm text-brand-700 hover:underline">
            &larr; {{ __('Kembali ke daftar kamar') }}
        </a> --}}

        <div class="mt-4 grid gap-10 lg:grid-cols-3">
            {{-- Kolom kiri: judul, foto, deskripsi, fasilitas --}}
            <div class="lg:col-span-2">
                <h1 data-reveal class="font-display text-4xl font-semibold text-gray-900 sm:text-5xl mb-3">
                    {{ $roomType->name }}
                </h1>

                <div data-room-gallery class="mt-6">
                    @if ($images->isNotEmpty())
                        <div class="overflow-hidden rounded-sm bg-sand-100">
                            <img data-gallery-main src="{{ $images->first()->url }}" alt="{{ $roomType->name }}"
                                class="aspect-[16/10] w-full object-cover">
                        </div>

                        @if ($images->count() > 1)
                            <div class="mt-3 flex gap-3 overflow-x-auto pb-1">
                                @foreach ($images as $image)
                                    <button type="button" data-gallery-thumb data-src="{{ $image->url }}"
                                        aria-label="{{ __('Lihat foto') }} {{ $loop->iteration }}" @class([
                                            'shrink-0 overflow-hidden rounded-xl ring-2 transition',
                                            'ring-brand-600' => $loop->first,
                                            'ring-transparent' => !$loop->first,
                                        ])>
                                        <img src="{{ $image->url }}" alt="" loading="lazy" class="h-20 w-28 object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div
                            class="flex aspect-[16/10] w-full items-center justify-center rounded-3xl bg-sand-100 text-sm text-gray-400">
                            {{ __('Belum ada foto') }}
                        </div>
                    @endif
                </div>

                <x-button :href="route('rooms.index')" class="mt-6"
                    variant="secondary">{{ __('Kembali ke daftar kamar') }}</x-button>

                @if ($roomType->localized_description)
                    <section class="mt-10">
                        <h2 class="font-display text-2xl font-semibold text-gray-900">{{ __('Tentang kamar ini') }}</h2>
                        <div class="mt-3 leading-relaxed text-gray-600">{!! nl2br(e($roomType->localized_description)) !!}</div>
                    </section>
                @endif

                {{-- fasilitas --}}
                @if ($roomType->amenities->isNotEmpty())
                    <section data-reveal class="mt-10">
                        <h2 class="font-display text-2xl font-semibold text-gray-900">{{ __('Fasilitas kamar') }}</h2>
                        <ul class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3">
                            @foreach ($roomType->amenities as $amenity)
                                <li class="flex items-center gap-3 p-3">
                                    <span class=" p-2 text-gray-900">
                                        <x-dynamic-component :component="'heroicon-o-' . $amenity->icon" class="h-5 w-5" />
                                    </span>
                                    <span class="text-sm font-medium text-gray-700">{{ $amenity->label }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            {{-- Kolom kanan: kartu booking (desktop) --}}
            <aside class="hidden lg:block">
                <div class="sticky top-24 border border-brand-700 bg-sand-50 p-6 shadow-sm">
                    <h2 class="font-display text-2xl font-semibold text-gray-900">{{ $roomType->name }}</h2>
                    <p class="mt-3 text-gray-600">{{ __('Cek ketersediaan dan harga untuk kamar ini.') }}</p>

                    <p class="mt-6 text-sm text-gray-500">{{ __('Mulai dari') }}</p>
                    <p class="text-4xl font-semibold text-gray-900">
                        Rp {{ number_format($roomType->base_price, 0, ',', '.') }}
                        <span class="text-base font-normal text-gray-500">/ {{ __('malam') }}</span>
                    </p>
                    <p class="mt-2 flex items-center gap-1 text-sm text-gray-600">
                        <x-heroicon-o-users class="h-4 w-4" /> {{ __('Maks.') }} {{ $roomType->capacity }} {{ __('tamu') }}
                    </p>

                    <x-button :href="$bookUrl" data-booking-open class="mt-6 uppercase tracking-wider" variant="cta">
                        {{ __('Pesan Sekarang') }}
                    </x-button>
                    <p class="mt-3 text-xs text-gray-500">
                        {{ __('Pembayaran langsung lunas. Setelah dibayar, booking tidak dapat dibatalkan.') }}
                    </p>
                </div>
            </aside>
        </div>

    </div>
    @if ($others->isNotEmpty())
        <section class="bg-brand-700 py-16">
            <div class="mx-auto max-w-7xl px-4 lg:px-6">
                <h2 data-reveal class="font-display text-2xl font-semibold text-white sm:text-3xl">{{ __('Kamar lainnya') }}
                </h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($others as $type)
                        @include('rooms._card')
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Bar booking (mobile) --}}
    <div
        class="fixed inset-x-0 bottom-0 z-30 flex items-center justify-between gap-3 border-t border-sand-100 bg-white/95 px-4 py-3 backdrop-blur lg:hidden">
        <div>
            <p class="text-xs text-gray-500">{{ __('Mulai dari') }}</p>
            <p class="font-semibold text-gray-900">
                Rp {{ number_format($roomType->base_price, 0, ',', '.') }}
                <span class="text-xs font-normal text-gray-500">/ {{ __('malam') }}</span>
            </p>
        </div>
        <x-button :href="$bookUrl" data-booking-open>{{ __('Pesan Sekarang') }}</x-button>
    </div>
    @include('rooms._booking-modal')
@endsection