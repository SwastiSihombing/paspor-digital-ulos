<x-layouts.publik judul="Paspor Tidak Ditemukan"
    deskripsi="Ulos dengan kode ini tidak terdaftar di Paspor Digital Ulos.">
    <section class="mx-auto max-w-2xl px-4 py-16 text-center sm:px-6 sm:py-24">
        <div class="mx-auto flex size-16 items-center justify-center rounded-full bg-amber-100 text-amber-700" aria-hidden="true">
            <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="7" />
                <path stroke-linecap="round" d="M20 20l-3.5-3.5M8.5 8.5l5 5M13.5 8.5l-5 5" />
            </svg>
        </div>
        <h1 class="mt-6 font-display text-3xl font-bold tracking-tight sm:text-4xl">Paspor tidak ditemukan</h1>
        <p class="mt-2 font-mono text-sm tracking-wide text-stone-500">{{ \Illuminate\Support\Str::limit($kode, 40) }}</p>
        <p class="mx-auto mt-4 max-w-lg text-lg leading-relaxed text-stone-600">
            Ulos dengan kode ini tidak terdaftar, kemungkinan bukan ulos berpaspor.
            Periksa lagi kode pada label, lalu coba sekali lagi.
        </p>

        <div class="mt-8 rounded-3xl bg-white p-6 text-left shadow-sm ring-1 ring-krem-200">
            <p class="mb-3 font-semibold">Cek ulang kode paspor</p>
            <x-publik.form-cek :nilai="\Illuminate\Support\Str::limit($kode, 40, '')" />
        </div>

        <p class="mt-8 text-sm text-stone-600">
            Ragu dengan ulos yang Anda beli?
            <a href="{{ route('beranda') }}#cara-kerja" class="font-semibold text-marun-700 hover:underline">Pelajari cara kerja paspor</a>.
        </p>
    </section>
</x-layouts.publik>
