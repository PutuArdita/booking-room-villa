@extends('layouts.admin')

@section('title', 'Tambah Kamar')

@section('content')
    <x-admin.page-header title="Tambah Kamar">
        <x-slot:actions>
            <x-button :href="route('admin.rooms.index')" variant="secondary">Kembali</x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.rooms.store') }}">
            @csrf
            @include('admin.rooms._form')
        </form>
    </x-admin.card>
@endsection