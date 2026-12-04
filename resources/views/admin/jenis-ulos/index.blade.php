<x-layouts.admin judul="Jenis Ulos">
    <x-slot:aksi>
        <x-tombol :href="route('admin.jenis-ulos.create')">Tambah Jenis Ulos</x-tombol>
    </x-slot:aksi>

    <div class="overflow-x-auto rounded-lg border border-krem-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-krem-100 text-xs uppercase">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="hidden px-4 py-3 sm:table-cell">Asal daerah</th>
                    <th class="px-4 py-3">Jumlah ulos</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-krem-200">
                @forelse ($daftarJenis as $jenis)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $jenis->nama }}</td>
                        <td class="hidden px-4 py-3 sm:table-cell">{{ $jenis->asal_daerah ?: '-' }}</td>
                        <td class="px-4 py-3">{{ $jenis->ulos_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-3 font-medium">
                                <a class="text-marun-700 hover:underline" href="{{ route('admin.jenis-ulos.show', $jenis) }}">Detail</a>
                                <a class="text-marun-700 hover:underline" href="{{ route('admin.jenis-ulos.edit', $jenis) }}">Ubah</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-stone-500">Belum ada jenis ulos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $daftarJenis->links() }}
</x-layouts.admin>
