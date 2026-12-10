@extends('layouts.admin')

@section('title', 'Ubah Pengguna')

@section('content')
    <x-admin.page-header title="Ubah Pengguna" :subtitle="$user->email">
        <x-slot:actions>
            <x-button :href="route('admin.users.index')" variant="secondary">Kembali</x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')
            @include('admin.users._form')
        </form>
    </x-admin.card>
@endsection