@php
    $penenun = $ulos->penenun;
    $jenis = $ulos->jenisUlos;
    $fotoUtama = $ulos->fotoProses->firstWhere('tahap', 'selesai') ?? $ulos->fotoProses->first();
    $labelTahap = \App\Models\FotoProses::DAFTAR_TAHAP;

    // Hanya baris yang terisi yang ditampilkan ke pengunjung.
    $rincian = array_filter([
        'Bahan' => $ulos->bahan,
        'Ukuran' => $ulos->ukuran,
        'Warna' => $ulos->warna,
        'Lama pengerjaan' => $ulos->lama_pengerjaan_hari ? $ulos->lama_pengerjaan_hari.' hari' : null,
        'Selesai ditenun' => $ulos->tanggal_selesai?->translatedFormat('d F Y'),
        'Harga' => $ulos->harga !== null ? 'Rp '.number_format($ulos->harga, 0, ',', '.') : null,
    ], 'filled');
@endphp

<x-layouts.publik :judul="'Paspor '.$ulos->kode_paspor">
    @if ($statusPublik === 'dicabut')
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 p-5 text-red-900">
            <p class="text-lg font-semibold">Paspor ini sudah dicabut</p>
            <p class="mt-2 text-sm">
                Paspor <span class="font-mono font-semibold">{{ $ulos->kode_paspor }}</span> tidak berlaku lagi,
                sehingga keaslian dan asal-usul ulos ini tidak dapat dijamin oleh Paspor Digital Ulos.
            </p>
        </div>
    @else
        {{-- Kartu paspor --}}
        <article class="overflow-hidden rounded-lg border border-krem-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 bg-marun-700 px-5 py-3 text-krem-50">
                <p class="text-xs font-semibold tracking-widest uppercase">Paspor Ulos</p>
                @if ($statusPublik === 'terverifikasi')
                    <p class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        {{ \App\Models\Ulos::DAFTAR_STATUS_PUBLIK['terverifikasi'] }}
                    </p>
                @else
                    <p class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                        {{ \App\Models\Ulos::DAFTAR_STATUS_PUBLIK[$statusPublik] }}
                    </p>
                @endif
            </div>

            @if ($statusPublik === 'peninjauan_ulang')
                <p class="border-b border-amber-200 bg-amber-50 px-5 py-3 text-sm text-amber-900">
                    Data penenun ulos ini sedang diperiksa ulang oleh tim Paspor Digital Ulos.
                    Status terverifikasi akan tampil kembali setelah pemeriksaan selesai.
                </p>
            @endif

            @if ($fotoUtama)
                <img src="{{ asset('storage/'.$fotoUtama->file_path) }}" alt="Ulos {{ $jenis->nama }} {{ $ulos->kode_paspor }}"
                    class="aspect-[4/3] w-full object-cover">
            @elseif ($jenis->foto)
                <img src="{{ asset('storage/'.$jenis->foto) }}" alt="Contoh ulos {{ $jenis->nama }}"
                    class="aspect-[4/3] w-full object-cover">
            @else
                <div class="flex aspect-[4/3] w-full flex-col items-center justify-center gap-3 bg-krem-100 text-sm text-stone-500">
                    <div class="garis-ulos w-24 rounded"></div>
                    Foto ulos belum tersedia
                </div>
            @endif

            <div class="flex flex-col gap-5 p-5">
                <div>
                    <p class="text-sm text-stone-500">Ulos</p>
                    <h1 class="text-2xl font-semibold text-marun-800">{{ $jenis->nama }}</h1>
                    <p class="mt-1 font-mono text-sm tracking-wide">{{ $ulos->kode_paspor }}</p>
                </div>

                @if ($rincian)
                    <dl class="grid grid-cols-2 gap-x-4 gap-y-3 border-t border-krem-200 pt-4 text-sm">
                        @foreach ($rincian as $label => $isi)
                            <div>
                                <dt class="text-stone-500">{{ $label }}</dt>
                                <dd class="font-medium">{{ $isi }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </div>
        </article>

        {{-- Makna jenis ulos --}}
        <section class="flex flex-col gap-3 rounded-lg border border-krem-200 bg-white p-5">
            <h2 class="text-lg font-semibold">Makna Ulos {{ $jenis->nama }}</h2>
            <p class="text-sm whitespace-pre-line">{{ $jenis->makna }}</p>

            @if (filled($jenis->penggunaan_adat))
                <div class="text-sm">
                    <p class="font-semibold text-marun-700">Penggunaan dalam adat</p>
                    <p class="whitespace-pre-line">{{ $jenis->penggunaan_adat }}</p>
                </div>
            @endif

            @if (filled($jenis->asal_daerah) || filled($jenis->sumber_referensi))
                <div class="border-t border-krem-200 pt-3 text-xs text-stone-500">
                    @if (filled($jenis->asal_daerah))
                        <p>Asal daerah: {{ $jenis->asal_daerah }}</p>
                    @endif
                    @if (filled($jenis->sumber_referensi))
                        <p class="whitespace-pre-line">Sumber: {{ $jenis->sumber_referensi }}</p>
                    @endif
                </div>
            @endif
        </section>

        {{-- Penenun --}}
        <section class="flex flex-col gap-4 rounded-lg border border-krem-200 bg-white p-5">
            <h2 class="text-lg font-semibold">Ditenun oleh</h2>

            <div class="flex items-center gap-4">
                @if ($penenun->foto)
                    <img src="{{ asset('storage/'.$penenun->foto) }}" alt="Foto {{ $penenun->nama }}" class="size-16 shrink-0 rounded-full object-cover">
                @else
                    <div class="flex size-16 shrink-0 items-center justify-center rounded-full bg-marun-100 text-xl font-semibold text-marun-700" aria-hidden="true">
                        {{ mb_strtoupper(mb_substr($penenun->nama, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <p class="font-semibold">{{ $penenun->nama }}</p>
                    <p class="text-sm text-stone-500">
                        {{ $penenun->desa }}, Kec. {{ $penenun->kecamatan }}, Kab. {{ $penenun->kabupaten }}
                    </p>
                </div>
            </div>

            @if (filled($penenun->cerita))
                <p class="text-sm whitespace-pre-line">{{ $penenun->cerita }}</p>
            @endif

            @if ($penenun->terima_kunjungan)
                <div class="rounded-md bg-krem-100 px-4 py-3 text-sm">
                    <p class="font-semibold">Menerima kunjungan ke tempat menenun</p>
                    @if (filled($penenun->hari_tersedia))
                        <p class="text-stone-600">Hari tersedia: {{ $penenun->hari_tersedia }}</p>
                    @endif
                </div>
            @endif
        </section>

        {{-- Jejak proses --}}
        @if ($ulos->fotoProses->isNotEmpty())
            <section class="flex flex-col gap-3 rounded-lg border border-krem-200 bg-white p-5">
                <h2 class="text-lg font-semibold">Jejak Proses Menenun</h2>
                <div class="grid grid-cols-2 gap-3">
                    @foreach ($ulos->fotoProses as $foto)
                        <figure class="flex flex-col gap-1.5">
                            <img src="{{ asset('storage/'.$foto->file_path) }}" alt="{{ $foto->keterangan ?: $labelTahap[$foto->tahap] }}"
                                class="aspect-square w-full rounded-md object-cover" loading="lazy">
                            <figcaption class="text-xs">
                                <span class="font-semibold text-marun-700">{{ $labelTahap[$foto->tahap] }}</span>
                                @if (filled($foto->keterangan))
                                    <span class="block text-stone-600">{{ $foto->keterangan }}</span>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($penenun->tanggal_verifikasi)
            <p class="text-center text-xs text-stone-500">
                Identitas penenun diverifikasi pada {{ $penenun->tanggal_verifikasi->translatedFormat('d F Y') }}.
            </p>
        @endif
    @endif
</x-layouts.publik>
