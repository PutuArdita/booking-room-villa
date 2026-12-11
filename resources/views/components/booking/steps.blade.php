@props(['current' => 1, 'done' => false])

@php($steps = [1 => __('Data tamu'), 2 => __('Pembayaran'), 3 => __('Selesai')])

<ol class="flex items-center gap-2 sm:gap-4" aria-label="{{ __('Langkah booking') }}">
    @foreach ($steps as $n => $label)
        <li @class(['flex items-center gap-2', 'flex-1' => !$loop->last]) @if ($n === $current) aria-current="step" @endif>
            <span @class([
                'flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-semibold',
                'bg-brand-600 text-white' => $n <= $current,
                'bg-white text-gray-400 ring-1 ring-gray-300' => $n > $current,
            ])>
                @if ($n < $current || ($done && $n === $current))
                    <x-heroicon-o-check class="h-4 w-4" />
                @else
                    {{ $n }}
                @endif
            </span>
            <span @class([
                'text-sm font-medium',
                'text-gray-900' => $n === $current,
                'hidden text-gray-500 sm:inline' => $n !== $current,
            ])>{{ $label }}</span>
            @unless ($loop->last)
                <span @class(['h-px flex-1', 'bg-brand-600' => $n < $current, 'bg-gray-300' => $n >= $current])
                    aria-hidden="true"></span>
            @endunless
        </li>
    @endforeach
</ol>