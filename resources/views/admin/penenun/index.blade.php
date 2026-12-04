<x-layouts.admin judul="Penenun">
    <x-slot:aksi>
        <x-tombol :href="route('admin.penenun.create')">Tambah Penenun</x-tombol>
    </x-slot:aksi>

    <form method="GET" action="{{ route('admin.penenun.index') }}" class="flex flex-col gap-3 sm:flex-row">
        <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama atau desa" aria-label="Cari nama atau desa"
            class="w-full rounded-md border-krem-200 bg-white text-sm focus:border-marun-600 focus:ring-marun-600 sm:max-w-xs">
        <select name="status" aria-label="Status verifikasi"
            class="rounded-md border-krem-200 bg-white text-sm focus:border-marun-600 focus:ring-marun-600">
            <option value="">Semua status</option>
            @foreach (\App\Models\Penenun::DAFTAR_STATUS as $nilai => $label)
                <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <x-tombol>Terapkan</x-tombol>
        <x-tombol varian="sekunder" :href="route('admin.penenun.index')">Atur ulang</x-tombol>
    </form>

    <div class="overflow-x-auto rounded-lg border border-krem-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-krem-100 text-xs uppercase">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="hidden px-4 py-3 sm:table-cell">Desa</th>
                    <th class="hidden px-4 py-3 sm:table-cell">Kabupaten</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-krem-200">
                @forelse ($daftarPenenun as $penenun)
                    <tr>
                        <td class="px-4 py-3 font-medium">
                            {{ $penenun->nama }}
                            {{-- Di HP kolom desa disembunyikan, jadi ditampilkan di bawah nama. --}}
                            <span class="block text-xs font-normal text-stone-500 sm:hidden">{{ $penenun->desa }}, {{ $penenun->kabupaten }}</span>
                        </td>
                        <td class="hidden px-4 py-3 sm:table-cell">{{ $penenun->desa }}</td>
                        <td class="hidden px-4 py-3 sm:table-cell">{{ $penenun->kabupaten }}</td>
                        <td class="px-4 py-3"><x-badge-status :status="$penenun->status_verifikasi" /></td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-3 font-medium">
                                <a class="text-marun-700 hover:underline" href="{{ route('admin.penenun.show', $penenun) }}">Detail</a>
                                <a class="text-marun-700 hover:underline" href="{{ route('admin.penenun.edit', $penenun) }}">Ubah</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-stone-500">Tidak ada data penenun.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $daftarPenenun->links() }}
</x-layouts.admin>
