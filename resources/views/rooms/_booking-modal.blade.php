@php
    $i18n = [
        'pickDate' => __('Pilih tanggal'),
        'pickCheckin' => __('Pilih tanggal check-in.'),
        'pickCheckout' => __('Pilih tanggal check-out.'),
        'unavailable' => __('Tanggal tersebut tidak tersedia untuk menginap.'),
        'available' => __('Tersedia'),
        'unavailableShort' => __('Tidak tersedia'),
        'nightsFormat' => __(':n malam'),
        'loading' => __('Memuat kalender...'),
        'error' => __('Gagal memuat kalender.'),
        'retry' => __('Coba lagi'),
    ];
@endphp

<dialog data-booking-modal data-url="{{ route('rooms.calendar', $roomType->slug) }}"
    data-book-url="{{ route('booking.create') }}" data-slug="{{ $roomType->slug }}"
    data-capacity="{{ $roomType->capacity }}" data-today="{{ today()->toDateString() }}"
    data-min-month="{{ today()->format('Y-m') }}"
    data-max-month="{{ today()->startOfMonth()->addMonths(12)->format('Y-m') }}" data-locale="{{ app()->getLocale() }}"
    data-i18n="{{ json_encode($i18n, JSON_UNESCAPED_UNICODE) }}" aria-labelledby="booking-modal-title"
    class="m-auto h-dvh max-h-none w-screen max-w-none overflow-hidden rounded-none bg-white p-0 text-gray-800 backdrop:bg-black/60 sm:h-auto sm:w-full sm:max-w-3xl sm:rounded-3xl">
    <div class="flex h-full flex-col sm:max-h-[80vh]">
        <header class="flex items-center justify-between border-b border-gray-100 px-5 py-3 sm:px-8">
            <h2 id="booking-modal-title" class="font-display text-2xl font-semibold">{{ $roomType->name }}</h2>
            <button type="button" data-modal-close aria-label="{{ __('Tutup') }}"
                class="rounded-full p-2 hover:bg-gray-100">
                <x-heroicon-o-x-mark class="h-6 w-6" />
            </button>
        </header>

        <div class="grid min-h-0 flex-1 gap-5 overflow-y-auto px-5 py-4 sm:px-8 lg:grid-cols-[1fr_16rem]">
            {{-- Kalender --}}
            <div>
                <div class="flex items-center justify-between">
                    <button type="button" data-cal-prev aria-label="{{ __('Bulan sebelumnya') }}"
                        class="rounded-full p-2 hover:bg-gray-100 disabled:opacity-30">
                        <x-heroicon-o-chevron-left class="h-5 w-5" />
                    </button>
                    <p data-cal-title aria-live="polite" class="font-semibold uppercase tracking-wider text-brand-700">
                    </p>
                    <button type="button" data-cal-next aria-label="{{ __('Bulan berikutnya') }}"
                        class="rounded-full p-2 hover:bg-gray-100 disabled:opacity-30">
                        <x-heroicon-o-chevron-right class="h-5 w-5" />
                    </button>
                </div>

                <div data-cal-weekdays
                    class="mt-4 grid grid-cols-7 gap-1 text-center text-xs font-medium text-gray-500"></div>
                <div data-cal-grid aria-busy="false" class="mt-1 grid grid-cols-7 gap-1 transition-opacity"></div>
                <p data-cal-message aria-live="polite" class="mt-3 min-h-5 text-sm text-gray-600"></p>

                <ul class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-xs text-gray-600">
                    <li class="flex items-center gap-2"><span
                            class="inline-block h-4 w-4 rounded bg-white ring-1 ring-gray-300"></span>{{ __('Tersedia') }}
                    </li>
                    <li class="flex items-center gap-2"><span
                            class="inline-block h-2 w-2 rounded-full bg-red-500"></span>{{ __('Kamar terakhir') }}</li>
                    <li class="flex items-center gap-2"><span
                            class="inline-block h-4 w-4 rounded bg-gray-100"></span>{{ __('Tidak tersedia') }}</li>
                    <li class="flex items-center gap-2"><span
                            class="inline-block h-4 w-4 rounded bg-brand-600"></span>{{ __('Dipilih') }}</li>
                </ul>
            </div>

            {{-- Panel ringkasan --}}
            <div class="rounded-2xl bg-sand-50 p-5 lg:self-start">
                <dl class="space-y-4 text-sm">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-brand-700">Check-in</dt>
                        <dd data-out-checkin class="mt-1 font-medium">{{ __('Pilih tanggal') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-brand-700">Check-out</dt>
                        <dd data-out-checkout class="mt-1 font-medium">{{ __('Pilih tanggal') }}</dd>
                    </div>
                </dl>

                <label class="mt-5 block text-sm font-medium">
                    {{ __('Jumlah tamu') }}
                    <select data-guests class="mt-1 w-full rounded-lg border border-gray-300 bg-white p-2">
                        @for ($i = 1; $i <= $roomType->capacity; $i++)
                            <option value="{{ $i }}" @selected($i === min(2, $roomType->capacity))>{{ $i }}</option>
                        @endfor
                    </select>
                </label>

                <div class="max-lg:hidden">
                    <div class="mt-5 space-y-1 border-t border-gray-200 pt-4 text-sm">
                        <p class="text-gray-500" data-out-nights>–</p>
                        <p class="flex justify-between font-semibold"><span>Total</span><span data-out-total>–</span>
                        </p>
                    </div>
                    <x-button type="button" data-book disabled class="mt-5 w-full uppercase tracking-wider">
                        {{ __('Pesan') }}
                    </x-button>
                </div>
            </div>
        </div>

        {{-- Bar bawah (mobile) --}}
        <div class="flex items-center justify-between gap-3 border-t border-gray-100 px-5 py-3 lg:hidden">
            <div>
                <p class="text-xs text-gray-500" data-out-nights>–</p>
                <p class="font-semibold" data-out-total>–</p>
            </div>
            <x-button type="button" data-book disabled class="uppercase tracking-wider">{{ __('Pesan') }}</x-button>
        </div>
    </div>
</dialog>