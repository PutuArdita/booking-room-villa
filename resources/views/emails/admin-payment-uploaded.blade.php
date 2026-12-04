@php($room = $booking->rooms->first())
<x-mail::message>
# Bukti pembayaran baru

Tamu **{{ $booking->guest_name }}** baru saja mengunggah bukti transfer dan menunggu verifikasi.

- **Kode booking:** {{ $booking->code }}
- **Kamar:** {{ $room?->roomType->name }} - {{ $room?->name }}
- **Check-in:** {{ $booking->check_in->format('d/m/Y') }}
- **Check-out:** {{ $booking->check_out->format('d/m/Y') }}
- **Total:** Rp {{ number_format($booking->total_price, 0, ',', '.') }}
- **Diunggah:** {{ now()->format('d/m/Y H:i') }} WITA

<x-mail::button :url="route('admin.reservations.show', $booking)">
Buka dan verifikasi
</x-mail::button>

{{ config('villa.name') }}
</x-mail::message>
