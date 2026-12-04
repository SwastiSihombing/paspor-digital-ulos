<x-layouts.admin judul="Ubah Penenun">
    <form method="POST" action="{{ route('admin.penenun.update', $penenun) }}" enctype="multipart/form-data"
        class="flex flex-col gap-4 rounded-lg border border-krem-200 bg-white p-5">
        @csrf
        @method('PUT')
        @include('admin.penenun._form')

        <div class="flex gap-2">
            <x-tombol>Simpan Perubahan</x-tombol>
            <x-tombol varian="sekunder" :href="route('admin.penenun.show', $penenun)">Batal</x-tombol>
        </div>
    </form>
</x-layouts.admin>
