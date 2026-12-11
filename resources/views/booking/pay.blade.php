@extends('layouts.public')

@section('title', __('Pembayaran') . ' - ' . config('villa.name'))

@section('content')
    @php
        $room = $booking->rooms->first();
        $type = $room->roomType;
        $nights = (int) $booking->check_in->diffInDays($booking->check_out);
        $payments = $booking->payments->sortByDesc('id');
        $latest = $payments->first();
        $hasPending = $payments->contains('status', 'pending');
        $hasVerified = $payments->contains('status', 'verified');
        $canUpload = $booking->isPayable() && !$hasPending && !$hasVerified;
        $rejected = $latest && $latest->status === 'rejected' ? $latest : null;
        $bank = config('villa.bank');
        $copyBtn = 'inline-flex items-center gap-1.5 rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 transition hover:border-brand-600 hover:text-brand-700';
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-8 lg:px-6 lg:py-12">
        <x-booking.steps :current="2" />

        <h1 class="mt-8 font-display text-3xl font-semibold text-gray-900 sm:text-4xl">{{ __('Selesaikan pembayaran') }}
        </h1>
        <p class="mt-2 text-gray-600">{{ __('Kode booking') }}: <span
                class="font-mono font-semibold text-gray-900">{{ $booking->code }}</span></p>

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_22rem] lg:items-start">
            <div class="order-2 space-y-6 lg:order-1">
                @if ($canUpload)
                    {{-- Total dan hitung mundur --}}
                    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-sand-100 sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-sm text-gray-500">{{ __('Total yang harus dibayar') }}</p>
                                <p class="mt-1 text-3xl font-semibold text-gray-900">Rp
                                    {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                            </div>
                            <button type="button" data-copy="{{ $booking->total_price }}" data-copied="{{ __('Tersalin') }}"
                                class="{{ $copyBtn }}">
                                <x-heroicon-o-clipboard-document class="h-4 w-4" /><span
                                    data-copy-label>{{ __('Salin') }}</span>
                            </button>
                        </div>

                        <div data-countdown data-expires="{{ $booking->expires_at->toIso8601String() }}"
                            data-now="{{ now()->toIso8601String() }}"
                            class="mt-5 flex items-center justify-between gap-3 rounded-xl bg-sand-50 px-4 py-3">
                            <span class="flex items-center gap-2 text-sm text-gray-600">
                                <x-heroicon-o-clock class="h-5 w-5" /> {{ __('Sisa waktu pembayaran') }}
                            </span>
                            <span data-countdown-text class="font-mono text-lg font-semibold text-gray-900">--:--:--</span>
                        </div>
                    </section>

                    {{-- Rekening --}}
                    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-sand-100 sm:p-6">
                        <h2 class="font-display text-xl font-semibold text-gray-900">{{ __('Transfer ke rekening') }}</h2>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="text-gray-500">{{ __('Bank') }}</dt>
                                <dd class="font-medium text-gray-900">{{ $bank['name'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-gray-500">{{ __('Nomor rekening') }}</dt>
                                <dd class="flex items-center gap-3">
                                    <span
                                        class="font-mono text-lg font-semibold tracking-wide text-gray-900">{{ $bank['account_number'] }}</span>
                                    <button type="button" data-copy="{{ preg_replace('/\D/', '', $bank['account_number']) }}"
                                        data-copied="{{ __('Tersalin') }}" class="{{ $copyBtn }}">
                                        <x-heroicon-o-clipboard-document class="h-4 w-4" /><span
                                            data-copy-label>{{ __('Salin') }}</span>
                                    </button>
                                </dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-gray-500">{{ __('Atas nama') }}</dt>
                                <dd class="text-right font-medium text-gray-900">{{ $bank['account_holder'] }}</dd>
                            </div>
                        </dl>
                        <p class="mt-4 flex gap-2 rounded-lg bg-yellow-50 p-3 text-xs text-yellow-800">
                            <x-heroicon-o-exclamation-triangle class="h-4 w-4 shrink-0" />
                            {{ __('Transfer tepat sesuai nominal agar mudah diverifikasi.') }}
                        </p>
                    </section>

                    {{-- Cara membayar --}}
                    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-sand-100 sm:p-6">
                        <h2 class="font-display text-xl font-semibold text-gray-900">{{ __('Cara membayar') }}</h2>
                        <ol class="mt-4 space-y-3 text-sm text-gray-700">
                            @foreach ([
                                    __('Transfer sesuai nominal ke rekening di atas.'),
                                    __('Unggah bukti transfer di bawah ini.'),
                                    __('Admin memverifikasi pembayaran Anda, lalu konfirmasi dikirim ke email.'),
                                ] as $i => $step)
                                <li class="flex gap-3">
                                    <span
                                        class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-semibold text-brand-700">{{ $i + 1 }}</span>
                                    <span class="pt-0.5">{{ $step }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </section>

                    {{-- Unggah bukti --}}
                    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-sand-100 sm:p-6">
                        <h2 class="font-display text-xl font-semibold text-gray-900">{{ __('Unggah bukti transfer') }}</h2>

                        @if ($rejected)
                            <x-alert type="error" class="mt-4">
                                <p class="font-medium">{{ __('Bukti sebelumnya ditolak') }}</p>
                                @if ($rejected->note)
                                    <p class="mt-0.5">{{ __('Alasan') }}: {{ $rejected->note }}</p>
                                @endif
                                <p class="mt-0.5">{{ __('Silakan unggah ulang bukti yang benar.') }}</p>
                            </x-alert>
                        @endif

                        <form method="POST" action="{{ route('booking.pay.store', $booking->code) }}"
                            enctype="multipart/form-data" data-lock-submit data-loading-text="{{ __('Mengunggah...') }}"
                            class="mt-4 space-y-4">
                            @csrf

                            <label data-dropzone data-err-size="{{ __('File terlalu besar. Maksimal 3 MB.') }}"
                                data-err-type="{{ __('Format file tidak didukung.') }}"
                                class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-gray-300 bg-sand-50 px-6 py-10 text-center transition hover:border-brand-500 focus-within:ring-2 focus-within:ring-brand-500 data-[dragover=true]:border-brand-600 data-[dragover=true]:bg-brand-50">
                                <input type="file" name="proof" required data-proof-input class="sr-only"
                                    accept="image/jpeg,image/png,image/webp,application/pdf">
                                <x-heroicon-o-arrow-up-tray class="h-8 w-8 text-brand-600" />
                                <span
                                    class="mt-3 font-medium text-gray-900">{{ __('Seret file ke sini atau klik untuk memilih') }}</span>
                                <span
                                    class="mt-1 text-xs text-gray-500">{{ __('Maksimal 3 MB (jpg, png, webp, atau pdf).') }}</span>
                            </label>

                            <div data-proof-preview class="hidden items-center gap-3 rounded-xl border border-gray-200 p-3">
                                <img data-proof-image alt="" class="hidden h-16 w-16 rounded-lg object-cover">
                                <span data-proof-icon class="rounded-lg bg-gray-100 p-3 text-gray-500">
                                    <x-heroicon-o-document-text class="h-8 w-8" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p data-proof-name class="truncate text-sm font-medium text-gray-900"></p>
                                    <p data-proof-size class="text-xs text-gray-500"></p>
                                </div>
                                <button type="button" data-proof-clear aria-label="{{ __('Hapus pilihan') }}"
                                    class="rounded-full p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600">
                                    <x-heroicon-o-x-mark class="h-5 w-5" />
                                </button>
                            </div>

                            <p data-proof-error class="{{ $errors->has('proof') ? '' : 'hidden' }} text-sm text-red-600">
                                {{ $errors->first('proof') }}</p>

                            <x-button class="w-full py-3.5 text-base">{{ __('Kirim bukti pembayaran') }}</x-button>
                        </form>
                    </section>
                @elseif ($hasPending)
                    <section class="rounded-2xl bg-sky-50 p-6 text-sky-900 ring-1 ring-sky-200">
                        <div class="flex gap-3">
                            <x-heroicon-o-clock class="h-6 w-6 shrink-0" />
                            <div>
                                <p class="font-semibold">{{ __('Menunggu verifikasi') }}</p>
                                <p class="mt-1 text-sm">
                                    {{ __('Bukti transfer sudah diunggah dan sedang diproses oleh admin.') }}</p>
                                <x-button :href="route('booking.show', $booking->code)" variant="secondary"
                                    class="mt-4">{{ __('Lihat status booking') }}</x-button>
                            </div>
                        </div>
                    </section>
                @elseif ($hasVerified)
                    <section class="rounded-2xl bg-green-50 p-6 text-green-900 ring-1 ring-green-200">
                        <div class="flex gap-3">
                            <x-heroicon-o-check-circle class="h-6 w-6 shrink-0" />
                            <div>
                                <p class="font-semibold">{{ __('Terverifikasi') }}</p>
                                <p class="mt-1 text-sm">{{ __('Pembayaran Anda sudah terverifikasi.') }}</p>
                                <x-button :href="route('booking.show', $booking->code)" variant="secondary"
                                    class="mt-4">{{ __('Lihat status booking') }}</x-button>
                            </div>
                        </div>
                    </section>
                @else
                    <section class="rounded-2xl bg-red-50 p-6 text-red-900 ring-1 ring-red-200">
                        <div class="flex gap-3">
                            <x-heroicon-o-x-circle class="h-6 w-6 shrink-0" />
                            <div>
                                <p class="font-semibold">{{ __('Booking ini tidak dapat dibayar lagi.') }}</p>
                                <div class="mt-4 flex flex-wrap gap-3">
                                    <x-button :href="route('rooms.index')">{{ __('Cari kamar lain') }}</x-button>
                                    <x-button :href="route('booking.show', $booking->code)"
                                        variant="secondary">{{ __('Lihat status booking') }}</x-button>
                                </div>
                            </div>
                        </div>
                    </section>
                @endif

                @if (config('villa.whatsapp'))
                    <p class="text-sm text-gray-600">
                        {{ __('Butuh bantuan?') }}
                        <a href="https://wa.me/{{ config('villa.whatsapp') }}?text={{ rawurlencode(__('Halo, saya ingin bertanya tentang booking :code.', ['code' => $booking->code])) }}"
                            target="_blank" rel="noopener"
                            class="font-medium text-brand-700 hover:underline">{{ __('Hubungi kami via WhatsApp') }}</a>
                    </p>
                @endif
            </div>

            <aside class="order-1 lg:sticky lg:top-24 lg:order-2">
                <x-booking.summary :type="$type" :room-name="$room->name" :check-in="$booking->check_in"
                    :check-out="$booking->check_out" :nights="$nights" :guests="$booking->guests_count"
                    :price="$room->pivot->price_per_night" :total="$booking->total_price" />
            </aside>
        </div>
    </div>
@endsection