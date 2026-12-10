@extends('layouts.admin')

@section('title', 'Tambah Tipe Kamar')

@section('content')
    <x-admin.page-header title="Tambah Tipe Kamar">
        <x-slot:actions>
            <x-button :href="route('admin.room-types.index')" variant="secondary">Kembali</x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.room-types.store') }}">
            @csrf
            @include('admin.room-types._form')
        </form>
    </x-admin.card>
@endsection