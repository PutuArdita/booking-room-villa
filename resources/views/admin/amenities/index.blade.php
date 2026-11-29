@extends('layouts.admin')

@section('title', 'Fasilitas Kamar')

@section('content')
    <h1 class="mb-1 text-2xl font-bold">Fasilitas Kamar</h1>
    <p class="mb-4 text-sm text-gray-500">Daftar ini dipakai di form Tipe Kamar. Fasilitas umum villa (halaman Fasilitas)
        diatur terpisah di konfigurasi.</p>

    @if ($errors->any())
        <ul class="mb-4 list-disc rounded bg-red-100 p-3 pl-6 text-sm text-red-800">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.amenities.store') }}"
        class="mb-6 grid gap-3 rounded bg-white p-4 shadow sm:grid-cols-6 sm:items-end">
        @csrf
        <div class="sm:col-span-2">
            <label class="block text-sm">Nama (Indonesia)</label>
            <input type="text" name="name" required maxlength="60" class="w-full rounded border p-2">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-sm">Nama (English)</label>
            <input type="text" name="name_en" maxlength="60" class="w-full rounded border p-2">
        </div>
        <div>
            <label class="block text-sm">Ikon</label>
            <select name="icon" required class="w-full rounded border p-2">
                @foreach (\App\Models\Amenity::ICONS as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm">Urutan</label>
            <input type="number" name="sort_order" min="0" max="999" value="0" class="w-full rounded border p-2">
        </div>
        <div class="sm:col-span-6">
            <button class="rounded bg-brand-600 px-4 py-2 text-white hover:bg-brand-700">Tambah fasilitas</button>
        </div>
    </form>

    <div class="space-y-3">
        @foreach ($amenities as $amenity)
            <div class="rounded bg-white p-4 shadow">
                <form method="POST" action="{{ route('admin.amenities.update', $amenity) }}"
                    class="grid gap-3 sm:grid-cols-6 sm:items-end">
                    @csrf
                    @method('PUT')
                    <div class="sm:col-span-2">
                        <label class="block text-xs text-gray-500">Nama (Indonesia)</label>
                        <input type="text" name="name" value="{{ $amenity->name }}" required maxlength="60"
                            class="w-full rounded border p-2">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs text-gray-500">Nama (English)</label>
                        <input type="text" name="name_en" value="{{ $amenity->name_en }}" maxlength="60"
                            class="w-full rounded border p-2">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500">Ikon</label>
                        <select name="icon" class="w-full rounded border p-2">
                            @foreach (\App\Models\Amenity::ICONS as $key => $label)
                                <option value="{{ $key }}" @selected($amenity->icon === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500">Urutan</label>
                        <input type="number" name="sort_order" value="{{ $amenity->sort_order }}" min="0" max="999"
                            class="w-full rounded border p-2">
                    </div>
                    <button
                        class="rounded bg-brand-600 px-3 py-2 text-white hover:bg-brand-700 sm:col-span-6 sm:w-24">Simpan</button>
                </form>

                <div class="mt-2 flex items-center justify-between text-sm text-gray-500">
                    <span class="flex items-center gap-2">
                        <x-dynamic-component :component="'heroicon-o-' . $amenity->icon" class="h-5 w-5" />
                        Dipakai {{ $amenity->room_types_count }} tipe kamar
                    </span>
                    <form method="POST" action="{{ route('admin.amenities.destroy', $amenity) }}"
                        onsubmit="return confirm('Hapus fasilitas ini? Fasilitas akan terlepas dari semua tipe kamar.')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection