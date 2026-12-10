@extends('layouts.admin')

@section('title', 'Reservasi')

@section('content')
<x-admin.page-header title="Reservasi" subtitle="Semua booking dari tamu." />

<x-admin.filter-bar>
    <x-admin.field label="Cari" class="w-full sm:w-72">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Kode, nama, email, atau HP" class="input">
    </x-admin.field>

    <x-admin.field label="Status" class="w-full sm:w-56">
        <select name="status" class="input" onchange="this.form.submit()">
            <option value="">Semua status</option>
            <option value="perlu_verifikasi" @selected(request('status') === 'perlu_verifikasi')>Perlu verifikasi</option>
            @foreach ([
                    'pending_payment' => 'Menunggu pembayaran',
                    'confirmed' => 'Terkonfirmasi',
                    'checked_in' => 'Check-in',
                    'checked_out' => 'Check-out',
                    'cancelled' => 'Dibatalkan',
                    'expired' => 'Kedaluwarsa',
                ] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </x-admin.field>

    <div class="flex gap-2">
        <x-button>Cari</x-button>
        @if (request('q') || request('status'))
            <x-button :href="route('admin.reservations.index')" variant="secondary">Atur ulang</x-button>
        @endif
    </div>
</x-admin.filter-bar>

<x-admin.table>
    <x-slot:head>
        <th>Kode</th>
        <th>Tamu</th>
        <th>Kamar</th>
        <th>Tanggal</th>
        <th class="text-right">Total</th>
        <th>Status</th>
    </x-slot:head>

    @forelse ($bookings as $booking)
    @php($room = $booking->rooms->first())
    <tr class="hover:bg-gray-50">
        <td>
            <a href="{{ route('admin.reservations.show', $booking) }}"
                class="font-semibold text-brand-700 hover:underline">{{ $booking->code }}</a>
        </td>
        <td>
            <p class="font-medium text-gray-900">{{ $booking->guest_name }}</p>
            <p class="text-xs text-gray-500">{{ $booking->guest_phone }}</p>
        </td>
        <td>
            {{ $room?->roomType->name }}
            <span class="text-gray-500">- {{ $room?->name }}</span>
        </td>
        <td class="whitespace-nowrap">
            {{ $booking->check_in->format('d/m/Y') }}
            <span class="text-gray-400">&rarr;</span>
            {{ $booking->check_out->format('d/m/Y') }}
        </td>
        <td class="whitespace-nowrap text-right font-medium text-gray-900">
            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
        </td>
        <td>
            <div class="flex flex-wrap gap-1">
                @include('admin.reservations._badge')
                @if ($booking->payments->where('status', 'pending')->isNotEmpty())
                    <x-admin.badge tone="orange" :dot="false">Perlu verifikasi</x-admin.badge>
                @endif
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="6">
            <x-admin.empty-state title="Tidak ada reservasi" icon="clipboard-document-list" :text="request('q') || request('status') ? 'Coba ubah kata kunci atau filter.' : 'Booking dari tamu akan muncul di sini.'" />
        </td>
    </tr>
    @endforelse

    <x-slot:footer>
        <x-admin.pagination :paginator="$bookings" />
    </x-slot:footer>
</x-admin.table>
@endsection