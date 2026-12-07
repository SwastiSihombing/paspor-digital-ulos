@php
    $penenun = $ulos->penenun;
    $jenis = $ulos->jenisUlos;
    $fotoUtama = $ulos->fotoUtama();
    $daftarTahap = \App\Models\FotoProses::DAFTAR_TAHAP;

    $tampilanStatus = [
        'terverifikasi' => [
            'judul' => 'Tenun Tangan Terverifikasi',
            'keterangan' => 'Penenun dan proses tenun ulos ini sudah diperiksa sebelum paspornya diterbitkan.',
            'kelas' => 'bg-emerald-700 text-white',
            'ikon' => 'M5 13l4 4L19 7',
        ],
        'peninjauan_ulang' => [
            'judul' => 'Dalam peninjauan ulang',
            'keterangan' => 'Data penenun ulos ini sedang diperiksa ulang. Status terverifikasi akan tampil kembali setelah pemeriksaan selesai.',
            'kelas' => 'bg-amber-300 text-amber-950',
            'ikon' => 'M12 8v5m0 3h.01',
        ],
        'dicabut' => [
            'judul' => 'Paspor dicabut',
            'keterangan' => 'Paspor ini tidak berlaku lagi. Keaslian dan asal-usul ulos ini tidak dapat dijamin.',
            'kelas' => 'bg-red-700 text-white',
            'ikon' => 'M6 6l12 12M18 6L6 18',
        ],
    ][$statusPublik];

    // Hanya baris yang terisi yang ditampilkan ke pengunjung.
    $rincian = array_filter([
        'Bahan' => $ulos->bahan,
        'Ukuran' => $ulos->ukuran,
        'Warna' => $ulos->warna,
        'Lama pengerjaan' => $ulos->lama_pengerjaan_hari ? $ulos->lama_pengerjaan_hari.' hari' : null,
        'Selesai ditenun' => $ulos->tanggal_selesai?->translatedFormat('d F Y'),
        'Harga' => $ulos->harga !== null ? 'Rp '.number_format($ulos->harga, 0, ',', '.') : null,
    ], 'filled');

    $deskripsiHalaman = $statusPublik === 'dicabut'
        ? "Paspor {$ulos->kode_paspor} sudah dicabut dan tidak berlaku lagi."
        : "Paspor digital ulos {$jenis->nama} karya {$penenun->nama}: proses tenun, penenun, dan makna motifnya.";
@endphp

