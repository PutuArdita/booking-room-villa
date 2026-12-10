@extends('layouts.admin')

@section('title', 'Blokir Tanggal')

@section('content')
    <x-admin.page-header title="Blokir Tanggal"
        subtitle="Kamar yang tidak dapat dipesan pada tanggal tertentu (perawatan, tamu langsung, dan sebagainya).">
        <x-slot:actions>
            <x-button :href="route('admin.blocked-dates.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah blokir
            </x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.table>
        <x-slot:head>
            <th>Kamar</th>
            <th>Tanggal</th>
            <th>Alasan</th>
            <th>Status</th>
            <th><span class="sr-only">Aksi</span></th>
        </x-slot:head>

        @forelse ($blocks as $block)
            @php
                $today = today();
                [$stateLabel, $stateTone] = match (true) {
                    $block->end_date->lt($today) => ['Selesai', 'gray'],
                    $block->start_date->gt($today) => ['Mendatang', 'blue'],
                    default => ['Berlangsung', 'orange'],
                };
            @endphp
            <tr class="hover:bg-gray-50">
                <td class="font-medium text-gray-900">{{ $block->room->roomType->name }} - {{ $block->room->name }}</td>
                <td class="whitespace-nowrap">
                    {{ $block->start_date->format('d/m/Y') }}
                    <span class="text-gray-400">&rarr;</span>
                    {{ $block->end_date->format('d/m/Y') }}
                </td>
                <td>{{ $block->reason ?: '-' }}</td>
                <td><x-admin.badge :tone="$stateTone">{{ $stateLabel }}</x-admin.badge></td>
                <td>
                    <div class="flex justify-end">
                        <form method="POST" action="{{ route('admin.blocked-dates.destroy', $block) }}"
                            onsubmit="return confirm('Hapus blokir ini?')">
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
                    <x-admin.empty-state title="Belum ada blokir"
                        text="Blokir tanggal untuk perawatan atau tamu yang memesan langsung." icon="no-symbol" />
                </td>
            </tr>
        @endforelse

        <x-slot:footer>
            <x-admin.pagination :paginator="$blocks" />
        </x-slot:footer>
    </x-admin.table>
@endsection