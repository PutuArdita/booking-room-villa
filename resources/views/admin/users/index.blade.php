@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    <x-admin.page-header title="Pengguna" subtitle="Akun admin dan owner yang dapat masuk ke panel ini.">
        <x-slot:actions>
            <x-button :href="route('admin.users.create')">
                <x-heroicon-o-plus class="h-4 w-4" /> Tambah pengguna
            </x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.table>
        <x-slot:head>
            <th>Nama</th>
            <th>Email</th>
            <th>Peran</th>
            <th>Status</th>
            <th><span class="sr-only">Aksi</span></th>
        </x-slot:head>

        @foreach ($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="font-medium text-gray-900">
                    {{ $user->name }}
                    @if ($user->is(auth()->user()))
                        <span class="font-normal text-gray-500">(Anda)</span>
                    @endif
                </td>
                <td>{{ $user->email }}</td>
                <td>
                    <x-admin.badge :tone="$user->role === 'owner' ? 'blue' : 'gray'" :dot="false">
                        {{ ucfirst($user->role) }}
                    </x-admin.badge>
                </td>
                <td>
                    <x-admin.badge :tone="$user->is_active ? 'green' : 'gray'">
                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                    </x-admin.badge>
                </td>
                <td>
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('admin.users.edit', $user) }}"
                            class="font-medium text-brand-700 hover:underline">Ubah</a>
                        @unless ($user->is(auth()->user()))
                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}"
                                onsubmit="return confirm('Ubah status akun ini?')">
                                @csrf
                                @method('PATCH')
                                <button @class([
                                    'font-medium hover:underline',
                                    'text-red-600' => $user->is_active,
                                    'text-green-700' => !$user->is_active,
                                ])>{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                        @endunless
                    </div>
                </td>
            </tr>
        @endforeach

        <x-slot:footer>
            <x-admin.pagination :paginator="$users" />
        </x-slot:footer>
    </x-admin.table>
@endsection