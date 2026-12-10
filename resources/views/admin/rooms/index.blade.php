@extends('layouts.admin')

@section('title', 'Kamar')

@section('content')
    <x-admin.page-header title="Kamar" subtitle="Unit kamar fisik di setiap tipe.">
        <x-slot:actions>
            <x-button :href="route('admin.rooms.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah kamar
            </x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.filter-bar>
        <x-admin.field label="Tipe kamar" class="w-full sm:w-64">
            <select name="room_type_id" class="input" onchange="this.form.submit()">
                <option value="">Semua tipe</option>
                @foreach ($roomTypes as $type)
                    <option value="{{ $type->id }}" @selected(request('room_type_id') == $type->id)>{{ $type->name }}</option>
                @endforeach
            </select>
        </x-admin.field>

        @if (request('room_type_id'))
            <x-button :href="route('admin.rooms.index')" variant="secondary">Atur ulang</x-button>
        @endif
    </x-admin.filter-bar>

    <x-admin.table>
        <x-slot:head>
            <th>Nama / nomor</th>
            <th>Tipe</th>
            <th>Status</th>
            <th><span class="sr-only">Aksi</span></th>
        </x-slot:head>

        @forelse ($rooms as $room)
            <tr class="hover:bg-gray-50">
                <td class="font-medium text-gray-900">{{ $room->name }}</td>
                <td>{{ $room->roomType->name }}</td>
                <td>
                    <x-admin.badge :tone="$room->is_active ? 'green' : 'gray'">
                        {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                    </x-admin.badge>
                </td>
                <td>
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('admin.rooms.edit', $room) }}"
                            class="font-medium text-brand-700 hover:underline">Ubah</a>
                        <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}"
                            onsubmit="return confirm('Hapus kamar ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="font-medium text-red-600 hover:underline">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">
                    <x-admin.empty-state title="Tidak ada kamar" icon="key" :text="request('room_type_id') ? 'Belum ada kamar pada tipe ini.' : 'Tambahkan kamar pertama Anda.'" />
                </td>
            </tr>
        @endforelse

        <x-slot:footer>
            <x-admin.pagination :paginator="$rooms" />
        </x-slot:footer>
    </x-admin.table>
@endsection