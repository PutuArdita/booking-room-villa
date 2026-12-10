@extends('layouts.admin')

@section('title', 'Akun Saya')

@section('content')
    <x-admin.page-header title="Akun Saya" subtitle="Kelola nama dan password Anda." />

    <div class="grid gap-6 lg:grid-cols-2">
        <x-admin.card title="Profil">
            <form method="POST" action="{{ route('admin.account.profile') }}" class="space-y-5">
                @csrf
                @method('PUT')
                <x-admin.form-errors bag="profile" />

                <x-admin.input name="name" label="Nama" bag="profile" :value="auth()->user()->name" required
                    maxlength="100" />

                <dl class="space-y-1 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Email</dt>
                        <dd>{{ auth()->user()->email }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Peran</dt>
                        <dd class="capitalize">{{ auth()->user()->role }}</dd>
                    </div>
                </dl>

                <x-button>Simpan</x-button>
            </form>
        </x-admin.card>

        <x-admin.card title="Ganti password">
            <form method="POST" action="{{ route('admin.account.password') }}" class="space-y-5">
                @csrf
                @method('PUT')
                <x-admin.form-errors bag="password" />

                <x-admin.input name="current_password" label="Password saat ini" type="password" bag="password"
                    autocomplete="current-password" required />
                <x-admin.input name="password" label="Password baru" type="password" bag="password"
                    autocomplete="new-password" hint="Minimal 8 karakter." required />
                <x-admin.input name="password_confirmation" label="Ulangi password baru" type="password" bag="password"
                    autocomplete="new-password" required />

                <x-button>Ganti password</x-button>
            </form>
        </x-admin.card>
    </div>
@endsection