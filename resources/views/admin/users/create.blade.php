@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')
    <x-admin.page-header title="Tambah Pengguna">
        <x-slot:actions>
            <x-button :href="route('admin.users.index')" variant="secondary">Kembali</x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            @include('admin.users._form')
        </form>
    </x-admin.card>
@endsection