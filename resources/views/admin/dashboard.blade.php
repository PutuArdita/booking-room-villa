@extends('layouts.admin')

@section('title', 'Dasbor')

@section('content')
<x-admin.page-header title="Dasbor" :subtitle="'Selamat datang, ' . auth()->user()->name . '.'" />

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