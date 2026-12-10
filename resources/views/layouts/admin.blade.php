<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') - {{ config('villa.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    <script>try { if (localStorage.getItem('adminSidebarCollapsed') === '1') document.documentElement.classList.add('sidebar-collapsed'); } catch (e) { }</script>
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>

<body class="min-h-screen bg-gray-50 font-sans text-gray-800 antialiased"
    x-data="adminShell(@js($pendingVerification ?? 0), @js(route('admin.notifications.count')))"
    :class="{ 'overflow-hidden': sidebarOpen }" @keydown.escape.window="sidebarOpen = false">

    @php
        $flash = collect([['success', session('success')], ['error', session('error')]])
            ->filter(fn($f) => filled($f[1]))
            ->map(fn($f) => ['type' => $f[0], 'message' => $f[1]])
            ->values()
            ->all();
    @endphp

    <div x-data="toasts(@js($flash))" aria-live="polite"
        class="pointer-events-none fixed inset-x-0 top-20 z-[60] flex flex-col items-end gap-2 px-4 sm:left-auto sm:right-4 sm:w-96 sm:px-0">
        <template x-for="toast in items" :key="toast.id">
            <div class="toast-in pointer-events-auto flex w-full items-start gap-3 rounded-xl bg-white p-4 shadow-lg ring-1 ring-black/5"
                :role="toast.type === 'error' ? 'alert' : 'status'">
                <x-heroicon-o-x-circle x-show="toast.type === 'error'" class="h-6 w-6 shrink-0 text-red-600" />
                <x-heroicon-o-check-circle x-show="toast.type !== 'error'" class="h-6 w-6 shrink-0 text-green-600" />
                <p class="flex-1 pt-0.5 text-sm text-gray-800" x-text="toast.message"></p>
                <button type="button" class="rounded p-0.5 text-gray-400 hover:text-gray-600" @click="remove(toast.id)"
                    aria-label="Tutup pesan">
                    <x-heroicon-o-x-mark class="h-5 w-5" />
                </button>
            </div>
        </template>
    </div>

    @php($isOwner = auth()->user()->role === 'owner')

    {{-- Latar gelap saat laci menu terbuka (mobile) --}}
    <div x-show="sidebarOpen" x-cloak x-transition.opacity aria-hidden="true"
        class="fixed inset-0 z-40 bg-black/50 lg:hidden" @click="sidebarOpen = false"></div>

    {{-- Sidebar --}}
    <aside
        class="admin-sidebar fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-brand-900 text-brand-100 transition-[width,translate] duration-200 max-lg:-translate-x-full"
        :style="sidebarOpen ? 'translate: none' : ''">
        <div class="flex h-16 shrink-0 items-center justify-between px-5">
            <a href="{{ route('admin.dashboard') }}"
                class="sidebar-brand flex flex-1 items-center gap-2 font-display text-xl font-semibold text-white">
                <span class="sidebar-label">{{ config('villa.name') }}</span>
                <span
                    class="sidebar-label rounded bg-white/10 px-1.5 py-0.5 font-sans text-[10px] font-medium uppercase tracking-wider">Admin</span>
                <span class="sidebar-initial">{{ strtoupper(mb_substr(config('villa.name'), 0, 1)) }}</span>
            </a>
            <button type="button" class="rounded-lg p-1.5 text-brand-100 hover:bg-white/10 lg:hidden"
                @click="sidebarOpen = false" aria-label="Tutup menu">
                <x-heroicon-o-x-mark class="h-5 w-5" />
            </button>
        </div>

        <nav class="sidebar-scroll flex-1 space-y-4 overflow-y-auto px-3 py-3" aria-label="Menu admin">
            <div class="space-y-1">
                <x-admin.nav-link :href="route('admin.dashboard')" icon="squares-2x2"
                    :active="request()->routeIs('admin.dashboard')">Dasbor</x-admin.nav-link>
            </div>

            <div>
                <p class="sidebar-label mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-brand-100/50">
                    Operasional</p>
                <div class="space-y-1">
                    <x-admin.nav-link :href="route('admin.reservations.index')" icon="clipboard-document-list"
                        :active="request()->routeIs('admin.reservations.*')">
                        Reservasi
                        <x-slot:badge>
                            <span x-show="pending > 0" x-cloak x-text="pending"
                                class="rounded-full bg-orange-500 px-2 py-0.5 text-xs font-semibold text-white"></span>
                        </x-slot:badge>
                    </x-admin.nav-link>
                    <x-admin.nav-link :href="route('admin.calendar')" icon="calendar-days"
                        :active="request()->routeIs('admin.calendar')">Kalender</x-admin.nav-link>
                    <x-admin.nav-link :href="route('admin.blocked-dates.index')" icon="no-symbol"
                        :active="request()->routeIs('admin.blocked-dates.*')">Blokir Tanggal</x-admin.nav-link>
                </div>
            </div>

            <div>
                <p class="sidebar-label mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-brand-100/50">
                    Kamar</p>
                <div class="space-y-1">
                    <x-admin.nav-link :href="route('admin.room-types.index')" icon="home-modern"
                        :active="request()->routeIs('admin.room-types.*')">Tipe Kamar</x-admin.nav-link>
                    <x-admin.nav-link :href="route('admin.rooms.index')" icon="key"
                        :active="request()->routeIs('admin.rooms.*')">Kamar</x-admin.nav-link>
                    @if (Route::has('admin.amenities.index'))
                        <x-admin.nav-link :href="route('admin.amenities.index')" icon="sparkles"
                            :active="request()->routeIs('admin.amenities.*')">Fasilitas Kamar</x-admin.nav-link>
                    @endif
                </div>
            </div>

            <div>
                <p class="sidebar-label mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-brand-100/50">
                    Konten</p>
                <div class="space-y-1">
                    <x-admin.nav-link :href="route('admin.gallery.index')" icon="photo"
                        :active="request()->routeIs('admin.gallery.*', 'admin.gallery-categories.*')">Galeri</x-admin.nav-link>
                </div>
            </div>

            @if ($isOwner)
                <div>
                    <p class="sidebar-label mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-brand-100/50">
                        Pengaturan</p>
                    <div class="space-y-1">
                        <x-admin.nav-link :href="route('admin.reports.index')" icon="chart-bar"
                            :active="request()->routeIs('admin.reports.*')">Laporan</x-admin.nav-link>
                        <x-admin.nav-link :href="route('admin.users.index')" icon="users"
                            :active="request()->routeIs('admin.users.*')">Pengguna</x-admin.nav-link>
                    </div>
                </div>
            @endif
        </nav>

        <div class="shrink-0 border-t border-white/10 p-3">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" title="Lihat situs"
                class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-brand-100/80 transition hover:bg-white/5 hover:text-white">
                <x-heroicon-o-arrow-top-right-on-square class="h-5 w-5 shrink-0" /> <span class="sidebar-label">Lihat
                    situs</span>
            </a>
        </div>
    </aside>

    <div class="admin-content transition-[padding] duration-200 lg:pl-64">
        {{-- Bilah atas --}}
        <header
            class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-gray-200 bg-white/90 px-4 backdrop-blur lg:px-8">
            <button type="button" class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 lg:hidden"
                @click="sidebarOpen = true" aria-label="Buka menu">
                <x-heroicon-o-bars-3 class="h-6 w-6" />
            </button>
            <button type="button" class="hidden rounded-lg p-2 text-gray-600 hover:bg-gray-100 lg:inline-flex"
                @click="toggleCollapse()" :aria-expanded="! collapsed" aria-label="Ciutkan atau lebarkan menu"
                title="Ciutkan atau lebarkan menu">
                <x-heroicon-o-chevron-double-left class="collapse-icon h-5 w-5 transition-transform" />
            </button>
            <nav aria-label="Posisi halaman" class="min-w-0 flex-1 truncate text-sm text-gray-500">
                <span>Admin</span>
                <span class="mx-2">/</span>
                <span class="font-medium text-gray-900">@yield('title', 'Dasbor')</span>
            </nav>

            {{-- Notifikasi --}}
            <a href="{{ route('admin.reservations.index', ['status' => 'perlu_verifikasi']) }}"
                class="relative rounded-full p-2 text-gray-600 hover:bg-gray-100"
                aria-label="Pembayaran menunggu verifikasi" title="Pembayaran menunggu verifikasi">
                <x-heroicon-o-bell class="h-6 w-6" />
                <span x-show="pending > 0" x-cloak x-text="pending"
                    class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-orange-500 px-1 text-xs font-semibold text-white"></span>
            </a>

            {{-- Profil --}}
            <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                <button type="button"
                    class="flex items-center gap-2 rounded-full py-1 pl-1 pr-2 hover:bg-gray-100 sm:pr-3"
                    @click="open = ! open" :aria-expanded="open" aria-haspopup="true">
                    <span
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-sm font-semibold text-white">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="hidden text-left text-sm leading-tight sm:block">
                        <span class="block font-medium text-gray-900">{{ auth()->user()->name }}</span>
                        <span class="block text-xs capitalize text-gray-500">{{ auth()->user()->role }}</span>
                    </span>
                    <x-heroicon-o-chevron-down class="hidden h-4 w-4 text-gray-500 sm:block" />
                </button>

                <div x-show="open" x-cloak x-transition
                    class="absolute right-0 mt-2 w-56 rounded-xl bg-white py-2 shadow-lg ring-1 ring-black/5">
                    <p class="truncate border-b border-gray-100 px-4 pb-2 text-xs text-gray-500">
                        {{ auth()->user()->email }}
                    </p>
                    <a href="{{ route('admin.account.edit') }}"
                        class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-50">
                        <x-heroicon-o-user-circle class="h-5 w-5 text-gray-500" /> Akun saya
                    </a>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener"
                        class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-50">
                        <x-heroicon-o-arrow-top-right-on-square class="h-5 w-5 text-gray-500" /> Lihat situs
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button
                            class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-red-600 hover:bg-gray-50">
                            <x-heroicon-o-arrow-right-on-rectangle class="h-5 w-5" /> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="px-4 py-6 lg:px-8">
            <div class="mx-auto max-w-7xl">

                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>