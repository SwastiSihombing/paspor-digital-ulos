<x-layouts.admin judul="Ulos">
    <x-slot:aksi>
        <x-tombol :href="route('admin.ulos.create')">Tambah Ulos</x-tombol>
    </x-slot:aksi>

    <form method="GET" action="{{ route('admin.ulos.index') }}" class="flex flex-col gap-3 lg:flex-row">
        <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari kode paspor" aria-label="Cari kode paspor"
            class="w-full rounded-md border-krem-200 bg-white text-sm focus:border-marun-600 focus:ring-marun-600 lg:max-w-xs">
        <select name="status" aria-label="Status paspor"
            class="rounded-md border-krem-200 bg-white text-sm focus:border-marun-600 focus:ring-marun-600">
            <option value="">Semua status</option>
            @foreach (\App\Models\Ulos::DAFTAR_STATUS as $nilai => $label)
                <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="penenun" aria-label="Penenun"
            class="rounded-md border-krem-200 bg-white text-sm focus:border-marun-600 focus:ring-marun-600">
            <option value="">Semua penenun</option>
            @foreach ($pilihanPenenun as $id => $nama)
                <option value="{{ $id }}" @selected($penenun === (string) $id)>{{ $nama }}</option>
            @endforeach
        </select>
        <x-tombol>Terapkan</x-tombol>
        <x-tombol varian="sekunder" :href="route('admin.ulos.index')">Atur ulang</x-tombol>
    </form>

    <div class="overflow-x-auto rounded-lg border border-krem-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-krem-100 text-xs uppercase">
                <tr>
                    <th class="px-4 py-3">Kode paspor</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="hidden px-4 py-3 sm:table-cell">Penenun</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="hidden px-4 py-3 sm:table-cell">Dipindai</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-krem-200">
                @forelse ($daftarUlos as $ulos)
                    <tr>
                        <td class="px-4 py-3 font-medium whitespace-nowrap">
                            {{ $ulos->kode_paspor }}
                            {{-- Di HP kolom penenun disembunyikan, jadi ditampilkan di bawah kode. --}}
                            <span class="block text-xs font-normal text-stone-500 sm:hidden">{{ $ulos->penenun->nama }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $ulos->jenisUlos->nama }}</td>
                        <td class="hidden px-4 py-3 sm:table-cell">{{ $ulos->penenun->nama }}</td>
                        <td class="px-4 py-3"><x-badge-status :status="$ulos->status_paspor" /></td>
                        <td class="hidden px-4 py-3 sm:table-cell">{{ $ulos->log_scan_count }}&times;</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-3 font-medium">
                                <a class="text-marun-700 hover:underline" href="{{ route('admin.ulos.show', $ulos) }}">Detail</a>
                                <a class="text-marun-700 hover:underline" href="{{ route('admin.ulos.edit', $ulos) }}">Ubah</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-stone-500">Tidak ada data ulos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $daftarUlos->links() }}
</x-layouts.admin>
