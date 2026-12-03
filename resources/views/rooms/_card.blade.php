{{-- <a href="{{ route('rooms.show', $type->slug) }}"
    class="group block overflow-hidden  bg-white shadow-sm ring-1 ring-sand-100 transition hover:shadow-lg">
    <div class="aspect-[4/3] overflow-hidden bg-sand-100">
        @if ($type->images->first())
        <img src="{{ $type->images->first()->url }}" alt="{{ $type->name }}"
            class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
        <div class="flex h-full items-center justify-center text-sm text-gray-400">
            {{ __('Belum ada foto') }}
        </div>
        @endif
    </div>
    <div class="flex items-center p-4">
        <h3 class="font-display text-lg font-semibold text-gray-900">{{ $type->name }}</h3>
        <p class="mt-1 flex items-center gap-1 text-sm text-gray-600">
            <x-heroicon-o-users class="h-4 w-4" /> {{ $type->capacity }} {{ __('tamu') }}
        </p>
        <p class="mt-3 font-semibold text-brand-700">
            Rp {{ number_format($type->base_price, 0, ',', '.') }}
            <span class="text-sm font-normal text-gray-500">/ {{ __('malam') }}</span>
        </p>
    </div>
</a> --}}

<a href="{{ route('rooms.show', $type->slug) }}"
    class="group block overflow-hidden rounded-md bg-white shadow-sm  transition hover:shadow-lg">
    <div class="relative aspect-[4/3] overflow-hidden bg-brand-800">
        @if ($type->images->first())
            <img src="{{ $type->images->first()->url }}" alt="{{ $type->name }}" loading="lazy"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-sm text-white/60">
                {{ __('Belum ada foto') }}
            </div>
        @endif

        {{-- Lapisan gelap tipis di bagian atas supaya teks putih terbaca --}}
        <div
            class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_bottom,rgba(0,0,0,0.65),transparent_60%)]">
        </div>

        <div class="absolute inset-x-4 top-4 text-white">
            <h3 class="font-display text-xl font-semibold drop-shadow">{{ $type->name }}</h3>
            <p class="mt-1 flex items-center gap-1 text-xs text-white/90">
                <x-heroicon-o-users class="h-4 w-4" /> {{ $type->capacity }} {{ __('tamu') }}
            </p>
        </div>
    </div>

    <div class="flex items-center justify-between gap-3 p-4">
        <p class="font-semibold text-brand-700">
            Rp {{ number_format($type->base_price, 0, ',', '.') }}
            <span class="text-sm font-normal text-gray-500">/ {{ __('malam') }}</span>
        </p>
        <span class="flex items-center gap-1 whitespace-nowrap text-sm font-medium text-gray-800">
            {{ __('Selengkapnya') }}
            <x-heroicon-o-arrow-right class="h-4 w-4 transition group-hover:translate-x-1" />
        </span>
    </div>
</a>