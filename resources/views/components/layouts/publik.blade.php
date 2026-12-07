@props([
    'judul',
    'deskripsi' => 'Paspor Digital Ulos membantu Anda memastikan ulos ditenun tangan, mengenal penenunnya, dan memahami makna motifnya.',
])

@php
    $judulLengkap = $judul.' - Paspor Digital Ulos';

    // [nama route, label, pola route yang dianggap aktif]
    $daftarMenu = [
        ['beranda', 'Beranda', ['beranda']],
        ['cek', 'Cek Paspor', ['cek', 'paspor.*']],
        ['penenun.index', 'Penenun', ['penenun.*', 'kunjungan.*']],
        ['motif.index', 'Motif Ulos', ['motif.*']],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $judulLengkap }}</title>
        <meta name="description" content="{{ $deskripsi }}">
        <meta property="og:title" content="{{ $judulLengkap }}">
        <meta property="og:description" content="{{ $deskripsi }}">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:site_name" content="Paspor Digital Ulos">
        <meta property="og:locale" content="id_ID">
        <meta name="theme-color" content="#1c1412">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col bg-krem-50 font-sans text-hitam antialiased">
        <a href="#konten"
            class="sr-only z-50 rounded-md bg-white px-4 py-2 font-semibold focus:not-sr-only focus:fixed focus:top-3 focus:left-3">
            Lewati ke konten
        </a>

        <header class="sticky top-0 z-40 bg-hitam text-krem-100 shadow-sm" x-data="{ menuTerbuka: false }"
            @keydown.escape.window="menuTerbuka = false">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
                <a href="{{ route('beranda') }}" class="flex items-center gap-2.5" aria-label="Paspor Digital Ulos, ke beranda">
                    <span class="garis-ulos size-7 rounded-sm ring-1 ring-white/20" aria-hidden="true"></span>
                    <span class="font-display text-lg font-semibold tracking-tight">Paspor Digital Ulos</span>
                </a>

                <nav class="hidden items-center gap-1 md:flex" aria-label="Menu utama">
                    @foreach ($daftarMenu as [$rute, $label, $polaAktif])
                        @php $aktif = request()->routeIs(...$polaAktif); @endphp
                        <a href="{{ route($rute) }}" @if ($aktif) aria-current="page" @endif
                            class="rounded-full px-4 py-2 text-sm font-medium transition {{ $aktif ? 'bg-marun-600 text-white' : 'text-krem-100 hover:bg-white/10' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                <button type="button" class="-mr-2 rounded-md p-2 hover:bg-white/10 md:hidden" @click="menuTerbuka = ! menuTerbuka"
                    aria-controls="menu-ponsel" :aria-expanded="menuTerbuka" aria-label="Buka atau tutup menu">
                    <svg x-show="! menuTerbuka" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-cloak x-show="menuTerbuka" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <nav id="menu-ponsel" x-cloak x-show="menuTerbuka" x-transition.opacity class="border-t border-white/10 px-4 pb-4 md:hidden" aria-label="Menu utama">
                @foreach ($daftarMenu as [$rute, $label, $polaAktif])
                    @php $aktif = request()->routeIs(...$polaAktif); @endphp
                    <a href="{{ route($rute) }}" @if ($aktif) aria-current="page" @endif
                        class="mt-1 block rounded-lg px-4 py-3 font-medium {{ $aktif ? 'bg-marun-600 text-white' : 'hover:bg-white/10' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
            <div class="garis-ulos"></div>
        </header>

        <main id="konten" class="flex-1">
            {{ $slot }}
        </main>

        <footer class="bg-hitam text-krem-100">
            <div class="garis-ulos"></div>
            <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <p class="font-display text-xl font-semibold">Paspor Digital Ulos</p>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-krem-200/80">
                        Setiap ulos tenun tangan punya cerita: siapa penenunnya, berapa lama dikerjakan, dan apa makna motifnya.
                        Paspor digital membantu cerita itu sampai ke tangan Anda.
                    </p>
                </div>
                <div>
                    <p class="text-sm font-semibold tracking-wider text-krem-200 uppercase">Jelajahi</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($daftarMenu as [$rute, $label])
                            <li><a href="{{ route($rute) }}" class="text-krem-200/80 hover:text-white">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-semibold tracking-wider text-krem-200 uppercase">Cara memakai</p>
                    <p class="mt-3 text-sm leading-relaxed text-krem-200/80">
                        Pindai QR pada label ulos dengan kamera ponsel, atau ketik kode paspornya di halaman
                        <a href="{{ route('cek') }}" class="underline hover:text-white">Cek Paspor</a>.
                    </p>
                </div>
            </div>
            <div class="border-t border-white/10 px-4 py-5 text-center text-xs text-krem-200/60">
                &copy; {{ now()->year }} Paspor Digital Ulos &middot; Menjaga cerita di balik setiap helai ulos
                @if (config('app.demo_notice'))
                    <p class="mt-2 text-krem-200/80">Data penenun di situs ini adalah data contoh untuk keperluan demo.</p>
                @endif
            </div>
        </footer>
    </body>
</html>
