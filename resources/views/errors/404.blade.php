<x-layouts.publik judul="Halaman Tidak Ditemukan" deskripsi="Halaman yang Anda cari tidak ada atau sudah dipindahkan.">
    <section class="mx-auto max-w-2xl px-4 py-20 text-center sm:px-6 sm:py-28">
        <p class="font-display text-7xl font-bold text-marun-200">404</p>
        <h1 class="mt-4 font-display text-3xl font-bold tracking-tight sm:text-4xl">Halaman tidak ditemukan</h1>
        <p class="mx-auto mt-4 max-w-md text-lg leading-relaxed text-stone-600">
            Halaman yang Anda cari tidak ada, sudah dipindahkan, atau belum dibuka untuk umum.
        </p>
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ route('beranda') }}" class="inline-flex items-center justify-center rounded-xl bg-marun-600 px-6 py-3 font-semibold text-white hover:bg-marun-700">
                Ke beranda
            </a>
            <a href="{{ route('cek') }}" class="inline-flex items-center justify-center rounded-xl px-6 py-3 font-semibold text-marun-700 ring-1 ring-krem-300 hover:bg-white">
                Cek paspor ulos
            </a>
        </div>
    </section>
</x-layouts.publik>
