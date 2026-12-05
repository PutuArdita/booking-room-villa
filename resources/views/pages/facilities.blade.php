@extends('layouts.public')

@section('title', __('Fasilitas') . ' - ' . config('villa.name'))

@section('content')
@include('layouts._page-header', [
    'title' => __('Fasilitas Kami'),
    'subtitle' => __('Semua yang Anda butuhkan untuk menginap dengan nyaman.'),
])

@php($locale = app()->getLocale())

<div class="mx-auto max-w-7xl px-4 py-12 lg:px-6">
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach (config('villa.facilities') as $facility)
        @php($hasImage = !empty($facility['image']) && file_exists(public_path($facility['image'])))

        <article data-reveal style="--reveal-delay: {{ ($loop->index % 3) * 100 }}ms"
            class="overflow-hidden rounded-md bg-white shadow-sm ring-1 ring-sand-100">
            @if ($hasImage)
                <img src="{{ asset($facility['image']) }}" alt="{{ $facility['name'][$locale] }}" loading="lazy"
                    class="aspect-[4/3] w-full object-cover">
            @endif

            <div class="flex items-start gap-4 p-5">
                <x-dynamic-component :component="'heroicon-o-' . $facility['icon']"
                    class="h-9 w-9 shrink-0 stroke-1 text-brand-800" />

                <div>
                    <h2 class="font-display text-xl font-semibold text-gray-900">{{ $facility['name'][$locale] }}</h2>
                    <p class="mt-1 text-sm leading-relaxed text-gray-600">{{ $facility['description'][$locale] }}</p>
                </div>
            </div>
        </article>
        @endforeach
    </div>
</div>
@endsection