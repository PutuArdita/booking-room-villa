@extends('layouts.public')

@section('title', __('Form Booking') . ' - ' . config('villa.name'))

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 lg:px-6 lg:py-12">
        <x-booking.steps :current="1" />

        <h1 class="mt-8 font-display text-3xl font-semibold text-gray-900 sm:text-4xl">{{ __('Lengkapi pesanan Anda') }}</h1>
        <p class="mt-2 text-gray-600">{{ __('Isi data tamu untuk melanjutkan ke pembayaran.') }}</p>

        @if ($errors->any())
            <x-alert type="error" class="mt-6">
                <ul class="list-disc space-y-0.5 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_22rem] lg:items-start">
            <form method="POST" action="{{ route('booking.store') }}" data-lock-submit
                  data-loading-text="{{ __('Memproses...') }}" class="order-2 space-y-6 lg:order-1">
                @csrf
                <input type="hidden" name="check_in" value="{{ $data['check_in'] }}">
                <input type="hidden" name="check_out" value="{{ $data['check_out'] }}">
                <input type="hidden" name="guests" value="{{ $data['guests'] }}">

                {{-- Kamar --}}
                <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-sand-100 sm:p-6">
                    <h2 class="font-display text-xl font-semibold text-gray-900">
                        {{ $rooms->count() === 1 ? __('Kamar Anda') : __('Pilih kamar') }}
                    </h2>

                    @if ($rooms->count() === 1)
                        <input type="hidden" name="room_id" value="{{ $rooms->first()->id }}">
                        <div class="mt-4 flex items-center gap-3 rounded-xl border border-brand-600 bg-brand-50 p-4">
                            <x-heroicon-o-key class="h-6 w-6 text-brand-700" />
                            <div>
                                <p class="font-medium text-gray-900">{{ $rooms->first()->name }}</p>
                                <p class="text-xs text-gray-500">{{ $type->name }}</p>
                            </div>
                        </div>
                    @else
                        <fieldset class="mt-4">
                            <legend class="sr-only">{{ __('Pilih kamar') }}</legend>
                            <div class="grid gap-3 sm:grid-cols-2">
                                @foreach ($rooms as $r)
                                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-200 p-4 transition hover:border-brand-500 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50 has-[:checked]:ring-1 has-[:checked]:ring-brand-600">
                                        <input type="radio" name="room_id" value="{{ $r->id }}" required
                                               @checked((int) old('room_id', $selectedId) === $r->id)
                                               class="h-4 w-4 border-gray-300 text-brand-600 focus:ring-brand-500">
                                        <span>
                                            <span class="block font-medium text-gray-900">{{ $r->name }}</span>
                                            <span class="block text-xs text-green-700">{{ __('Tersedia') }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif
                </section>

                {{-- Data tamu --}}
                <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-sand-100 sm:p-6">
                    <h2 class="font-display text-xl font-semibold text-gray-900">{{ __('Data tamu') }}</h2>

                    <div class="mt-4 space-y-4">
                        <x-booking.field name="guest_name" :label="__('Nama lengkap')" icon="user"
                                         autocomplete="name" required maxlength="100" />

                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-booking.field name="guest_email" label="Email" icon="envelope" type="email"
                                             autocomplete="email" required maxlength="150"
                                             :hint="__('Konfirmasi dan tautan pembayaran dikirim ke email ini.')" />
                            <x-booking.field name="guest_phone" :label="__('Nomor HP')" icon="phone" type="tel"
                                             autocomplete="tel" required maxlength="30" />
                        </div>

                        <div>
                            <label for="notes" class="mb-1 block text-sm font-medium text-gray-700">{{ __('Catatan (opsional)') }}</label>
                            <textarea id="notes" name="notes" rows="3" maxlength="500" class="input"
                                      placeholder="{{ __('Contoh: perkiraan jam kedatangan atau permintaan khusus.') }}">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- Ketentuan --}}
                <section class="rounded-2xl bg-sand-100/60 p-5 ring-1 ring-sand-100">
                    <h2 class="flex items-center gap-2 font-semibold text-gray-900">
                        <x-heroicon-o-information-circle class="h-5 w-5 text-brand-700" /> {{ __('Ketentuan pembayaran') }}
                    </h2>
                    <ul class="mt-3 space-y-2 text-sm text-gray-700">
                        <li class="flex gap-2">
                            <x-heroicon-o-clock class="mt-0.5 h-4 w-4 shrink-0 text-gray-500" />
                            {{ __('Bayar penuh dalam :hours jam setelah booking dibuat. Jika terlewat, booking dibatalkan otomatis.', ['hours' => config('villa.payment_hours')]) }}
                        </li>
                        <li class="flex gap-2">
                            <x-heroicon-o-check-circle class="mt-0.5 h-4 w-4 shrink-0 text-gray-500" />
                            {{ __('Booking yang belum dibayar dapat dibatalkan kapan saja.') }}
                        </li>
                        <li class="flex gap-2">
                            <x-heroicon-o-lock-closed class="mt-0.5 h-4 w-4 shrink-0 text-gray-500" />
                            {{ __('Setelah dibayar, booking tidak dapat dibatalkan.') }}
                        </li>
                    </ul>
                </section>

                <x-button class="w-full py-3.5 text-base">{{ __('Lanjut ke pembayaran') }}</x-button>
            </form>

            <aside class="order-1 lg:sticky lg:top-24 lg:order-2">
                <x-booking.summary :type="$type" :check-in="$data['check_in']" :check-out="$data['check_out']"
                                   :nights="$nights" :guests="$data['guests']" :price="$type->base_price" :total="$total" />
                <a href="{{ route('rooms.show', $type->slug) }}"
                   class="mt-3 inline-block text-sm text-brand-700 hover:underline">{{ __('Ubah tanggal') }}</a>
            </aside>
        </div>
    </div>
@endsection
