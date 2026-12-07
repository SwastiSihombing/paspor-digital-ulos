<x-layouts.publik judul="Akses Ditolak" deskripsi="Anda tidak memiliki akses ke halaman ini.">
    <section class="mx-auto max-w-2xl px-4 py-20 text-center sm:px-6 sm:py-28">
        <p class="font-display text-7xl font-bold text-marun-200">403</p>
        <h1 class="mt-4 font-display text-3xl font-bold tracking-tight sm:text-4xl">Halaman tidak bisa dibuka</h1>
        <p class="mx-auto mt-4 max-w-md text-lg leading-relaxed text-stone-600">
            Anda tidak memiliki akses ke halaman ini, atau tautannya sudah kedaluwarsa.
        </p>
        <a href="{{ route('beranda') }}" class="mt-8 inline-flex items-center justify-center rounded-xl bg-marun-600 px-6 py-3 font-semibold text-white hover:bg-marun-700">
            Ke beranda
        </a>
    </section>
</x-layouts.publik>
