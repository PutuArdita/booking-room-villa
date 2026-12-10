@props(['bag' => 'default', 'list' => false])

@php($messages = $errors->getBag($bag))

@if ($messages->any())
    <x-alert type="error" class="mb-5">
        @if ($list)
            <ul class="list-disc space-y-0.5 pl-4">
                @foreach ($messages->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @else
            Periksa kembali isian Anda. Ada {{ $messages->count() }} kesalahan.
        @endif
    </x-alert>
@endif