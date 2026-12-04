<x-layouts.admin judul="Ubah Jenis Ulos">
    <form method="POST" action="{{ route('admin.jenis-ulos.update', $jenisUlos) }}" enctype="multipart/form-data"
        class="flex flex-col gap-4 rounded-lg border border-krem-200 bg-white p-5">
        @csrf
        @method('PUT')
        @include('admin.jenis-ulos._form')

        <div class="flex gap-2">
            <x-tombol>Simpan Perubahan</x-tombol>
            <x-tombol varian="sekunder" :href="route('admin.jenis-ulos.show', $jenisUlos)">Batal</x-tombol>
        </div>
    </form>
</x-layouts.admin>
