@props(['judul'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $judul }} - Paspor Digital Ulos</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-krem-50 font-sans text-hitam antialiased" x-data="{ menuTerbuka: false }" @keydown.escape.window="menuTerbuka = false">
        {{-- Bilah atas, hanya di layar kecil --}}
        <header class="flex items-center justify-between bg-hitam px-4 py-3 text-krem-100 lg:hidden">
            <span class="font-semibold">Paspor Digital Ulos</span>
            <button type="button" class="rounded-md p-2 hover:bg-white/10" @click="menuTerbuka = true"
                aria-controls="sidebar" :aria-expanded="menuTerbuka" aria-label="Buka menu">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </header>

        <div x-cloak x-show="menuTerbuka" @click="menuTerbuka = false" class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>

        <aside id="sidebar"
            class="invisible fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-hitam transition-all lg:visible lg:translate-x-0"
            :class="menuTerbuka && 'visible! translate-x-0!'">
            <div class="garis-ulos"></div>
            <div class="flex items-center justify-between px-4 py-4 text-krem-100">
                <span class="font-semibold">Paspor Digital Ulos</span>
                <button type="button" class="rounded-md px-2 hover:bg-white/10 lg:hidden" @click="menuTerbuka = false" aria-label="Tutup menu">&times;</button>
            </div>

            <nav class="flex flex-1 flex-col gap-1 overflow-y-auto px-3" aria-label="Menu utama">
                <x-nav-admin :href="route('admin.dashboard')" :aktif="request()->routeIs('admin.dashboard')">Dashboard</x-nav-admin>
                <x-nav-admin :href="route('admin.penenun.index')" :aktif="request()->routeIs('admin.penenun.*')">Penenun</x-nav-admin>
                <x-nav-admin :href="route('admin.jenis-ulos.index')" :aktif="request()->routeIs('admin.jenis-ulos.*')">Jenis Ulos</x-nav-admin>
                <x-nav-admin :href="route('admin.ulos.index')" :aktif="request()->routeIs('admin.ulos.*')">Ulos</x-nav-admin>
                <x-nav-admin :href="route('admin.booking.index')" :aktif="request()->routeIs('admin.booking.*')">Booking</x-nav-admin>
            </nav>

            <div class="border-t border-white/10 p-4 text-sm text-krem-100">
                <p class="truncate font-medium">{{ auth()->user()->name }}</p>
                <p class="text-xs text-stone-400">{{ ucfirst(auth()->user()->role) }}</p>
                <a href="{{ route('admin.password.edit') }}" class="mt-1 mb-3 inline-block text-xs text-krem-200 underline hover:text-white">Ubah password</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-tombol varian="sekunder" class="w-full">Keluar</x-tombol>
                </form>
            </div>
        </aside>

        <main class="p-4 sm:p-6 lg:ml-64 lg:p-8">
            <div class="mx-auto flex max-w-5xl flex-col gap-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h1 class="text-2xl font-semibold text-marun-800">{{ $judul }}</h1>
                    @isset($aksi)
                        <div class="flex flex-wrap gap-2">{{ $aksi }}</div>
                    @endisset
                </div>

                @if (session('sukses'))
                    <x-alert>{{ session('sukses') }}</x-alert>
                @endif
                @if (session('gagal'))
                    <x-alert jenis="gagal">{{ session('gagal') }}</x-alert>
                @endif
                @if ($errors->any())
                    <x-alert jenis="gagal">Ada isian yang perlu diperbaiki. {{ $errors->first() }}</x-alert>
                @endif

                {{ $slot }}
            </div>
        </main>
    </body>
</html>
