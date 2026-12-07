<x-layouts.publik judul="Motif Ulos"
    deskripsi="Kenali makna dan penggunaan adat berbagai motif ulos Batak, dari Ragi Hotang hingga Mangiring.">
    <section class="pola-tenun text-krem-50">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-16">
            <h1 class="font-display text-4xl font-bold tracking-tight sm:text-5xl">Motif Ulos</h1>
            <p class="mt-4 max-w-2xl text-lg text-krem-100/90">
                Dalam adat Batak, ulos diberikan pada momen penting kehidupan. Setiap motif membawa makna dan doa yang berbeda.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
        @if ($daftarMotif->isEmpty())
            <p class="rounded-2xl border border-dashed border-krem-300 p-10 text-center text-stone-500">Belum ada motif yang dikenalkan.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($daftarMotif as $motif)
                    <x-publik.kartu-motif :motif="$motif" />
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.publik>
