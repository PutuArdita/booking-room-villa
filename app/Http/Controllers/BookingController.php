<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Room;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\RoomType;
use App\Http\Middleware\EnsureBookingAccess;
use App\Services\BookingStatusService;

class BookingController extends Controller
{
    public function create(Request $request, AvailabilityService $availability)
    {
        $data = $request->validate([
            'tipe' => ['required_without:room_id', 'nullable', 'string', 'exists:room_types,slug'],
            'room_id' => ['required_without:tipe', 'nullable', 'integer', 'exists:rooms,id'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $checkIn = Carbon::parse($data['check_in'])->startOfDay();
        $checkOut = Carbon::parse($data['check_out'])->startOfDay();

        // Tipe dari slug (pop-up), atau dari kamar (tautan di halaman ketersediaan)
        $type = filled($data['tipe'] ?? null)
            ? RoomType::where('slug', $data['tipe'])->firstOrFail()
            : Room::with('roomType')->findOrFail($data['room_id'])->roomType;

        $rooms = $availability->availableRooms($checkIn, $checkOut)
            ->where('room_type_id', $type->id)
            ->get()
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        if ($rooms->isEmpty() || $type->capacity < (int) $data['guests']) {
            return redirect()
                ->route('rooms.show', $type->slug)
                ->with('error', __('Kamar tidak tersedia untuk pilihan tersebut.'));
        }

        // Kamar yang diklik di halaman ketersediaan terpilih lebih dulu, jika masih kosong
        $selectedId = (int) ($data['room_id'] ?? 0);
        if (!$rooms->contains('id', $selectedId)) {
            $selectedId = $rooms->first()->id;
        }

        $nights = (int) $checkIn->diffInDays($checkOut);
        $total = $type->base_price * $nights;

        $type->load('images');

        return view('booking.create', compact('type', 'rooms', 'selectedId', 'data', 'nights', 'total'));
    }

    public function store(StoreBookingRequest $request, BookingService $bookings)
    {
        $room = Room::findOrFail($request->validated('room_id'));

        $booking = $bookings->create($room, $request->validated());
        EnsureBookingAccess::grant($booking->code);

        return redirect()
            ->route('booking.pay', $booking->code)
            ->with('success', __('Booking dibuat. Selesaikan pembayaran sebelum batas waktu.'));
    }

    public function show(string $code)
    {
        // $booking = Booking::with('rooms.roomType')->where('code', $code)->firstOrFail();
        $booking = Booking::with('rooms.roomType.images', 'payments')->where('code', $code)->firstOrFail();

        return view('booking.show', compact('booking'));
    }

    public function cancel(string $code, BookingStatusService $statuses)
    {
        $booking = Booking::where('code', $code)->firstOrFail();

        $statuses->cancelByGuest($booking);

        return redirect()->route('booking.show', $code)->with('success', __('Booking dibatalkan.'));
    }
}
