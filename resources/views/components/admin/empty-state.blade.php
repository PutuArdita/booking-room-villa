@props(['title', 'text' => null, 'icon' => 'inbox'])

<div class="flex flex-col items-center px-6 py-12 text-center">
    <span class="rounded-full bg-gray-100 p-3 text-gray-400">
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-7 w-7" />
    </span>
    <p class="mt-3 font-medium text-gray-900">{{ $title }}</p>
    @if ($text)
        <p class="mt-1 text-sm text-gray-500">{{ $text }}</p>
    @endif
    {{ $slot }}
</div>