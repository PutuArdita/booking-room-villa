<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicRoomController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::bookable()
            ->with('images')
            ->orderBy('base_price')
            ->get();

        return view('rooms.index', compact('roomTypes'));
    }

    public function show(RoomType $roomType)
    {
        abort_unless($roomType->rooms()->where('is_active', true)->exists(), 404);

        $roomType->load('images', 'amenities');

        $others = RoomType::bookable()
            ->where('id', '!=', $roomType->id)
            ->with('images')
            ->orderBy('base_price')
            ->take(3)
            ->get();

        return view('rooms.show', compact('roomType', 'others'));
    }

    public function calendar(Request $request, RoomType $roomType, AvailabilityService $availability)
    {
        abort_unless($roomType->rooms()->where('is_active', true)->exists(), 404);

        $request->validate(['month' => ['required', 'date_format:Y-m']]);

        $start = Carbon::createFromFormat('Y-m-d', $request->input('month') . '-01')->startOfDay();

        abort_if(
            $start->lt(today()->startOfMonth()) || $start->gt(today()->startOfMonth()->addMonths(12)),
            422,
            'Bulan di luar jangkauan.'
        );

        $end = $start->copy()->endOfMonth()->startOfDay();
        $result = $availability->nightlyForType($roomType, $start, $end);

        $days = [];
        foreach ($result['days'] as $date => $available) {
            $days[$date] = ['available' => $available, 'price' => $roomType->base_price];
        }

        return response()->json([
            'month' => $start->format('Y-m'),
            'total_rooms' => $result['total'],
            'days' => $days,
        ]);
    }
}
