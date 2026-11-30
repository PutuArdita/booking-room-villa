<?php

namespace App\Services;

use App\Models\Room;
use App\Models\RoomType;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use App\Models\BlockedDate;
use App\Models\Booking;
use Carbon\CarbonPeriod;

class AvailabilityService
{
    /**
     * Kamar aktif yang kosong untuk malam check-in sampai sebelum check-out.
     * Dua rentang bentrok jika: mulai_lama < check_out_baru DAN selesai_lama > check_in_baru.
     */
    public function availableRooms(CarbonInterface $checkIn, CarbonInterface $checkOut): Builder
    {
        $in = $checkIn->toDateString();
        $out = $checkOut->toDateString();

        return Room::query()
            ->where('is_active', true)
            ->whereDoesntHave('bookings', function (Builder $q) use ($in, $out) {
                $q->blocking()
                    ->where('bookings.check_in', '<', $out)
                    ->where('bookings.check_out', '>', $in);
            })
            ->whereDoesntHave('blockedDates', function (Builder $q) use ($in, $out) {
                $q->where('start_date', '<', $out)
                    ->where('end_date', '>=', $in);
            });
    }

    /**
     * Tipe kamar yang muat untuk jumlah tamu dan masih punya kamar kosong,
     * masing-masing membawa relasi availableRooms.
     */
    public function availableTypes(CarbonInterface $checkIn, CarbonInterface $checkOut, int $guests): Collection
    {
        $rooms = $this->availableRooms($checkIn, $checkOut)->get()->groupBy('room_type_id');

        return RoomType::with('images')
            ->where('capacity', '>=', $guests)
            ->whereIn('id', $rooms->keys()->all())
            ->orderBy('base_price')
            ->get()
            ->each(fn($type) => $type->setRelation(
                'availableRooms',
                $rooms[$type->id]->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values()
            ));
    }

    /**
     * Sisa kamar per malam untuk satu tipe kamar pada rentang tanggal.
     * Aturannya sama dengan availableRooms(): booking aktif (termasuk bukti yang menunggu
     * verifikasi) dan blokir tanggal mengunci kamar.
     */
    public function nightlyForType(RoomType $type, CarbonInterface $start, CarbonInterface $end): array
    {
        $roomIds = $type->rooms()->where('is_active', true)->pluck('id');
        $total = $roomIds->count();
        $busy = []; // [Y-m-d => [room_id => true]]

        $bookings = Booking::blocking()
            ->whereHas('rooms', fn($q) => $q->whereIn('rooms.id', $roomIds))
            ->with(['rooms' => fn($q) => $q->whereIn('rooms.id', $roomIds)])
            ->where('bookings.check_in', '<=', $end->toDateString())
            ->where('bookings.check_out', '>', $start->toDateString())
            ->get();

        foreach ($bookings as $booking) {
            $from = $booking->check_in->copy()->max($start);
            $to = $booking->check_out->copy()->subDay()->min($end);

            foreach (CarbonPeriod::create($from, $to) as $day) {
                foreach ($booking->rooms as $room) {
                    $busy[$day->toDateString()][$room->id] = true;
                }
            }
        }

        $blocks = BlockedDate::whereIn('room_id', $roomIds)
            ->where('start_date', '<=', $end->toDateString())
            ->where('end_date', '>=', $start->toDateString())
            ->get();

        foreach ($blocks as $block) {
            $from = $block->start_date->copy()->max($start);
            $to = $block->end_date->copy()->min($end);

            foreach (CarbonPeriod::create($from, $to) as $day) {
                $busy[$day->toDateString()][$block->room_id] = true;
            }
        }

        $days = [];
        foreach (CarbonPeriod::create($start, $end) as $day) {
            $date = $day->toDateString();
            $days[$date] = $day->lt(today()) ? 0 : $total - count($busy[$date] ?? []);
        }

        return ['total' => $total, 'days' => $days];
    }
}
