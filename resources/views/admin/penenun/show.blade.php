<x-layouts.admin judul="Detail Penenun">
    <x-slot:aksi>
        @if ($penenun->status_verifikasi !== 'terverifikasi')
            <form method="POST" action="{{ route('admin.penenun.verifikasi', $penenun) }}">
                @csrf
                @method('PATCH')
                <x-tombol varian="sukses">Verifikasi</x-tombol>
            </form>
        @endif
        @if ($penenun->status_verifikasi !== 'ditolak')
            <form method="POST" action="{{ route('admin.penenun.tolak', $penenun) }}"
                onsubmit="return confirm('Tolak penenun ini?')">
                @csrf
                @method('PATCH')
                <x-tombol varian="sekunder">Tolak</x-tombol>
            </form>
        @endif
        @if ($penenun->status_verifikasi === 'terverifikasi')
            <x-tombol varian="sekunder" :href="route('penenun.show', $penenun)" target="_blank" rel="noopener">Lihat Profil Publik</x-tombol>
        @endif
        <x-tombol :href="route('admin.penenun.edit', $penenun)">Ubah</x-tombol>
        @if (auth()->user()->isAdmin())
            <form method="POST" action="{{ route('admin.penenun.destroy', $penenun) }}"
                onsubmit="return confirm('Hapus penenun ini? Data booking kunjungannya ikut terhapus.')">
                @csrf
                @method('DELETE')
                <x-tombol varian="bahaya">Hapus</x-tombol>
            </form>
        @endif
    </x-slot:aksi>

    <div class="flex flex-col gap-5 rounded-lg border border-krem-200 bg-white p-5 md:flex-row">
        @if ($penenun->fotoAda())
            <img src="{{ asset('storage/'.$penenun->foto) }}" alt="Foto {{ $penenun->nama }}" class="size-48 shrink-0 rounded-md object-cover">
        @elseif ($penenun->foto)
            <div class="flex size-48 shrink-0 items-center justify-center rounded-md border border-dashed border-amber-400 bg-amber-50 p-3 text-center text-sm text-amber-800">Berkas foto hilang dari storage. Unggah ulang lewat Ubah.</div>
        @else
            <div class="flex size-48 shrink-0 items-center justify-center rounded-md bg-krem-100 text-sm text-stone-500">Belum ada foto</div>
        @endif

        <dl class="grid flex-1 content-start gap-3 text-sm sm:grid-cols-2">
            @foreach ([
                'Nama' => $penenun->nama,
                'Nomor WhatsApp' => $penenun->no_whatsapp,
                'Desa' => $penenun->desa,
                'Kecamatan' => $penenun->kecamatan,
                'Kabupaten' => $penenun->kabupaten,
                'Terima kunjungan' => $penenun->terima_kunjungan ? 'Ya' : 'Tidak',
                'Hari tersedia' => implode(', ', $penenun->namaHariTersedia()),
                'Diverifikasi oleh' => $penenun->verifikator?->name,
                'Tanggal verifikasi' => $penenun->tanggal_verifikasi?->translatedFormat('d F Y'),
            ] as $label => $isi)
                <div>
                    <dt class="text-stone-500">{{ $label }}</dt>
                    <dd class="font-medium">{{ $isi ?: '-' }}</dd>
                </div>
            @endforeach
            <div>
                <dt class="text-stone-500">Status</dt>
                <dd><x-badge-status :status="$penenun->status_verifikasi" /></dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-stone-500">Cerita</dt>
                <dd class="whitespace-pre-line">{{ $penenun->cerita ?: '-' }}</dd>
            </div>
        </dl>
    </div>

    <section class="flex flex-col gap-3">
        <h2 class="text-lg font-semibold">Daftar Ulos</h2>
        <div class="overflow-x-auto rounded-lg border border-krem-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="bg-krem-100 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Kode paspor</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Selesai</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-krem-200">
                    @forelse ($penenun->ulos as $ulos)
                        <tr>
                            <td class="px-4 py-3 font-medium whitespace-nowrap">
                                <a class="text-marun-700 hover:underline" href="{{ route('admin.ulos.show', $ulos) }}">{{ $ulos->kode_paspor }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $ulos->jenisUlos->nama }}</td>
                            <td class="px-4 py-3">{{ $ulos->tanggal_selesai?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $ulos->harga !== null ? 'Rp '.number_format($ulos->harga, 0, ',', '.') : '-' }}</td>
                            <td class="px-4 py-3"><x-badge-status :status="$ulos->status_paspor" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-stone-500">Belum ada ulos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