<x-layouts.publik :judul="'Paspor '.$ulos->kode_paspor" :deskripsi="$deskripsiHalaman">

    {{-- Status paspor --}}
    <section class="{{ $tampilanStatus['kelas'] }}">
        <div class="mx-auto flex max-w-3xl items-center gap-4 px-4 py-6 sm:px-6 sm:py-8">
            <span class="flex size-14 shrink-0 items-center justify-center rounded-full bg-white/20 ring-2 ring-current/30" aria-hidden="true">
                <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $tampilanStatus['ikon'] }}" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-semibold tracking-widest uppercase opacity-80">Status paspor</p>
                <h1 class="font-display text-2xl leading-tight font-bold sm:text-3xl">{{ $tampilanStatus['judul'] }}</h1>
                <p class="mt-1 text-sm opacity-90">{{ $tampilanStatus['keterangan'] }}</p>
            </div>
        </div>
    </section>

    <div class="mx-auto flex max-w-3xl flex-col gap-6 px-4 py-8 sm:px-6 sm:py-10">
        @if ($statusPublik === 'dicabut')
            <div class="rounded-3xl bg-white p-6 text-center shadow-sm ring-1 ring-krem-200 sm:p-8">
                <p class="text-sm text-stone-500">Kode paspor</p>
                <p class="mt-1 font-mono text-xl font-semibold tracking-wide">{{ $ulos->kode_paspor }}</p>
                <p class="mx-auto mt-4 max-w-md leading-relaxed text-stone-600">
                    Bila Anda membeli ulos dengan label ini, tanyakan kepada penjual tentang asal-usulnya.
                    Ulos berpaspor yang berlaku selalu menampilkan status hijau "Tenun Tangan Terverifikasi".
                </p>
                <a href="{{ route('penenun.index') }}" class="mt-6 inline-flex font-semibold text-marun-700 hover:underline">
                    Lihat penenun terverifikasi &rarr;
                </a>
            </div>
        @else
            {{-- Kartu paspor --}}
            <article class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-krem-200">
                @if ($fotoUtama)
                    <img src="{{ asset('storage/'.$fotoUtama->file_path) }}" alt="Ulos {{ $jenis->nama }} dengan kode paspor {{ $ulos->kode_paspor }}"
                        class="aspect-[4/3] w-full object-cover md:aspect-[16/10]">
                @elseif ($jenis->fotoAda())
                    <img src="{{ asset('storage/'.$jenis->foto) }}" alt="Contoh ulos {{ $jenis->nama }}" class="aspect-[4/3] w-full object-cover">
                @else
                    <div class="pola-motif aspect-[16/9] w-full" role="img" aria-label="Ilustrasi corak ulos {{ $jenis->nama }}"></div>
                @endif
                <div class="garis-ulos"></div>

                <div class="flex flex-col gap-5 p-6 sm:p-8">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-sm text-stone-500">Paspor ulos</p>
                            <h2 class="font-display text-3xl font-bold tracking-tight text-marun-800">Ulos {{ $jenis->nama }}</h2>
                        </div>
                        <p class="rounded-lg bg-krem-100 px-3 py-1.5 font-mono text-sm font-semibold tracking-wide">{{ $ulos->kode_paspor }}</p>
                    </div>

                    @if ($rincian)
                        <dl class="grid grid-cols-2 gap-x-6 gap-y-4 border-t border-krem-200 pt-5 sm:grid-cols-3">
                            @foreach ($rincian as $label => $isi)
                                <div>
                                    <dt class="text-xs font-semibold tracking-wider text-stone-500 uppercase">{{ $label }}</dt>
                                    <dd class="mt-0.5 font-medium">{{ $isi }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                </div>
            </article>

            {{-- Jejak proses dengan foto yang bisa diperbesar --}}
            @if ($ulos->fotoProses->isNotEmpty())
                <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-krem-200 sm:p-8"
                    x-data="{ foto: null }" @keydown.escape.window="foto = null">
                    <h2 class="font-display text-xl font-semibold">Jejak Proses Menenun</h2>
                    <p class="mt-1 text-sm text-stone-600">Foto diambil saat ulos ini dikerjakan. Ketuk foto untuk memperbesar.</p>

                    <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($ulos->fotoProses as $foto)
                            @php
                                $teksAlternatif = ($foto->keterangan ?: $daftarTahap[$foto->tahap]).' - ulos '.$jenis->nama;
                            @endphp
                            <figure>
                                @if ($foto->berkasAda())
                                    <button type="button" class="group block w-full overflow-hidden rounded-xl focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marun-600"
                                        aria-label="Perbesar foto: {{ $teksAlternatif }}"
                                        @click="foto = @js(['src' => asset('storage/'.$foto->file_path), 'alt' => $teksAlternatif, 'keterangan' => $daftarTahap[$foto->tahap].($foto->keterangan ? ' · '.$foto->keterangan : '')])">
                                        <img src="{{ asset('storage/'.$foto->file_path) }}" alt="{{ $teksAlternatif }}" loading="lazy"
                                            class="aspect-square w-full object-cover transition duration-300 group-hover:scale-105">
                                    </button>
                                @else
                                    {{-- Berkas hilang dari storage (mis. hosting dimulai ulang): tampilkan corak pengganti. --}}
                                    <div class="pola-motif flex aspect-square w-full items-end rounded-xl p-2" role="img"
                                        aria-label="Foto {{ mb_strtolower($daftarTahap[$foto->tahap]) }} sedang tidak tersedia">
                                        <span class="rounded bg-krem-50/95 px-2 py-0.5 text-[11px] font-medium text-stone-700">Foto tidak tersedia</span>
                                    </div>
                                @endif
                                <figcaption class="mt-2 text-xs">
                                    <span class="font-semibold text-marun-700">{{ $daftarTahap[$foto->tahap] }}</span>
                                    @if (filled($foto->keterangan))
                                        <span class="block text-stone-600">{{ $foto->keterangan }}</span>
                                    @endif
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>

                    <div x-cloak x-show="foto" x-transition.opacity role="dialog" aria-modal="true" aria-label="Foto proses diperbesar"
                        class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4" @click.self="foto = null">
                        <button type="button" @click="foto = null" x-ref="tutup"
                            x-effect="foto && $nextTick(() => $refs.tutup.focus())"
                            class="absolute top-4 right-4 flex size-11 items-center justify-center rounded-full bg-white/15 text-white hover:bg-white/25 focus-visible:outline-2 focus-visible:outline-white"
                            aria-label="Tutup foto">
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                            </svg>
                        </button>
                        <figure class="flex max-h-full flex-col items-center gap-3">
                            <img :src="foto?.src" :alt="foto?.alt" class="max-h-[80vh] max-w-full rounded-xl object-contain">
                            <figcaption class="text-center text-sm text-white/90" x-text="foto?.keterangan"></figcaption>
                        </figure>
                    </div>
                </section>
            @endif

            <div class="grid gap-6 md:grid-cols-2">
                {{-- Penenun --}}
                <section class="flex flex-col rounded-3xl bg-white p-6 shadow-sm ring-1 ring-krem-200">
                    <p class="text-xs font-semibold tracking-wider text-stone-500 uppercase">Ditenun oleh</p>
                    <div class="mt-3 flex items-center gap-4">
                        <x-publik.foto-penenun :penenun="$penenun" class="size-16 shrink-0 rounded-full text-2xl" />
                        <div>
                            <h2 class="font-display text-lg font-semibold">{{ $penenun->nama }}</h2>
                            <p class="text-sm text-stone-600">{{ $penenun->desa }}, Kec. {{ $penenun->kecamatan }}, Kab. {{ $penenun->kabupaten }}</p>
                        </div>
                    </div>
                    @if (filled($penenun->cerita))
                        <p class="mt-4 text-sm leading-relaxed text-stone-600">{{ \Illuminate\Support\Str::limit($penenun->cerita, 180) }}</p>
                    @endif
                    @if ($statusPublik === 'terverifikasi')
                        <a href="{{ route('penenun.show', $penenun) }}" class="mt-auto pt-4 text-sm font-semibold text-marun-700 hover:underline">
                            Lihat profil penenun &rarr;
                        </a>
                    @endif
                </section>

                {{-- Motif --}}
                <section class="flex flex-col rounded-3xl bg-white p-6 shadow-sm ring-1 ring-krem-200">
                    <p class="text-xs font-semibold tracking-wider text-stone-500 uppercase">Makna motif</p>
                    <h2 class="mt-3 font-display text-lg font-semibold">Ulos {{ $jenis->nama }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-stone-600">{{ \Illuminate\Support\Str::limit($jenis->makna, 200) }}</p>
                    <a href="{{ route('motif.show', $jenis) }}" class="mt-auto pt-4 text-sm font-semibold text-marun-700 hover:underline">
                        Baca selengkapnya &rarr;
                    </a>
                </section>
            </div>

            @if ($penenun->menerimaBooking())
                <section class="flex flex-col items-start gap-4 rounded-3xl bg-hitam p-6 text-krem-50 sm:flex-row sm:items-center sm:justify-between sm:p-8">
                    <div>
                        <h2 class="font-display text-xl font-semibold">Ingin melihat proses menenunnya?</h2>
                        <p class="mt-1 text-sm text-krem-200/80">{{ $penenun->nama }} menerima kunjungan pada hari {{ implode(', ', $penenun->namaHariTersedia()) }}.</p>
                    </div>
                    <a href="{{ route('kunjungan.create', $penenun) }}"
                        class="inline-flex shrink-0 items-center justify-center rounded-xl bg-marun-600 px-6 py-3 font-semibold text-white transition hover:bg-marun-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-krem-100">
                        Kunjungi Penenunnya
                    </a>
                </section>
            @endif

            @if ($statusPublik === 'terverifikasi' && $penenun->tanggal_verifikasi)
                <p class="text-center text-xs text-stone-500">
                    Identitas penenun diverifikasi pada {{ $penenun->tanggal_verifikasi->translatedFormat('d F Y') }}.
                </p>
            @endif
        @endif
    </div>
</x-layouts.publik>
