@extends('layouts.admin')

@section('title', 'Ubah Kamar')

@section('content')
    <x-admin.page-header title="Ubah Kamar" :subtitle="$room->name">
        <x-slot:actions>
            <x-button :href="route('admin.rooms.index')" variant="secondary">Kembali</x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.rooms.update', $room) }}">
            @csrf
            @method('PUT')
            @include('admin.rooms._form')
        </form>
    </x-admin.card>
@endsection