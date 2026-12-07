<x-layouts.publik :judul="$penenun->nama"
    :deskripsi="'Profil penenun ulos '.$penenun->nama.' dari '.$penenun->desa.', '.$penenun->kabupaten.'. Lihat ulos berpaspor karyanya dan pesan kunjungan.'">
    <section class="pola-tenun text-krem-50">
        <div class="mx-auto flex max-w-5xl flex-col items-center gap-6 px-4 py-12 text-center sm:flex-row sm:px-6 sm:py-14 sm:text-left">
            <x-publik.foto-penenun :penenun="$penenun" class="size-32 shrink-0 rounded-full text-5xl ring-4 ring-krem-50/80 sm:size-36" />
            <div>
                <p class="inline-flex items-center gap-1.5 rounded-full bg-emerald-600 px-3 py-1 text-xs font-semibold text-white">
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Penenun terverifikasi
                </p>
                <h1 class="mt-3 font-display text-3xl font-bold tracking-tight sm:text-4xl">{{ $penenun->nama }}</h1>
                <p class="mt-2 text-krem-100/90">{{ $penenun->desa }}, Kecamatan {{ $penenun->kecamatan }}, Kabupaten {{ $penenun->kabupaten }}</p>
            </div>
        </div>
    </section>

    <div class="mx-auto grid max-w-5xl gap-6 px-4 py-10 sm:px-6 sm:py-14 lg:grid-cols-[1fr_20rem]">
        <div class="flex flex-col gap-6">
            <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-krem-200 sm:p-8">
                <h2 class="font-display text-xl font-semibold">Cerita {{ $penenun->nama }}</h2>
                <p class="mt-3 leading-relaxed whitespace-pre-line text-stone-700">{{ $penenun->cerita ?: 'Penenun ini belum menuliskan ceritanya.' }}</p>
            </section>

            <section>
                <h2 class="font-display text-xl font-semibold">Ulos Berpaspor</h2>
                @if ($daftarUlos->isEmpty())
                    <p class="mt-3 rounded-2xl border border-dashed border-krem-300 p-6 text-center text-sm text-stone-500">
                        Belum ada ulos berpaspor dari penenun ini.
                    </p>
                @else
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        @foreach ($daftarUlos as $ulos)
                            <x-publik.kartu-ulos :ulos="$ulos" />
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <aside class="h-fit rounded-3xl bg-white p-6 shadow-sm ring-1 ring-krem-200 lg:sticky lg:top-24">
            <h2 class="font-display text-xl font-semibold">Kunjungi Penenun</h2>
            @if ($penenun->menerimaBooking())
                <p class="mt-2 text-sm leading-relaxed text-stone-600">
                    Lihat langsung proses menenun atau ikut kelas singkat. Kunjungan tersedia pada hari:
                </p>
                <ul class="mt-3 flex flex-wrap gap-2" aria-label="Hari kunjungan tersedia">
                    @foreach ($penenun->namaHariTersedia() as $hari)
                        <li class="rounded-full bg-krem-100 px-3 py-1 text-sm font-semibold text-marun-800">{{ $hari }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('kunjungan.create', $penenun) }}"
                    class="mt-5 flex w-full items-center justify-center rounded-xl bg-marun-600 px-5 py-3 font-semibold text-white transition hover:bg-marun-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marun-600">
                    Pesan Kunjungan
                </a>
                <p class="mt-3 text-xs leading-relaxed text-stone-500">
                    Demi privasi penenun, nomor kontak tidak ditampilkan. Tim kami akan menghubungi Anda lewat WhatsApp untuk konfirmasi.
                </p>
            @else
                <p class="mt-2 text-sm leading-relaxed text-stone-600">Saat ini penenun belum membuka jadwal kunjungan.</p>
            @endif
        </aside>
    </div>
</x-layouts.publik>
