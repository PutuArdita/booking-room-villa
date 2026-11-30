@extends('layouts.public')

@section('title', __('Cek Status Booking') . ' - ' . config('villa.name'))

@section('content')
    @include('layouts._page-header', [
        'title' => __('Cek Status Booking'),
        'subtitle' => __('Masukkan kode booking dan email yang Anda gunakan saat memesan.'),
    ])

    <div class="mx-auto max-w-md px-4 py-12">
        <form method="POST" action="{{ route('booking.lookup.check') }}"
            class="space-y-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-sand-100">
            @csrf

            @if ($errors->any())
                <ul class="list-disc rounded-lg bg-red-50 p-3 pl-6 text-sm text-red-800">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('Kode booking') }}</label>
                <input type="text" name="code" value="{{ old('code', $code) }}" required maxlength="20" autocomplete="off"
                    class="input uppercase">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="input">
            </div>

            <x-button class="w-full">{{ __('Lihat Booking') }}</x-button>
            <p class="text-xs text-gray-500">{{ __('Kode ada di email konfirmasi booking Anda.') }}</p>
        </form>
    </div>
@endsection