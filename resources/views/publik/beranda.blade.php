<x-layouts.publik judul="Setiap Helai Punya Cerita"
    deskripsi="Pastikan ulos Anda ditenun tangan. Pindai QR pada label untuk melihat paspor digitalnya: siapa penenunnya, bagaimana prosesnya, dan apa makna motifnya.">

    {{-- Hero --}}
    <section class="pola-tenun relative overflow-hidden text-krem-50">
        <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-[1.15fr_1fr] lg:py-24">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold tracking-wider text-krem-100 uppercase ring-1 ring-white/15">
                    <span class="size-1.5 rounded-full bg-marun-200" aria-hidden="true"></span>
                    Paspor Digital Ulos
                </p>
                <h1 class="mt-5 font-display text-4xl leading-[1.1] font-bold tracking-tight sm:text-5xl lg:text-6xl">
                    Setiap Helai<br>Punya Cerita
                </h1>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-krem-100/90">
                    Ulos tenun tangan dikerjakan berhari-hari hingga berminggu-minggu oleh penenun di Tanah Batak.
                    Paspor digital mencatat siapa penenunnya, bagaimana prosesnya, dan apa makna motifnya,
                    cukup dengan memindai QR pada label ulos.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('cek') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-marun-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-black/20 transition hover:bg-marun-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-krem-100">
                        Cek Keaslian Ulos
                    </a>
                    <a href="{{ route('penenun.index') }}"
                        class="inline-flex items-center justify-center rounded-xl px-6 py-3.5 font-semibold text-krem-50 ring-1 ring-krem-100/40 transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-krem-100">
                        Kenali Penenun
                    </a>
                </div>

                <dl class="mt-10 grid max-w-md grid-cols-3 gap-4 border-t border-white/15 pt-6">
                    @foreach ([
                        'Penenun terverifikasi' => $jumlahPenenun,
                        'Ulos berpaspor' => $jumlahUlos,
                        'Motif dikenalkan' => $jumlahMotif,
                    ] as $label => $angka)
                        <div class="flex flex-col">
                            <dt class="text-xs leading-snug text-krem-200/80">{{ $label }}</dt>
                            <dd class="order-first font-display text-3xl font-semibold">{{ $angka }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Ilustrasi kartu paspor --}}
            <div class="relative mx-auto w-full max-w-sm" aria-hidden="true">
                <div class="absolute -inset-4 rotate-3 rounded-3xl bg-marun-600/40"></div>
                <div class="relative overflow-hidden rounded-3xl bg-krem-50 text-hitam shadow-2xl">
                    <div class="flex items-center justify-between bg-marun-700 px-5 py-3 text-krem-50">
                        <span class="text-xs font-semibold tracking-widest uppercase">Paspor Ulos</span>
                        <span class="font-mono text-xs">PDU-2026-0001</span>
                    </div>
                    <div class="garis-ulos h-16!"></div>
                    <div class="space-y-4 p-5">
                        <div class="flex items-center gap-2 rounded-xl bg-emerald-50 px-3 py-2 text-sm font-semibold text-emerald-800 ring-1 ring-emerald-200">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Tenun Tangan Terverifikasi
                        </div>
                        <div class="flex items-end justify-between gap-4">
                            <div class="space-y-2">
                                <p class="font-display text-xl font-semibold">Ulos Ragi Hotang</p>
                                <p class="text-sm text-stone-600">Ditenun 21 hari</p>
                                <p class="text-sm text-stone-600">Samosir, Sumatera Utara</p>
                            </div>
                            {{-- Ikon QR sederhana, hanya hiasan --}}
                            <svg class="size-20 shrink-0 text-hitam" viewBox="0 0 21 21" fill="currentColor">
                                <path d="M0 0h7v7H0zM1 1v5h5V1zM2 2h3v3H2zM14 0h7v7h-7zM15 1v5h5V1zM16 2h3v3h-3zM0 14h7v7H0zM1 15v5h5v-5zM2 16h3v3H2zM9 0h2v2H9zM9 3h1v3H9zM11 4h2v2h-2zM8 8h3v1H8zM12 8h2v3h-2zM15 9h3v1h-3zM19 8h2v3h-2zM9 10h2v2H9zM0 9h2v1H0zM3 8h2v3H3zM8 13h2v3H8zM11 14h3v1h-3zM15 12h2v2h-2zM18 13h3v2h-3zM14 16h2v2h-2zM17 17h4v1h-4zM9 18h4v1H9zM12 19h1v2h-1zM16 19h2v2h-2zM19 19h2v2h-2z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Masalah --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <x-publik.judul-bagian label="Mengapa perlu paspor" judul="Ulos mesin atau tenun tangan?">
                Kini banyak kain bermotif ulos dibuat mesin secara massal dan dijual seolah-olah tenun tangan.
                Bagi wisatawan keduanya sulit dibedakan, sehingga penenun yang bekerja berminggu-minggu kehilangan pembeli
                dan cerita di balik ulos ikut hilang.
            </x-publik.judul-bagian>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-krem-200 bg-white p-6 shadow-sm">
                    <p class="inline-flex size-10 items-center justify-center rounded-full bg-emerald-100 text-emerald-700" aria-hidden="true">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    </p>
                    <h3 class="mt-4 font-display text-lg font-semibold">Tenun tangan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-stone-600">Dikerjakan helai demi helai di alat tenun tradisional, dengan nama penenun yang jelas.</p>
                </div>
                <div class="rounded-2xl border border-krem-200 bg-white p-6 shadow-sm">
                    <p class="inline-flex size-10 items-center justify-center rounded-full bg-stone-200 text-stone-600" aria-hidden="true">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" /></svg>
                    </p>
                    <h3 class="mt-4 font-display text-lg font-semibold">Buatan mesin</h3>
                    <p class="mt-2 text-sm leading-relaxed text-stone-600">Diproduksi massal dalam waktu singkat, tanpa jejak siapa yang membuatnya.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Cara kerja --}}
    <section id="cara-kerja" class="scroll-mt-20 bg-krem-100">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
            <x-publik.judul-bagian label="Cara kerja" judul="Tiga langkah menuju ulos berpaspor" :tengah="true" />

            <ol class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['Penenun menenun dan didokumentasikan', 'Proses di alat tenun difoto sebagai bukti, dan identitas penenun diperiksa oleh tim kami.'],
                    ['Paspor diterbitkan', 'Setelah bukti lengkap, ulos mendapat kode paspor unik dan label QR yang dipasang pada kain.'],
                    ['Pindai QR untuk cek keaslian', 'Pembeli memindai QR dengan kamera ponsel untuk melihat penenun, proses, dan makna motifnya.'],
                ] as $urutan => [$judul, $isi])
                    <li class="relative rounded-2xl bg-white p-6 shadow-sm ring-1 ring-krem-200">
                        <span class="flex size-11 items-center justify-center rounded-full bg-marun-600 font-display text-lg font-semibold text-white" aria-hidden="true">{{ $urutan + 1 }}</span>
                        <h3 class="mt-5 font-display text-lg font-semibold">{{ $judul }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-600">{{ $isi }}</p>
                    </li>
                @endforeach
            </ol>

            <div class="mx-auto mt-12 max-w-xl rounded-2xl bg-hitam p-6 text-krem-50 sm:p-8">
                <p class="font-display text-xl font-semibold">Tidak bisa memindai QR?</p>
                <p class="mt-1 text-sm text-krem-200/80">Ketik kode paspor yang tertera di bawah QR pada label ulos.</p>
                <x-publik.form-cek :gelap="true" class="mt-4" />
            </div>
        </div>
    </section>

    {{-- Penenun --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <x-publik.judul-bagian label="Penenun" judul="Tangan di balik setiap ulos">
                Kenali penenun yang identitas dan proses tenunnya sudah kami verifikasi.
            </x-publik.judul-bagian>
            <a href="{{ route('penenun.index') }}" class="font-semibold text-marun-700 hover:underline">Lihat semua penenun &rarr;</a>
        </div>

        @if ($daftarPenenun->isEmpty())
            <p class="mt-10 rounded-2xl border border-dashed border-krem-300 p-8 text-center text-stone-500">Belum ada penenun terverifikasi.</p>
        @else
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($daftarPenenun as $penenun)
                    <x-publik.kartu-penenun :penenun="$penenun" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Motif --}}
    <section class="bg-white">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <x-publik.judul-bagian label="Motif ulos" judul="Setiap motif punya makna">
                    Ulos diberikan pada momen penting dalam adat Batak, dan setiap motif membawa doa yang berbeda.
                </x-publik.judul-bagian>
                <a href="{{ route('motif.index') }}" class="font-semibold text-marun-700 hover:underline">Semua motif &rarr;</a>
            </div>

            @if ($daftarMotif->isEmpty())
                <p class="mt-10 rounded-2xl border border-dashed border-krem-300 p-8 text-center text-stone-500">Belum ada motif yang dikenalkan.</p>
            @else
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($daftarMotif as $motif)
                        <x-publik.kartu-motif :motif="$motif" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Ajakan berkunjung --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
        <div class="relative overflow-hidden rounded-3xl bg-marun-700 px-6 py-12 text-center text-krem-50 sm:px-12">
            <div class="garis-ulos absolute inset-x-0 top-0"></div>
            <h2 class="font-display text-3xl font-semibold sm:text-4xl">Kunjungi Penenunnya</h2>
            <p class="mx-auto mt-3 max-w-xl text-krem-100/90">
                Lihat langsung proses menenun atau ikut kelas singkat bersama penenun di desanya.
                Pesan jadwal kunjungan, tim kami akan menghubungi Anda lewat WhatsApp.
            </p>
            <a href="{{ route('penenun.index') }}"
                class="mt-8 inline-flex items-center justify-center rounded-xl bg-krem-50 px-6 py-3.5 font-semibold text-marun-800 transition hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-krem-50">
                Pilih Penenun untuk Dikunjungi
            </a>
        </div>
    </section>
</x-layouts.publik>
