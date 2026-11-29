<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoomTypeRequest;
use App\Models\RoomType;
use App\Models\Amenity;
use Illuminate\Support\Arr;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->orderBy('name')->paginate(10);

        return view('admin.room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        $amenities = Amenity::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.room-types.create', compact('amenities'));
    }

    public function store(RoomTypeRequest $request)
    {
        $data = $request->validated();
        $amenityIds = Arr::pull($data, 'amenities', []);

        RoomType::create($data)->amenities()->sync($amenityIds);

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Tipe kamar ditambahkan.');
    }

    public function edit(RoomType $roomType)
    {
        $roomType->load('amenities');
        $amenities = Amenity::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.room-types.edit', compact('roomType', 'amenities'));
    }

    public function update(RoomTypeRequest $request, RoomType $roomType)
    {
        $data = $request->validated();
        $amenityIds = Arr::pull($data, 'amenities', []);

        $roomType->update($data);
        $roomType->amenities()->sync($amenityIds);

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Tipe kamar diperbarui.');
    }

    public function destroy(RoomType $roomType)
    {
        if ($roomType->rooms()->exists()) {
            return back()->with('error', 'Tipe kamar masih punya kamar, hapus kamarnya dulu.');
        }

        \Illuminate\Support\Facades\Storage::disk('public')->deleteDirectory("room-types/{$roomType->id}");
        $roomType->delete();

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Tipe kamar dihapus.');
    }
}
