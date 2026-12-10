@extends('layouts.admin')

@section('title', 'Kategori Galeri')

@section('content')
    <x-admin.page-header title="Kategori Galeri" subtitle="Kelompok foto di halaman Galeri (tab penyaring di situs).">
        <x-slot:actions>
            <x-button :href="route('admin.gallery.index')" variant="secondary">Kembali ke galeri</x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.form-errors list />

    <x-admin.card title="Tambah kategori" class="mb-6">
        <form method="POST" action="{{ route('admin.gallery-categories.store') }}"
            class="grid gap-4 sm:grid-cols-6 sm:items-end">
            @csrf
            <div class="sm:col-span-2"><x-admin.input name="name" label="Nama (Indonesia)" required maxlength="60" /></div>
            <div class="sm:col-span-2"><x-admin.input name="name_en" label="Nama (English)" maxlength="60" /></div>
            <x-admin.input name="sort_order" label="Urutan" type="number" min="0" max="999" value="0" />
            <x-button>Tambah</x-button>
        </form>
    </x-admin.card>

    <div class="space-y-3">
        @foreach ($categories as $category)
            <x-admin.card>
                <form method="POST" action="{{ route('admin.gallery-categories.update', $category) }}"
                    class="grid gap-4 sm:grid-cols-6 sm:items-end">
                    @csrf
                    @method('PUT')
                    <div class="sm:col-span-2">
                        <x-admin.input name="name" label="Nama (Indonesia)" bag="inline" :use-old="false"
                            :value="$category->name" required maxlength="60" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-admin.input name="name_en" label="Nama (English)" bag="inline" :use-old="false"
                            :value="$category->name_en" maxlength="60" />
                    </div>
                    <x-admin.input name="sort_order" label="Urutan" type="number" min="0" max="999" bag="inline"
                        :use-old="false" :value="$category->sort_order" />
                    <x-button>Simpan</x-button>
                </form>

                <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3 text-sm text-gray-500">
                    <span>{{ $category->images_count }} foto</span>
                    <form method="POST" action="{{ route('admin.gallery-categories.destroy', $category) }}"
                        onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="font-medium text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
            </x-admin.card>
        @endforeach
    </div>
@endsection