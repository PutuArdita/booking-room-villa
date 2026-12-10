@extends('layouts.admin')

@section('title', 'Tambah Blokir')

@section('content')
    <x-admin.page-header title="Tambah Blokir Tanggal">
        <x-slot:actions>
            <x-button :href="route('admin.blocked-dates.index')" variant="secondary">Kembali</x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.blocked-dates.store') }}">
            @csrf
            <x-admin.form-errors />

            <div class="space-y-5">
                <x-admin.select name="room_id" label="Kamar" required>
                    <option value="">Pilih kamar</option>
                    @foreach ($rooms->groupBy('roomType.name') as $typeName => $group)
                        <optgroup label="{{ $typeName }}">
                            @foreach ($group as $room)
                                <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $room->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </x-admin.select>

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.input name="start_date" label="Mulai" type="date" :min="today()->toDateString()" required />
                    <x-admin.input name="end_date" label="Selesai (malam terakhir diblokir)" type="date"
                        :min="today()->toDateString()" required />
                </div>
                <p class="-mt-2 text-xs text-gray-500">
                    Tanggal selesai ikut diblokir. Tamu baru bisa check-in lagi sehari setelahnya.
                </p>

                <x-admin.input name="reason" label="Alasan (opsional)" maxlength="255" />

                <x-admin.form-actions :cancel="route('admin.blocked-dates.index')" />
            </div>
        </form>
    </x-admin.card>
@endsection