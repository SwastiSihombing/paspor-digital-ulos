<x-layouts.admin judul="Tambah Ulos">
    <form method="POST" action="{{ route('admin.ulos.store') }}"
        class="flex flex-col gap-4 rounded-lg border border-krem-200 bg-white p-5">
        @csrf
        <p class="text-sm text-stone-600">
            Kode paspor dibuat otomatis. Ulos baru berstatus draft dan belum terlihat publik sampai paspornya diterbitkan.
        </p>

        @include('admin.ulos._form')

        <div class="flex gap-2">
            <x-tombol>Simpan</x-tombol>
            <x-tombol varian="sekunder" :href="route('admin.ulos.index')">Batal</x-tombol>
        </div>
    </form>
</x-layouts.admin>
