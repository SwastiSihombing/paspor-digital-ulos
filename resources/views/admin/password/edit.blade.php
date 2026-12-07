<x-layouts.admin judul="Ubah Password">
    <form method="POST" action="{{ route('admin.password.update') }}"
        class="flex max-w-md flex-col gap-4 rounded-lg border border-krem-200 bg-white p-5">
        @csrf
        @method('PUT')

        <x-input name="password_lama" label="Password lama" type="password" autocomplete="current-password" :wajib="true" />
        <x-input name="password" label="Password baru" type="password" autocomplete="new-password" minlength="8" :wajib="true"
            bantuan="Minimal 8 karakter dan berbeda dari password lama." />
        <x-input name="password_confirmation" label="Ulangi password baru" type="password" autocomplete="new-password" minlength="8" :wajib="true" />

        <div>
            <x-tombol>Simpan Password</x-tombol>
        </div>
    </form>
</x-layouts.admin>
