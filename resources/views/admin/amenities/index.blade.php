@extends('layouts.admin')

@section('title', 'Fasilitas Kamar')

@section('content')
    <x-admin.page-header title="Fasilitas Kamar"
        subtitle="Daftar ini dipilih di form Tipe Kamar. Fasilitas umum villa (halaman Fasilitas) diatur di konfigurasi." />

    <x-admin.form-errors list />

    <x-admin.card title="Tambah fasilitas" class="mb-6">
        <form method="POST" action="{{ route('admin.amenities.store') }}" class="grid gap-4 sm:grid-cols-6 sm:items-end">
            @csrf
            <div class="sm:col-span-2"><x-admin.input name="name" label="Nama (Indonesia)" required maxlength="60" /></div>
            <div class="sm:col-span-2"><x-admin.input name="name_en" label="Nama (English)" maxlength="60" /></div>
            <x-admin.select name="icon" label="Ikon" required>
                @foreach (\App\Models\Amenity::ICONS as $key => $label)
                    <option value="{{ $key }}" @selected(old('icon') === $key)>{{ $label }}</option>
                @endforeach
            </x-admin.select>
            <x-admin.input name="sort_order" label="Urutan" type="number" min="0" max="999" value="0" />
            <div class="sm:col-span-6"><x-button>Tambah fasilitas</x-button></div>
        </form>
    </x-admin.card>

    <div class="space-y-3">
        @foreach ($amenities as $amenity)
            <x-admin.card>
                <form method="POST" action="{{ route('admin.amenities.update', $amenity) }}"
                    class="grid gap-4 sm:grid-cols-6 sm:items-end">
                    @csrf
                    @method('PUT')
                    <div class="sm:col-span-2">
                        <x-admin.input name="name" label="Nama (Indonesia)" bag="inline" :use-old="false"
                            :value="$amenity->name" required maxlength="60" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-admin.input name="name_en" label="Nama (English)" bag="inline" :use-old="false"
                            :value="$amenity->name_en" maxlength="60" />
                    </div>
                    <x-admin.select name="icon" label="Ikon" bag="inline">
                        @foreach (\App\Models\Amenity::ICONS as $key => $label)
                            <option value="{{ $key }}" @selected($amenity->icon === $key)>{{ $label }}</option>
                        @endforeach
                    </x-admin.select>
                    <x-admin.input name="sort_order" label="Urutan" type="number" min="0" max="999" bag="inline"
                        :use-old="false" :value="$amenity->sort_order" />
                    <div class="sm:col-span-6"><x-button>Simpan</x-button></div>
                </form>

                <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3 text-sm text-gray-500">
                    <span class="flex items-center gap-2">
                        <x-dynamic-component :component="'heroicon-o-' . $amenity->icon" class="h-5 w-5" />
                        Dipakai {{ $amenity->room_types_count }} tipe kamar
                    </span>
                    <form method="POST" action="{{ route('admin.amenities.destroy', $amenity) }}"
                        onsubmit="return confirm('Hapus fasilitas ini? Fasilitas akan terlepas dari semua tipe kamar.')">
                        @csrf
                        @method('DELETE')
                        <button class="font-medium text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
            </x-admin.card>
        @endforeach
    </div>
@endsection