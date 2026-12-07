@php
    $daftarTahap = \App\Models\FotoProses::DAFTAR_TAHAP;
    $adalahAdmin = auth()->user()->isAdmin();
    // Foto di alat tenun terakhir pada paspor terbit tidak boleh dihapus.
    $buktiTerakhirTerkunci = $ulos->status_paspor === 'terverifikasi'
        && $ulos->fotoProses->where('tahap', 'di_alat_tenun')->count() === 1;
@endphp

<x-layouts.admin :judul="'Ulos '.$ulos->kode_paspor">
    <x-slot:aksi>
        {{-- Menerbitkan dan mencabut paspor hanya untuk admin. --}}
        @if ($adalahAdmin && $ulos->status_paspor === 'draft')
            <form method="POST" action="{{ route('admin.ulos.terbitkan', $ulos) }}">
                @csrf
                @method('PATCH')
                <x-tombol varian="sukses">Terbitkan Paspor</x-tombol>
            </form>
        @elseif ($adalahAdmin && $ulos->status_paspor === 'terverifikasi')
            <form method="POST" action="{{ route('admin.ulos.cabut', $ulos) }}"
                onsubmit="return confirm('Cabut paspor {{ $ulos->kode_paspor }}? Paspor yang dicabut tidak bisa diterbitkan lagi, dan pemindai QR akan melihat bahwa paspor tidak berlaku.')">
                @csrf
                @method('PATCH')
                <x-tombol varian="sekunder">Cabut Paspor</x-tombol>
            </form>
        @endif
        <x-tombol :href="route('admin.ulos.edit', $ulos)">Ubah</x-tombol>
        @if ($ulos->status_paspor === 'draft' && $adalahAdmin)
            <form method="POST" action="{{ route('admin.ulos.destroy', $ulos) }}"
                onsubmit="return confirm('Hapus ulos ini beserta foto prosesnya?')">
                @csrf
                @method('DELETE')
                <x-tombol varian="bahaya">Hapus</x-tombol>
            </form>
        @endif
    </x-slot:aksi>

    {{-- Status penerbitan --}}
    @if ($ulos->status_paspor === 'draft')
        <div class="rounded-lg border border-krem-200 bg-krem-100 px-5 py-4 text-sm">
            @if ($kekuranganTerbit)
                <p class="font-semibold">Paspor masih draft dan belum bisa diterbitkan:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($kekuranganTerbit as $kekurangan)
                        <li>{{ $kekurangan }}</li>
                    @endforeach
                </ul>
            @else
                <p>
                    Paspor masih <strong>draft</strong> dan sudah memenuhi syarat.
                    @if ($adalahAdmin)
                        Klik <strong>Terbitkan Paspor</strong> supaya QR code bisa diunduh dan dicetak.
                    @else
                        Minta admin untuk menerbitkannya.
                    @endif
                </p>
            @endif
        </div>
    @elseif ($ulos->statusPublik() === 'peninjauan_ulang')
        <div class="rounded-lg border border-amber-300 bg-amber-50 px-5 py-4 text-sm text-amber-900">
            Penenun sedang diverifikasi ulang, sehingga halaman publik paspor ini menampilkan status
            <strong>"Dalam peninjauan ulang"</strong>. Status kembali "Terverifikasi" setelah penenun diverifikasi.
        </div>
    @elseif ($ulos->status_paspor === 'dicabut')
        <x-alert jenis="gagal">Paspor ini sudah dicabut. Halaman publiknya menampilkan peringatan bahwa paspor tidak berlaku, dan QR code tidak bisa diunduh lagi.</x-alert>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-lg border border-krem-200 bg-white p-5 lg:col-span-2">
            <dl class="grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-stone-500">Kode paspor</dt>
                    <dd class="font-mono font-medium">{{ $ulos->kode_paspor }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Status paspor</dt>
                    <dd><x-badge-status :status="$ulos->status_paspor" /></dd>
                </div>
                <div>
                    <dt class="text-stone-500">Jenis ulos</dt>
                    <dd class="font-medium">
                        <a class="text-marun-700 hover:underline" href="{{ route('admin.jenis-ulos.show', $ulos->jenisUlos) }}">{{ $ulos->jenisUlos->nama }}</a>
                    </dd>
                </div>
                <div>
                    <dt class="text-stone-500">Penenun</dt>
                    <dd class="flex flex-wrap items-center gap-2 font-medium">
                        <a class="text-marun-700 hover:underline" href="{{ route('admin.penenun.show', $ulos->penenun) }}">{{ $ulos->penenun->nama }}</a>
                        @if ($ulos->penenun->status_verifikasi !== 'terverifikasi')
                            <x-badge-status :status="$ulos->penenun->status_verifikasi" />
                        @endif
                    </dd>
                </div>
                @foreach ([
                    'Bahan' => $ulos->bahan,
                    'Ukuran' => $ulos->ukuran,
                    'Warna' => $ulos->warna,
                    'Lama pengerjaan' => $ulos->lama_pengerjaan_hari ? $ulos->lama_pengerjaan_hari.' hari' : null,
                    'Tanggal selesai' => $ulos->tanggal_selesai?->translatedFormat('d F Y'),
                    'Harga' => $ulos->harga !== null ? 'Rp '.number_format($ulos->harga, 0, ',', '.') : null,
                    'Jumlah scan' => $ulos->log_scan_count.' kali',
                ] as $label => $isi)
                    <div>
                        <dt class="text-stone-500">{{ $label }}</dt>
                        <dd class="font-medium">{{ filled($isi) ? $isi : '-' }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        {{-- QR code --}}
        <div class="flex flex-col items-center gap-3 rounded-lg border border-krem-200 bg-white p-5 text-center text-sm">
            <h2 class="self-start font-semibold">QR Code</h2>
            @if ($qr)
                <div class="w-full max-w-48 [&>svg]:h-auto [&>svg]:w-full" role="img" aria-label="QR code paspor {{ $ulos->kode_paspor }}">
                    {!! $qr !!}
                </div>
                <a href="{{ route('paspor.show', $ulos) }}" target="_blank" rel="noopener"
                    class="break-all text-xs text-marun-700 hover:underline">{{ route('paspor.show', $ulos) }}</a>
                <div class="flex w-full flex-col gap-2">
                    <x-tombol :href="route('admin.ulos.qr', $ulos)">Unduh QR (SVG)</x-tombol>
                    <x-tombol varian="sekunder" :href="route('admin.ulos.label', $ulos)" target="_blank" rel="noopener">Cetak Label</x-tombol>
                </div>
            @else
                <p class="py-6 text-stone-500">QR code tersedia setelah paspor diterbitkan.</p>
            @endif
        </div>
    </div>

    {{-- Foto proses --}}
    <section class="flex flex-col gap-3">
        <h2 class="text-lg font-semibold">Foto Proses</h2>

        @if ($ulos->fotoProses->isEmpty())
            <p class="rounded-lg border border-krem-200 bg-white px-5 py-8 text-center text-sm text-stone-500">
                Belum ada foto proses. Minimal satu foto tahap "Di alat tenun" dibutuhkan untuk menerbitkan paspor.
            </p>
        @else
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($ulos->fotoProses as $foto)
                    <figure class="flex flex-col overflow-hidden rounded-lg border border-krem-200 bg-white">
                        @if ($foto->berkasAda())
                            <img src="{{ asset('storage/'.$foto->file_path) }}" alt="{{ $foto->keterangan ?: $daftarTahap[$foto->tahap] }}"
                                class="aspect-square w-full object-cover" loading="lazy">
                        @else
                            <div class="flex aspect-square w-full items-center justify-center border-b border-dashed border-amber-400 bg-amber-50 p-3 text-center text-xs text-amber-800">
                                Berkas foto hilang dari storage. Hapus lalu unggah ulang.
                            </div>
                        @endif
                        <figcaption class="flex flex-1 flex-col gap-2 p-3 text-xs">
                            <div class="flex-1">
                                <p class="font-semibold text-marun-700">{{ $daftarTahap[$foto->tahap] }}</p>
                                @if (filled($foto->keterangan))
                                    <p class="text-stone-600">{{ $foto->keterangan }}</p>
                                @endif
                            </div>
                            @if ($buktiTerakhirTerkunci && $foto->tahap === 'di_alat_tenun')
                                <p class="text-stone-500">Bukti wajib paspor terbit, tidak bisa dihapus.</p>
                            @else
                                <form method="POST" action="{{ route('admin.ulos.foto-proses.destroy', [$ulos, $foto]) }}"
                                    onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-700 hover:underline">Hapus foto</button>
                                </form>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.ulos.foto-proses.store', $ulos) }}" enctype="multipart/form-data"
            class="flex flex-col gap-4 rounded-lg border border-krem-200 bg-white p-5">
            @csrf
            <h3 class="font-semibold">Tambah Foto Proses</h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="foto" class="block text-sm font-medium">
                        Foto <span class="text-marun-600" aria-hidden="true">*</span>
                    </label>
                    <input id="foto" name="foto[]" type="file" multiple required accept="image/jpeg,image/png,image/webp"
                        class="mt-1 block w-full rounded-md text-sm">
                    <p class="mt-1 text-xs text-stone-500">Boleh pilih beberapa foto sekaligus (maksimal 10). JPG, PNG, atau WEBP, maksimal 2 MB per foto.</p>
                    @php $errorFoto = $errors->first('foto') ?: $errors->first('foto.*'); @endphp
                    @if ($errorFoto)
                        <p class="mt-1 text-sm text-red-700">{{ $errorFoto }}</p>
                    @endif
                </div>
                <x-select name="tahap" label="Tahap" :pilihan="$daftarTahap" :wajib="true" />
            </div>
            <x-input name="keterangan" label="Keterangan" bantuan="Opsional, berlaku untuk semua foto yang diunggah. Contoh: Benang mulai dipasang di alat tenun" />
            <div>
                <x-tombol>Unggah Foto</x-tombol>
            </div>
        </form>
    </section>
</x-layouts.admin>
