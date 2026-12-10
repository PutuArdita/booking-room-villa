@extends('layouts.admin')

@section('title', 'Galeri')

@section('content')
    <x-admin.page-header title="Galeri" subtitle="Foto yang tampil di halaman Galeri situs.">
        <x-slot:actions>
            <x-button :href="route('admin.gallery-categories.index')" variant="secondary">Kelola kategori</x-button>
        </x-slot:actions>
    </x-admin.page-header>

    @if ($categories->isEmpty())
        <x-alert type="warning" class="mb-6">Belum ada kategori. Buat kategori dulu lewat tombol "Kelola kategori".</x-alert>
    @else
        <x-admin.card title="Unggah foto" class="mb-6">
            <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <x-admin.form-errors bag="upload" list />

                <div class="grid gap-4 sm:grid-cols-3">
                    <x-admin.select name="gallery_category_id" label="Kategori" bag="upload" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('gallery_category_id', request('kategori')) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </x-admin.select>

                    <div class="sm:col-span-2">
                        <x-admin.file-input name="photos[]" label="Foto"
                            hint="Maksimal 10 file, 8 MB per foto (jpg, png, webp). Foto otomatis diperkecil." multiple required
                            accept="image/jpeg,image/png,image/webp" />
                    </div>
                </div>

                <x-button>Unggah</x-button>
            </form>
        </x-admin.card>
    @endif

    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('admin.gallery.index') }}" @class([
            'rounded-full border px-3 py-1.5 font-medium transition',
            'border-brand-600 bg-brand-600 text-white' => !request('kategori'),
            'border-gray-300 bg-white text-gray-700 hover:border-brand-600' => request('kategori'),
        ])>Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('admin.gallery.index', ['kategori' => $category->id]) }}" @class([
                'rounded-full border px-3 py-1.5 font-medium transition',
                'border-brand-600 bg-brand-600 text-white' => request('kategori') == $category->id,
                'border-gray-300 bg-white text-gray-700 hover:border-brand-600' => request('kategori') != $category->id,
            ])>{{ $category->name }} ({{ $category->images_count }})</a>
        @endforeach
    </div>

    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
        @forelse ($images as $image)
            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                <img src="{{ $image->url }}" alt="" loading="lazy" class="aspect-square w-full object-cover">
                <div class="flex items-center gap-2 p-2">
                    <form method="POST" action="{{ route('admin.gallery.update', $image) }}" class="min-w-0 flex-1">
                        @csrf
                        @method('PATCH')
                        <select name="gallery_category_id" onchange="this.form.submit()" aria-label="Pindahkan ke kategori"
                            class="w-full rounded-lg border border-gray-300 bg-white py-1.5 text-sm">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($image->gallery_category_id === $category->id)>
                                    {{ $category->name }}</option>
                            @endforeach
                        </select>
                    </form>
                    <form method="POST" action="{{ route('admin.gallery.destroy', $image) }}"
                        onsubmit="return confirm('Hapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button aria-label="Hapus foto" class="rounded-lg p-2 text-gray-400 hover:bg-red-50 hover:text-red-600">
                            <x-heroicon-o-trash class="h-5 w-5" />
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                <x-admin.empty-state title="Belum ada foto" text="Unggah foto pertama lewat formulir di atas." icon="photo" />
            </div>
        @endforelse
    </div>

    @if ($images->total() > 0)
        <div class="mt-4 rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
            <x-admin.pagination :paginator="$images" />
        </div>
    @endif
@endsection