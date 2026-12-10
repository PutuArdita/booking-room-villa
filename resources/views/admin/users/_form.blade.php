@php($isSelf = isset($user) && $user->is(auth()->user()))

<x-admin.form-errors />

<div class="space-y-5">
    <x-admin.input name="name" label="Nama" :value="$user->name ?? ''" required maxlength="100" />
    <x-admin.input name="email" label="Email" type="email" :value="$user->email ?? ''" required maxlength="150" />

    <div>
        @if ($isSelf)
            <input type="hidden" name="role" value="{{ $user->role }}">
        @endif
        <x-admin.select name="role" label="Peran" :disabled="$isSelf" :hint="$isSelf ? 'Peran akun sendiri tidak dapat diubah.' : null">
            @foreach (['admin' => 'Admin', 'owner' => 'Owner'] as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $user->role ?? 'admin') === $value)>{{ $label }}</option>
            @endforeach
        </x-admin.select>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <x-admin.input name="password" type="password" autocomplete="new-password" :label="isset($user) ? 'Password baru' : 'Password'" :required="!isset($user)" :hint="isset($user) ? 'Kosongkan jika tidak diganti. Minimal 8 karakter.' : 'Minimal 8 karakter.'" />
        <x-admin.input name="password_confirmation" type="password" autocomplete="new-password" label="Ulangi password"
            :required="!isset($user)" />
    </div>

    <x-admin.form-actions :cancel="route('admin.users.index')" />
</div>