@props(['href', 'icon', 'active' => false])

<a href="{{ $href }}" title="{{ trim(strip_tags((string) $slot)) }}" @if ($active) aria-current="page" @endif @class([
    'sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition',
    'bg-white/10 text-white' => $active,
    'text-brand-100/80 hover:bg-white/5 hover:text-white' => !$active,
])>
    <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-5 w-5 shrink-0" />
    <span class="sidebar-label flex-1">{{ $slot }}</span>
    <span class="sidebar-label">{{ $badge ?? '' }}</span>
</a>