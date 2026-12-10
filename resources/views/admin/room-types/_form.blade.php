<x-admin.form-errors />

<div class="space-y-5">
    <x-admin.input name="name" label="Nama" :value="$roomType->name ?? ''" required maxlength="100" />

    <x-admin.input name="slug" label="Slug" :value="$roomType->slug ?? ''"
                   hint="Dipakai di alamat halaman. Kosongkan untuk dibuat otomatis dari nama." />

    <div class="grid gap-5 sm:grid-cols-2">
        <x-admin.input name="capacity" label="Kapasitas (tamu)" type="number" min="1" max="50"
                       :value="$roomType->capacity ?? ''" required />
        <x-admin.input name="base_price" label="Harga dasar per malam (Rp)" type="number" min="0"
                       :value="$roomType->base_price ?? ''" required />
    </div>

    <x-admin.textarea name="description" label="Deskripsi (Indonesia)" rows="4" :value="$roomType->description ?? ''" />
    <x-admin.textarea name="description_en" label="Deskripsi (English)" rows="4" :value="$roomType->description_en ?? ''" />

    <fieldset>
        <legend class="text-sm font-medium text-gray-700">Fasilitas kamar</legend>
        @php($selected = old('amenities', isset($roomType) ? $roomType->amenities->pluck('id')->all() : []))
        <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($amenities as $amenity)
                <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-200 p-2.5 text-sm has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50">
                    <input type="checkbox" name="amenities[]" value="{{ $amenity->id }}"
                           @checked(in_array($amenity->id, $selected))
                           class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                    <x-dynamic-component :component="'heroicon-o-' . $amenity->icon" class="h-4 w-4 text-gray-500" />
                    {{ $amenity->name }}
                </label>
            @endforeach
        </div>
        @if (Route::has('admin.amenities.index'))
            <a href="{{ route('admin.amenities.index') }}" class="mt-2 inline-block text-xs text-brand-700 hover:underline">
                Kelola daftar fasilitas
            </a>
        @endif
    </fieldset>

    <x-admin.form-actions :cancel="route('admin.room-types.index')" />
</div>
