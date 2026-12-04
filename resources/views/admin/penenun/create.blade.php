<x-layouts.admin judul="Tambah Penenun">
    <form method="POST" action="{{ route('admin.penenun.store') }}" enctype="multipart/form-data"
        class="flex flex-col gap-4 rounded-lg border border-krem-200 bg-white p-5">
        @csrf
        @include('admin.penenun._form')

        <div class="flex gap-2">
            <x-tombol>Simpan</x-tombol>
            <x-tombol varian="sekunder" :href="route('admin.penenun.index')">Batal</x-tombol>
        </div>
    </form>
</x-layouts.admin>
