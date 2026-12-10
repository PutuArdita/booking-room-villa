@extends('layouts.admin')

@section('title', 'Ubah Tipe Kamar')

@section('content')
    <x-admin.page-header title="Ubah Tipe Kamar" :subtitle="$roomType->name">
        <x-slot:actions>
            <x-button :href="route('admin.room-types.index')" variant="secondary">Kembali</x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.room-types.update', $roomType) }}">
            @csrf
            @method('PUT')
            @include('admin.room-types._form')
        </form>
    </x-admin.card>

    <x-admin.card title="Foto kamar" class="mt-6 max-w-3xl">
        <x-admin.form-errors bag="photos" list />

        <form method="POST" action="{{ route('admin.room-types.images.store', $roomType) }}" enctype="multipart/form-data"
            class="space-y-3">
            @csrf
            <x-admin.file-input name="photos[]" label="Tambah foto"
                hint="Maksimal 10 file per unggahan, 2 MB per foto (jpg, png, webp)." multiple required
                accept="image/jpeg,image/png,image/webp" />
            <x-button>Unggah</x-button>
        </form>

        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3">
            @forelse ($roomType->images as $image)
                <div class="relative overflow-hidden rounded-lg ring-1 ring-gray-200">
                    <img src="{{ $image->url }}" alt="Foto {{ $roomType->name }}" loading="lazy"
                        class="aspect-[4/3] w-full object-cover">
                    <form method="POST" action="{{ route('admin.room-images.destroy', $image) }}" class="absolute right-2 top-2"
                        onsubmit="return confirm('Hapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button aria-label="Hapus foto"
                            class="rounded-full bg-white/90 p-1.5 text-red-600 shadow hover:bg-white">
                            <x-heroicon-o-trash class="h-4 w-4" />
                        </button>
                    </form>
                </div>
            @empty
                <p class="col-span-full text-sm text-gray-500">Belum ada foto.</p>
            @endforelse
        </div>
    </x-admin.card>
@endsection