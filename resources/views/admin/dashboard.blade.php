@extends('layouts.admin')

@section('title', 'Dasbor')

@section('content')
<x-admin.page-header title="Dasbor" :subtitle="'Selamat datang, ' . auth()->user()->name . '.'" />

{{-- Operasional --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
    <x-admin.stat-card label="Perlu verifikasi" :value="$stats['perlu_verifikasi']" icon="clipboard-document-check"
        tone="orange" :href="route('admin.reservations.index', ['status' => 'perlu_verifikasi'])" />
    <x-admin.stat-card label="Menunggu pembayaran" :value="$stats['menunggu_bayar']" icon="clock" tone="gray"
        :href="route('admin.reservations.index', ['status' => 'pending_payment'])" />
    <x-admin.stat-card label="Check-in hari ini" :value="$stats['checkin_hari_ini']" icon="key"
        :href="route('admin.reservations.index', ['status' => 'confirmed'])" />
    <x-admin.stat-card label="Check-out hari ini" :value="$stats['checkout_hari_ini']" icon="arrow-uturn-left"
        tone="blue" :href="route('admin.reservations.index', ['status' => 'checked_in'])" />
    <x-admin.stat-card label="Sedang menginap" :value="$stats['menginap']" icon="home-modern"
        :href="route('admin.reservations.index', ['status' => 'checked_in'])" />
</div>

{{-- Kinerja dan grafik (owner) --}}
@if ($kpi)
    <div class="mt-6 grid gap-4 md:grid-cols-3">
        <x-admin.stat-card label="Pendapatan bulan ini" :value="'Rp ' . number_format($kpi['revenue'], 0, ',', '.')"
            icon="banknotes" :hint="$kpi['revenue_delta']['text']" :trend="$kpi['revenue_delta']['tone']" />
        <x-admin.stat-card label="Okupansi bulan ini" :value="number_format($kpi['occupancy'], 1, ',', '.') . '%'"
            icon="chart-pie" tone="blue" :hint="$kpi['occupancy_delta']['text']" :trend="$kpi['occupancy_delta']['tone']" />
        <x-admin.stat-card label="Booking bulan ini" :value="$kpi['bookings']" icon="clipboard-document-list" tone="gray"
            :hint="$kpi['bookings_delta']['text']" :trend="$kpi['bookings_delta']['tone']" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <x-admin.card title="Pendapatan 12 bulan terakhir">
            @if (array_sum($chart['revenue']) > 0)
                <div class="relative h-64">
                    <canvas data-chart="revenue" role="img" aria-label="Grafik batang pendapatan 12 bulan terakhir"
                        data-months="{{ json_encode($chart['months']) }}"
                        data-values="{{ json_encode($chart['revenue']) }}"></canvas>
                </div>
            @else
                <x-admin.empty-state title="Belum ada data" text="Grafik muncul setelah ada booking terkonfirmasi."
                    icon="chart-bar" />
            @endif
        </x-admin.card>

        <x-admin.card title="Okupansi 12 bulan terakhir">
            @if (array_sum($chart['occupancy']) > 0)
                <div class="relative h-64">
                    <canvas data-chart="occupancy" role="img" aria-label="Grafik garis okupansi 12 bulan terakhir"
                        data-months="{{ json_encode($chart['months']) }}"
                        data-values="{{ json_encode($chart['occupancy']) }}"></canvas>
                </div>
            @else
                <x-admin.empty-state title="Belum ada data" text="Grafik muncul setelah ada booking terkonfirmasi."
                    icon="chart-pie" />
            @endif
        </x-admin.card>
    </div>

    <p class="mt-2 text-xs text-gray-500">
        Pendapatan dihitung per malam menginap pada bulan tersebut, dari booking terkonfirmasi, check-in, dan check-out
        (termasuk malam mendatang yang sudah terkonfirmasi). Okupansi memakai jumlah kamar aktif saat ini.
    </p>
@endif

{{-- Perlu tindakan dan booking terbaru --}}
<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <x-admin.card title="Perlu tindakan" :padding="false">
        <x-slot:actions>
            <a href="{{ route('admin.reservations.index', ['status' => 'perlu_verifikasi']) }}"
                class="text-sm text-brand-700 hover:underline">Lihat semua</a>
        </x-slot:actions>

        @forelse ($needsAction as $payment)
        @php($booking = $payment->booking)
        <a href="{{ route('admin.reservations.show', $booking) }}"
            class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-3 text-sm last:border-0 hover:bg-gray-50">
            <span class="min-w-0">
                <span class="block truncate font-medium text-gray-900">
                    {{ $booking->guest_name }}
                    <span class="font-normal text-gray-500">({{ $booking->code }})</span>
                </span>
                <span class="block text-xs text-gray-500">
                    Mengunggah bukti {{ $payment->created_at->locale('id')->diffForHumans() }}
                </span>
            </span>
            <span class="shrink-0 text-right">
                <span class="block font-semibold text-gray-900">Rp
                    {{ number_format($payment->amount, 0, ',', '.') }}</span>
                <span class="text-xs font-medium text-orange-600">Verifikasi &rarr;</span>
            </span>
        </a>
        @empty
        <x-admin.empty-state title="Semua beres" text="Tidak ada pembayaran yang menunggu verifikasi."
            icon="check-circle" />
        @endforelse
    </x-admin.card>

    <x-admin.card title="Booking terbaru" :padding="false">
        <x-slot:actions>
            <a href="{{ route('admin.reservations.index') }}" class="text-sm text-brand-700 hover:underline">Lihat
                semua</a>
        </x-slot:actions>

        @forelse ($recent as $booking)
        @php($room = $booking->rooms->first())
        <a href="{{ route('admin.reservations.show', $booking) }}"
            class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-3 text-sm last:border-0 hover:bg-gray-50">
            <span class="min-w-0">
                <span class="block truncate font-medium text-gray-900">
                    {{ $booking->guest_name }}
                    <span class="font-normal text-gray-500">({{ $booking->code }})</span>
                </span>
                <span class="block truncate text-xs text-gray-500">
                    {{ $room?->roomType->name }} - {{ $room?->name }} &middot;
                    {{ $booking->check_in->format('d/m') }} - {{ $booking->check_out->format('d/m') }}
                </span>
            </span>
            <span class="shrink-0">@include('admin.reservations._badge')</span>
        </a>
        @empty
        <x-admin.empty-state title="Belum ada booking" icon="clipboard-document-list" />
        @endforelse
    </x-admin.card>
</div>

{{-- Check-in dan check-out hari ini --}}
<div class="mt-6 grid gap-6 lg:grid-cols-2">
    @foreach (['Check-in hari ini' => $checkIns, 'Check-out hari ini' => $checkOuts] as $title => $items)
    <x-admin.card :title="$title" :padding="false">
        @forelse ($items as $booking)
        @php($room = $booking->rooms->first())
        <a href="{{ route('admin.reservations.show', $booking) }}"
            class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-3 text-sm last:border-0 hover:bg-gray-50">
            <span class="font-medium text-gray-900">
                {{ $booking->guest_name }}
                <span class="font-normal text-gray-500">({{ $booking->code }})</span>
            </span>
            <span class="text-gray-500">{{ $room?->roomType->name }} - {{ $room?->name }}</span>
        </a>
        @empty
        <x-admin.empty-state title="Tidak ada" icon="calendar-days" />
        @endforelse
    </x-admin.card>
    @endforeach
</div>
@endsection