<x-layouts.admin judul="Tambah Jenis Ulos">
    <form method="POST" action="{{ route('admin.jenis-ulos.store') }}" enctype="multipart/form-data"
        class="flex flex-col gap-4 rounded-lg border border-krem-200 bg-white p-5">
        @csrf
        @include('admin.jenis-ulos._form')

        <div class="flex gap-2">
            <x-tombol>Simpan</x-tombol>
            <x-tombol varian="sekunder" :href="route('admin.jenis-ulos.index')">Batal</x-tombol>
        </div>
    </form>
</x-layouts.admin>
