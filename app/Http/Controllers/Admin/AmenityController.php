<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AmenityController extends Controller
{
    public function index()
    {
        $amenities = Amenity::withCount('roomTypes')->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.amenities.index', compact('amenities'));
    }

    public function store(Request $request)
    {
        Amenity::create($this->validated($request));

        return back()->with('success', 'Fasilitas ditambahkan.');
    }

    public function update(Request $request, Amenity $amenity)
    {
        $amenity->update($this->validated($request));

        return back()->with('success', 'Fasilitas diperbarui.');
    }

    public function destroy(Amenity $amenity)
    {
        $amenity->delete(); // relasi ke tipe kamar ikut terlepas otomatis

        return back()->with('success', 'Fasilitas dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'name_en' => ['nullable', 'string', 'max:60'],
            'icon' => ['required', Rule::in(array_keys(Amenity::ICONS))],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
