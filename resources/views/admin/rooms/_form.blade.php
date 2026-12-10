<x-admin.form-errors />

<div class="space-y-5">
    <x-admin.select name="room_type_id" label="Tipe kamar" required>
        <option value="">Pilih tipe</option>
        @foreach ($roomTypes as $type)
            <option value="{{ $type->id }}" @selected(old('room_type_id', $room->room_type_id ?? '') == $type->id)>
                {{ $type->name }}
            </option>
        @endforeach
    </x-admin.select>

    <x-admin.input name="name" label="Nama / nomor kamar" :value="$room->name ?? ''" required maxlength="100" />

    <x-admin.checkbox name="is_active" label="Aktif" hint="Kamar nonaktif tidak dapat dipesan tamu."
        :checked="$room->is_active ?? true" />

    <x-admin.form-actions :cancel="route('admin.rooms.index')" />
</div>