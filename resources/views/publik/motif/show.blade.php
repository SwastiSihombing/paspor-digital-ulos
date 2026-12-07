<x-layouts.publik :judul="'Ulos '.$motif->nama" :deskripsi="\Illuminate\Support\Str::limit('Ulos '.$motif->nama.': '.$motif->makna, 155)">
    <section class="relative">
        @if ($motif->foto)
            <img src="{{ asset('storage/'.$motif->foto) }}" alt="Contoh ulos {{ $motif->nama }}" class="h-56 w-full object-cover sm:h-72">
        @else
            <div class="pola-motif h-40 w-full sm:h-56" role="img" aria-label="Ilustrasi corak ulos {{ $motif->nama }}"></div>
        @endif
    </section>

    <div class="mx-auto max-w-3xl px-4 sm:px-6">
        <article class="relative -mt-16 rounded-3xl bg-white p-6 shadow-lg ring-1 ring-krem-200 sm:p-10">
            <a href="{{ route('motif.index') }}" class="text-sm font-semibold text-marun-700 hover:underline">&larr; Semua motif</a>
            <h1 class="mt-3 font-display text-4xl font-bold tracking-tight text-marun-800">Ulos {{ $motif->nama }}</h1>
            @if (filled($motif->asal_daerah))
                <p class="mt-2 text-stone-600">Asal daerah: {{ $motif->asal_daerah }}</p>
            @endif

            <section class="mt-8">
                <h2 class="font-display text-xl font-semibold">Makna</h2>
                <p class="mt-2 leading-relaxed whitespace-pre-line text-stone-700">{{ $motif->makna }}</p>
            </section>

            @if (filled($motif->penggunaan_adat))
                <section class="mt-8">
                    <h2 class="font-display text-xl font-semibold">Penggunaan dalam Adat</h2>
                    <p class="mt-2 leading-relaxed whitespace-pre-line text-stone-700">{{ $motif->penggunaan_adat }}</p>
                </section>
            @endif

            @if (filled($motif->sumber_referensi))
                <section class="mt-8 border-t border-krem-200 pt-6">
                    <h2 class="text-sm font-semibold tracking-wider text-stone-500 uppercase">Sumber</h2>
                    <p class="mt-2 text-sm leading-relaxed whitespace-pre-line text-stone-600">{{ $motif->sumber_referensi }}</p>
                </section>
            @endif
        </article>

        <section class="py-12">
            <h2 class="font-display text-xl font-semibold">Ulos {{ $motif->nama }} Berpaspor</h2>
            @if ($daftarUlos->isEmpty())
                <p class="mt-3 rounded-2xl border border-dashed border-krem-300 p-6 text-center text-sm text-stone-500">
                    Belum ada ulos berpaspor dengan motif ini.
                </p>
            @else
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ($daftarUlos as $ulos)
                        <x-publik.kartu-ulos :ulos="$ulos" :tampilkan-penenun="true" />
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layouts.publik>
