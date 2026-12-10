@extends('layouts.admin')

@section('title', 'Tipe Kamar')

@section('content')
    <x-admin.page-header title="Tipe Kamar" subtitle="Jenis kamar yang ditawarkan kepada tamu.">
        <x-slot:actions>
            <x-button :href="route('admin.room-types.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah tipe
            </x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.table>
        <x-slot:head>
            <th>Nama</th>
            <th>Kapasitas</th>
            <th>Harga / malam</th>
            <th>Jumlah kamar</th>
            <th><span class="sr-only">Aksi</span></th>
        </x-slot:head>

        @forelse ($roomTypes as $type)
            <tr class="hover:bg-gray-50">
                <td class="font-medium text-gray-900">{{ $type->name }}</td>
                <td>{{ $type->capacity }} tamu</td>
                <td class="whitespace-nowrap">Rp {{ number_format($type->base_price, 0, ',', '.') }}</td>
                <td>{{ $type->rooms_count }}</td>
                <td>
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('admin.room-types.edit', $type) }}"
                            class="font-medium text-brand-700 hover:underline">Ubah</a>
                        <form method="POST" action="{{ route('admin.room-types.destroy', $type) }}"
                            onsubmit="return confirm('Hapus tipe kamar ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="font-medium text-red-600 hover:underline">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">
                    <x-admin.empty-state title="Belum ada tipe kamar" text="Tambahkan tipe kamar pertama Anda."
                        icon="home-modern" />
                </td>
            </tr>
        @endforelse

        <x-slot:footer>
            <x-admin.pagination :paginator="$roomTypes" />
        </x-slot:footer>
    </x-admin.table>
@endsection