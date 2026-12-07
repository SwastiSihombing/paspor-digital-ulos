<x-layouts.admin judul="Detail Jenis Ulos">
    <x-slot:aksi>
        <x-tombol :href="route('admin.jenis-ulos.edit', $jenisUlos)">Ubah</x-tombol>
        @if (auth()->user()->isAdmin())
            <form method="POST" action="{{ route('admin.jenis-ulos.destroy', $jenisUlos) }}"
                onsubmit="return confirm('Hapus jenis ulos ini?')">
                @csrf
                @method('DELETE')
                <x-tombol varian="bahaya">Hapus</x-tombol>
            </form>
        @endif
    </x-slot:aksi>

    <div class="flex flex-col gap-5 rounded-lg border border-krem-200 bg-white p-5 md:flex-row">
        @if ($jenisUlos->fotoAda())
            <img src="{{ asset('storage/'.$jenisUlos->foto) }}" alt="Foto {{ $jenisUlos->nama }}" class="size-48 shrink-0 rounded-md object-cover">
        @elseif ($jenisUlos->foto)
            <div class="flex size-48 shrink-0 items-center justify-center rounded-md border border-dashed border-amber-400 bg-amber-50 p-3 text-center text-sm text-amber-800">Berkas foto hilang dari storage. Unggah ulang lewat Ubah.</div>
        @else
            <div class="flex size-48 shrink-0 items-center justify-center rounded-md bg-krem-100 text-sm text-stone-500">Belum ada foto</div>
        @endif

        <dl class="flex flex-1 flex-col gap-3 text-sm">
            @foreach ([
                'Nama' => $jenisUlos->nama,
                'Asal daerah' => $jenisUlos->asal_daerah,
                'Makna' => $jenisUlos->makna,
                'Penggunaan adat' => $jenisUlos->penggunaan_adat,
                'Sumber referensi' => $jenisUlos->sumber_referensi,
                'Jumlah ulos' => (string) $jenisUlos->ulos_count,
            ] as $label => $isi)
                <div>
                    <dt class="text-stone-500">{{ $label }}</dt>
                    <dd class="font-medium whitespace-pre-line">{{ filled($isi) ? $isi : '-' }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</x-layouts.admin>
