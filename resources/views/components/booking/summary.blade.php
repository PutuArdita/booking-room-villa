@props(['type', 'roomName' => null, 'checkIn', 'checkOut', 'nights', 'guests', 'price', 'total'])

@php
    $locale = app()->getLocale();
    $fmt = fn($d) => \Carbon\Carbon::parse($d)->locale($locale)->translatedFormat('D, d M Y');
    $photo = $type->images->first();
@endphp

<details data-summary open class="group rounded-2xl bg-white shadow-sm ring-1 ring-sand-100">
    <summary
        class="flex cursor-pointer list-none items-center justify-between gap-3 p-4 lg:pointer-events-none lg:cursor-default [&::-webkit-details-marker]:hidden">
        <span class="flex min-w-0 items-center gap-3">
            @if ($photo)
                <img src="{{ $photo->url }}" alt="" class="h-12 w-12 shrink-0 rounded-lg object-cover lg:hidden">
            @endif
            <span class="min-w-0">
                <span class="block text-xs uppercase tracking-wider text-gray-500">{{ __('Ringkasan pesanan') }}</span>
                <span class="block truncate font-semibold text-gray-900">{{ $type->name }}</span>
            </span>
        </span>
        <span class="flex shrink-0 items-center gap-2 lg:hidden">
            <span class="font-semibold text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
            <x-heroicon-o-chevron-down class="h-5 w-5 text-gray-500 transition group-open:rotate-180" />
        </span>
    </summary>

    <div class="border-t border-gray-100">
        @if ($photo)
            <img src="{{ $photo->url }}" alt="{{ $type->name }}" class="hidden aspect-[16/10] w-full object-cover lg:block">
        @endif

        <div class="space-y-4 p-4">
            <div class="hidden lg:block">
                <p class="font-display text-xl font-semibold text-gray-900">{{ $type->name }}</p>
                @if ($roomName)
                    <p class="text-sm text-gray-500">{{ $roomName }}</p>
                @endif
            </div>

            <dl class="space-y-2 text-sm">
                @if ($roomName)
                    <div class="flex justify-between gap-4 lg:hidden">
                        <dt class="text-gray-500">{{ __('Kamar') }}</dt>
                        <dd class="font-medium text-gray-900">{{ $roomName }}</dd>
                    </div>
                @endif
                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Check-in</dt>
                    <dd class="text-right font-medium text-gray-900">{{ $fmt($checkIn) }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Check-out</dt>
                    <dd class="text-right font-medium text-gray-900">{{ $fmt($checkOut) }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">{{ __('Lama menginap') }}</dt>
                    <dd class="font-medium text-gray-900">{{ $nights }} {{ __('malam') }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">{{ __('Jumlah tamu') }}</dt>
                    <dd class="font-medium text-gray-900">{{ $guests }}</dd>
                </div>
            </dl>

            <div class="space-y-1 border-t border-gray-100 pt-4 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Rp {{ number_format($price, 0, ',', '.') }} &times; {{ $nights }} {{ __('malam') }}</span>
                    <span>Rp {{ number_format($price * $nights, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between pt-2">
                    <span class="font-semibold text-gray-900">Total</span>
                    <span class="text-xl font-semibold text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</details>