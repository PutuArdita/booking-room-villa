@props(['title' => null, 'padding' => true])

<section {{ $attributes->merge(['class' => 'rounded-xl bg-white shadow-sm ring-1 ring-gray-200']) }}>
    @if ($title || isset($actions))
        <header class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-4">
            <h2 class="font-semibold text-gray-900">{{ $title }}</h2>
            @isset($actions)
                <div>{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div @class(['p-5' => $padding])>{{ $slot }}</div>
</section>