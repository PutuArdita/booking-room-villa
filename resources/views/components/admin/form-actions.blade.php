@props(['cancel', 'submit' => 'Simpan'])

<div class="flex flex-wrap items-center gap-3 border-t border-gray-100 pt-5">
    <x-button>{{ $submit }}</x-button>
    <x-button :href="$cancel" variant="secondary">Batal</x-button>
</div>