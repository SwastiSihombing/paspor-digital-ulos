<x-layouts.admin :judul="'Ubah Ulos '.$ulos->kode_paspor">
    <form method="POST" action="{{ route('admin.ulos.update', $ulos) }}"
        class="flex flex-col gap-4 rounded-lg border border-krem-200 bg-white p-5">
        @csrf
        @method('PUT')
        @if ($ulos->dataTerkunci())
            <p class="rounded-md bg-krem-100 px-4 py-3 text-sm">
                Paspor sudah terbit, jadi data asal-usul ulos terkunci. Hanya <strong>harga</strong> yang bisa diubah.
            </p>
        @endif
        @include('admin.ulos._form')

        <div class="flex gap-2">
            <x-tombol>Simpan Perubahan</x-tombol>
            <x-tombol varian="sekunder" :href="route('admin.ulos.show', $ulos)">Batal</x-tombol>
        </div>
    </form>
</x-layouts.admin>
