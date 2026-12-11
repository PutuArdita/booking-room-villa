@extends('layouts.public')

@section('title', __('Status Booking') . ' - ' . config('villa.name'))

@section('content')
    @php
        $locale = app()->getLocale();
        $room = $booking->rooms->first();
        $type = $room->roomType;
        $nights = (int) $booking->check_in->diffInDays($booking->check_out);
        $fmt = fn($d) => $d->copy()->locale($locale)->translatedFormat('D, d M Y');

        $payments = $booking->payments->sortByDesc('id');
        $latest = $payments->first();
        $hasPending = $payments->contains('status', 'pending');
        $hasVerified = $payments->contains('status', 'verified');
        $canPay = $booking->isPayable() && !$hasPending && !$hasVerified;
        $rejected = $canPay && $latest && $latest->status === 'rejected' ? $latest : null;

        $state = match (true) {
            $booking->status === 'confirmed' => 'confirmed',
            $booking->status === 'checked_in' => 'checked_in',
            $booking->status === 'checked_out' => 'checked_out',
            in_array($booking->status, ['cancelled', 'rejected'], true) => 'cancelled',
            $booking->status === 'expired' => 'expired',
            $hasPending => 'verifying',
            $canPay && $rejected !== null => 'rejected',
            $canPay => 'unpaid',
            default => 'expired',
        };

        $banners = [
            'unpaid' => ['yellow', 'clock', __('Menunggu pembayaran'), __('Selesaikan pembayaran sebelum batas waktu agar kamar Anda tetap aman.')],
            'rejected' => ['red', 'x-circle', __('Bukti pembayaran ditolak'), __('Silakan unggah ulang bukti transfer yang benar sebelum batas waktu.')],
            'verifying' => ['blue', 'magnifying-glass', __('Menunggu verifikasi'), __('Bukti pembayaran Anda sedang diperiksa admin. Konfirmasi akan dikirim ke email Anda.')],
            'confirmed' => ['green', 'check-circle', __('Booking terkonfirmasi'), __('Pembayaran Anda sudah diverifikasi. Tunjukkan kode booking saat check-in.')],
            'checked_in' => ['green', 'home-modern', __('Sedang menginap'), __('Selamat menikmati masa menginap Anda.')],
            'checked_out' => ['gray', 'hand-thumb-up', __('Terima kasih'), __('Semoga Anda menikmati masa menginap. Kami menunggu kunjungan Anda berikutnya.')],
            'expired' => ['gray', 'clock', __('Booking kedaluwarsa'), __('Batas waktu pembayaran telah habis dan kamar dilepas. Silakan buat booking baru.')],
            'cancelled' => ['red', 'x-circle', __('Booking dibatalkan'), __('Booking ini telah dibatalkan.')],
        ];
        [$tone, $icon, $title, $text] = $banners[$state];

        $tones = [
            'yellow' => 'bg-yellow-50 text-yellow-900 ring-yellow-200',
            'red' => 'bg-red-50 text-red-900 ring-red-200',
            'blue' => 'bg-sky-50 text-sky-900 ring-sky-200',
            'green' => 'bg-green-50 text-green-900 ring-green-200',
            'gray' => 'bg-gray-100 text-gray-800 ring-gray-200',
        ];

        $stepsCurrent = match ($state) {
            'unpaid', 'rejected' => 2,
            'verifying', 'confirmed', 'checked_in', 'checked_out' => 3,
            default => null,
        };
        $stepsDone = in_array($state, ['confirmed', 'checked_in', 'checked_out'], true);
        $copyBtn = 'inline-flex items-center gap-1.5 rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 transition hover:border-brand-600 hover:text-brand-700';
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-8 lg:px-6 lg:py-12">
        @if ($stepsCurrent)
            <x-booking.steps :current="$stepsCurrent" :done="$stepsDone" />
        @endif

        <h1 class="mt-8 font-display text-3xl font-semibold text-gray-900 sm:text-4xl">{{ __('Status Booking') }}</h1>

        @if ($errors->any())
            <x-alert type="error" class="mt-6">
                <ul class="list-disc space-y-0.5 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        {{-- Banner status --}}
        <div class="mt-6 rounded-2xl p-5 ring-1 sm:p-6 {{ $tones[$tone] }}">
            <div class="flex gap-4">
                <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-8 w-8 shrink-0" />
                <div class="min-w-0 flex-1">
                    <p class="text-lg font-semibold">{{ $title }}</p>
                    <p class="mt-1 text-sm">{{ $text }}</p>

                    @if ($rejected && $rejected->note)
                        <p class="mt-2 text-sm"><span class="font-medium">{{ __('Alasan') }}:</span> {{ $rejected->note }}</p>
                    @endif

                    @if (in_array($state, ['unpaid', 'rejected'], true))
                        <div data-countdown data-expires="{{ $booking->expires_at->toIso8601String() }}"
                            data-now="{{ now()->toIso8601String() }}" class="mt-3 flex items-center gap-2 text-sm">
                            <x-heroicon-o-clock class="h-4 w-4" /> {{ __('Sisa waktu pembayaran') }}:
                            <span data-countdown-text class="font-mono font-semibold">--:--:--</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_22rem] lg:items-start">
            <div class="order-2 space-y-6 lg:order-1">
                {{-- Kode booking --}}
                <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-sand-100 sm:p-6">
                    <p class="text-sm text-gray-500">{{ __('Kode booking') }}</p>
                    <div class="mt-1 flex flex-wrap items-center justify-between gap-3">
                        <p class="font-mono text-3xl font-semibold tracking-widest text-gray-900">{{ $booking->code }}</p>
                        <button type="button" data-copy="{{ $booking->code }}" data-copied="{{ __('Tersalin') }}"
                            class="{{ $copyBtn }}">
                            <x-heroicon-o-clipboard-document class="h-4 w-4" /><span
                                data-copy-label>{{ __('Salin') }}</span>
                        </button>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">{{ __('Simpan kode ini untuk mengecek status booking.') }}</p>
                </section>

                {{-- Detail --}}
                <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-sand-100 sm:p-6">
                    <h2 class="font-display text-xl font-semibold text-gray-900">{{ __('Detail booking') }}</h2>
                    <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-gray-500">{{ __('Nama') }}</dt>
                            <dd class="mt-0.5 font-medium text-gray-900">{{ $booking->guest_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">{{ __('Kamar') }}</dt>
                            <dd class="mt-0.5 font-medium text-gray-900">{{ $type->name }} - {{ $room->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Check-in</dt>
                            <dd class="mt-0.5 font-medium text-gray-900">{{ $fmt($booking->check_in) }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Check-out</dt>
                            <dd class="mt-0.5 font-medium text-gray-900">{{ $fmt($booking->check_out) }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">{{ __('Jumlah tamu') }}</dt>
                            <dd class="mt-0.5 font-medium text-gray-900">{{ $booking->guests_count }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Total</dt>
                            <dd class="mt-0.5 text-lg font-semibold text-gray-900">Rp
                                {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                </section>

                {{-- Informasi kedatangan --}}
                @if (in_array($state, ['confirmed', 'checked_in'], true))
                    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-sand-100 sm:p-6">
                        <h2 class="font-display text-xl font-semibold text-gray-900">{{ __('Informasi kedatangan') }}</h2>

                        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                            <div class="flex items-start gap-3">
                                <x-heroicon-o-arrow-right-end-on-rectangle class="mt-0.5 h-5 w-5 shrink-0 text-brand-700" />
                                <div>
                                    <dt class="text-gray-500">{{ __('Jam check-in') }}</dt>
                                    <dd class="font-medium text-gray-900">{{ config('villa.checkin_time') }} WITA</dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <x-heroicon-o-arrow-left-start-on-rectangle class="mt-0.5 h-5 w-5 shrink-0 text-brand-700" />
                                <div>
                                    <dt class="text-gray-500">{{ __('Jam check-out') }}</dt>
                                    <dd class="font-medium text-gray-900">{{ config('villa.checkout_time') }} WITA</dd>
                                </div>
                            </div>
                            @if (config('villa.address'))
                                <div class="flex items-start gap-3 sm:col-span-2">
                                    <x-heroicon-o-map-pin class="mt-0.5 h-5 w-5 shrink-0 text-brand-700" />
                                    <div>
                                        <dt class="text-gray-500">{{ __('Alamat') }}</dt>
                                        <dd class="font-medium text-gray-900">{{ config('villa.address') }}</dd>
                                    </div>
                                </div>
                            @endif
                        </dl>

                        <div class="mt-5 flex flex-wrap gap-3">
                            @if (config('villa.maps_url'))
                                <x-button :href="config('villa.maps_url')" variant="secondary" target="_blank" rel="noopener">
                                    <x-heroicon-o-map class="h-4 w-4" /> {{ __('Buka di Google Maps') }}
                                </x-button>
                            @endif
                            @if (config('villa.phone'))
                                <x-button :href="'tel:' . preg_replace('/[^0-9+]/', '', config('villa.phone'))" variant="secondary">
                                    <x-heroicon-o-phone class="h-4 w-4" /> {{ config('villa.phone') }}
                                </x-button>
                            @endif
                        </div>
                    </section>
                @endif

                {{-- Tindakan --}}
                <div class="flex flex-wrap items-center gap-3">
                    @if ($canPay)
                        <x-button :href="route('booking.pay', $booking->code)">{{ __('Bayar Sekarang') }}</x-button>
                    @endif

                    @if (config('villa.whatsapp'))
                        <x-button variant="secondary" target="_blank" rel="noopener" :href="'https://wa.me/' . config('villa.whatsapp') . '?text=' . rawurlencode(__('Halo, saya ingin bertanya tentang booking :code.', ['code' => $booking->code]))">
                            <x-heroicon-o-chat-bubble-left-right class="h-4 w-4" /> {{ __('Hubungi villa') }}
                        </x-button>
                    @endif

                    @if (in_array($state, ['expired', 'cancelled'], true))
                        <x-button :href="route('rooms.index')">{{ __('Cari kamar lain') }}</x-button>
                    @endif

                    @if ($canPay)
                        <form method="POST" action="{{ route('booking.cancel', $booking->code) }}"
                            onsubmit="return confirm(@js(__('Batalkan booking ini? Kamar akan dilepas dan tindakan ini tidak dapat diurungkan.')))">
                            @csrf
                            <button class="text-sm text-red-600 hover:underline">{{ __('Batalkan booking') }}</button>
                        </form>
                    @endif
                </div>
            </div>

            <aside class="order-1 lg:sticky lg:top-24 lg:order-2">
                <x-booking.summary :type="$type" :room-name="$room->name" :check-in="$booking->check_in"
                    :check-out="$booking->check_out" :nights="$nights" :guests="$booking->guests_count"
                    :price="$room->pivot->price_per_night" :total="$booking->total_price" />
            </aside>
        </div>
    </div>
@endsection