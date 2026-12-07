<x-layouts.publik judul="Penenun Ulos"
    deskripsi="Kenali penenun ulos yang identitas dan proses tenunnya sudah diverifikasi, dan pesan kunjungan ke tempat mereka menenun.">
    <section class="pola-tenun text-krem-50">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-16">
            <h1 class="font-display text-4xl font-bold tracking-tight sm:text-5xl">Penenun Ulos</h1>
            <p class="mt-4 max-w-2xl text-lg text-krem-100/90">
                Mereka menenun ulos helai demi helai di rumah dan desanya. Semua penenun di sini sudah diverifikasi oleh tim Paspor Digital Ulos.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
        @if ($daftarPenenun->isEmpty())
            <p class="rounded-2xl border border-dashed border-krem-300 p-10 text-center text-stone-500">Belum ada penenun terverifikasi.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($daftarPenenun as $penenun)
                    <x-publik.kartu-penenun :penenun="$penenun" />
                @endforeach
            </div>

            <div class="mt-10">{{ $daftarPenenun->links() }}</div>
        @endif
    </section>
</x-layouts.publik>
