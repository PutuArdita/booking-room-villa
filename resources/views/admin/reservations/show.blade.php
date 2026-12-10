@extends('layouts.admin')

@section('title', 'Reservasi ' . $booking->code)

@section('content')
    @php
        $room = $booking->rooms->first();
        $nights = (int) $booking->check_in->diffInDays($booking->check_out);
        $digits = preg_replace('/\D/', '', (string) $booking->guest_phone);
        $wa = str_starts_with($digits, '0') ? '62' . substr($digits, 1) : $digits;
        $dots = [
            'pending_payment' => 'bg-yellow-500',
            'confirmed' => 'bg-green-500',
            'checked_in' => 'bg-sky-500',
            'checked_out' => 'bg-gray-400',
            'rejected' => 'bg-red-500',
            'cancelled' => 'bg-red-500',
            'expired' => 'bg-gray-400',
        ];
        $payTone = ['pending' => 'orange', 'verified' => 'green', 'rejected' => 'red'];
    @endphp

    <a href="{{ route('admin.reservations.index') }}"
        class="inline-flex items-center gap-1 text-sm text-brand-700 hover:underline">
        <x-heroicon-o-arrow-left class="h-4 w-4" /> Reservasi
    </a>

    <div class="mb-6 mt-2 flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $booking->code }}</h1>
        @include('admin.reservations._badge')
        <span class="text-sm text-gray-500">Dibuat {{ $booking->created_at->format('d/m/Y H:i') }}</span>
    </div>

    @if ($errors->any())
        <x-alert type="error" class="mb-6">
            <ul class="list-disc space-y-0.5 pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            {{-- Ringkasan --}}
            <x-admin.card title="Ringkasan booking">
                <dl class="grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-gray-500">Kamar</dt>
                        <dd class="mt-0.5 font-medium text-gray-900">{{ $room?->roomType->name }} - {{ $room?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Jumlah tamu</dt>
                        <dd class="mt-0.5 font-medium text-gray-900">{{ $booking->guests_count }} orang</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Check-in</dt>
                        <dd class="mt-0.5 font-medium text-gray-900">{{ $booking->check_in->format('d/m/Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Check-out</dt>
                        <dd class="mt-0.5 font-medium text-gray-900">{{ $booking->check_out->format('d/m/Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Lama menginap</dt>
                        <dd class="mt-0.5 font-medium text-gray-900">{{ $nights }} malam</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Total</dt>
                        <dd class="mt-0.5 text-lg font-semibold text-gray-900">Rp
                            {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                    </div>
                    @if ($booking->status === \App\Models\Booking::PENDING && $booking->expires_at)
                        <div>
                            <dt class="text-gray-500">Batas bayar</dt>
                            <dd class="mt-0.5 font-medium text-gray-900">{{ $booking->expires_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    @endif
                    @if ($booking->notes)
                        <div class="sm:col-span-2">
                            <dt class="text-gray-500">Catatan tamu</dt>
                            <dd class="mt-0.5 text-gray-700">{{ $booking->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </x-admin.card>

            {{-- Pembayaran --}}
            <x-admin.card title="Pembayaran">
                <div class="space-y-4">
                    @forelse ($booking->payments->sortByDesc('id') as $payment)
                        <div class="rounded-lg border border-gray-200 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-lg font-semibold text-gray-900">Rp
                                    {{ number_format($payment->amount, 0, ',', '.') }}</p>
                                <x-admin.badge :tone="$payTone[$payment->status] ?? 'gray'">{{ $payment->status_label }}</x-admin.badge>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">Diunggah {{ $payment->created_at->format('d/m/Y H:i') }}</p>

                            @if ($payment->note)
                                <p class="mt-2 text-sm text-gray-700"><span class="text-gray-500">Catatan:</span>
                                    {{ $payment->note }}</p>
                            @endif
                            @if ($payment->verifier)
                                <p class="mt-1 text-xs text-gray-500">
                                    Diproses oleh {{ $payment->verifier->name }}, {{ $payment->verified_at?->format('d/m/Y H:i') }}
                                </p>
                            @endif

                            <div class="mt-3">
                                <a href="{{ route('admin.payments.proof', $payment) }}" target="_blank" rel="noopener"
                                    class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-700 hover:underline">
                                    <x-heroicon-o-eye class="h-4 w-4" /> Lihat bukti transfer
                                </a>
                            </div>

                            @if ($payment->status === \App\Models\Payment::PENDING)
                                <div class="mt-4 flex flex-wrap items-start gap-3 border-t border-gray-100 pt-4">
                                    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}"
                                        onsubmit="return confirm('Verifikasi pembayaran ini?')">
                                        @csrf
                                        <x-button>
                                            <x-heroicon-o-check class="h-4 w-4" /> Verifikasi
                                        </x-button>
                                    </form>

                                    <details class="group">
                                        <summary
                                            class="inline-flex cursor-pointer list-none items-center gap-1.5 rounded-lg border border-red-300 px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">
                                            <x-heroicon-o-x-mark class="h-4 w-4" /> Tolak
                                        </summary>
                                        <form method="POST" action="{{ route('admin.payments.reject', $payment) }}"
                                            class="mt-3 w-72 max-w-full space-y-2">
                                            @csrf
                                            <textarea name="note" rows="2" required maxlength="500" placeholder="Alasan penolakan"
                                                class="input"></textarea>
                                            <x-button variant="danger">Kirim penolakan</x-button>
                                        </form>
                                    </details>
                                </div>
                            @endif
                        </div>
                    @empty
                        <x-admin.empty-state title="Belum ada bukti pembayaran" icon="banknotes" />
                    @endforelse
                </div>
            </x-admin.card>
        </div>

        <div class="space-y-6">
            {{-- Tamu --}}
            <x-admin.card title="Tamu">
                <p class="font-medium text-gray-900">{{ $booking->guest_name }}</p>
                <ul class="mt-3 space-y-2 text-sm">
                    <li class="flex items-center gap-2">
                        <x-heroicon-o-envelope class="h-4 w-4 shrink-0 text-gray-400" />
                        <a href="mailto:{{ $booking->guest_email }}"
                            class="truncate text-brand-700 hover:underline">{{ $booking->guest_email }}</a>
                    </li>
                    <li class="flex items-center gap-2">
                        <x-heroicon-o-phone class="h-4 w-4 shrink-0 text-gray-400" />
                        <a href="tel:{{ $digits }}" class="text-brand-700 hover:underline">{{ $booking->guest_phone }}</a>
                    </li>
                </ul>
                @if ($wa)
                    <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener"
                        class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-brand-700 hover:underline">
                        <x-heroicon-o-chat-bubble-left-right class="h-4 w-4" /> Chat WhatsApp
                    </a>
                @endif
            </x-admin.card>

            {{-- Tindakan --}}
            <x-admin.card title="Tindakan">
                @if ($transitions)
                    <div class="space-y-3">
                        @foreach ($transitions as $to)
                            @if ($to === \App\Models\Booking::CANCELLED)
                                <details>
                                    <summary
                                        class="flex cursor-pointer list-none items-center justify-center gap-1.5 rounded-lg border border-red-300 px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">
                                        Batalkan booking
                                    </summary>
                                    <form method="POST" action="{{ route('admin.reservations.status', $booking) }}"
                                        class="mt-3 space-y-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $to }}">
                                        <textarea name="note" rows="2" required maxlength="500" placeholder="Alasan pembatalan"
                                            class="input"></textarea>
                                        <x-button variant="danger" class="w-full"
                                            onclick="return confirm('Batalkan booking ini?')">Batalkan</x-button>
                                    </form>
                                </details>
                            @else
                                <form method="POST" action="{{ route('admin.reservations.status', $booking) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $to }}">
                                    <x-button class="w-full">
                                        {{ $to === \App\Models\Booking::CHECKED_IN ? 'Check-in' : 'Check-out' }}
                                    </x-button>
                                </form>
                            @endif
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">Tidak ada tindakan untuk status ini.</p>
                @endif
            </x-admin.card>

            {{-- Linimasa --}}
            <x-admin.card title="Linimasa">
                <ol class="relative ml-2 space-y-5 border-l border-gray-200 pl-6">
                    @foreach ($booking->statusLogs as $log)
                        <li class="relative">
                            <span
                                class="absolute -left-[31px] top-1 h-3 w-3 rounded-full ring-4 ring-white {{ $dots[$log->to_status] ?? 'bg-gray-400' }}"></span>
                            <p class="text-sm font-medium text-gray-900">{{ \App\Models\Booking::statusText($log->to_status) }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $log->created_at->format('d/m/Y H:i') }} &middot; {{ $log->user?->name ?? 'Tamu/sistem' }}
                            </p>
                            @if ($log->note)
                                <p class="mt-1 text-sm text-gray-600">{{ $log->note }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </x-admin.card>
        </div>
    </div>
@endsection