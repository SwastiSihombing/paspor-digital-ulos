<x-layouts.guest judul="Masuk">
    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
        @csrf

        <x-input name="email" label="Email" type="email" autocomplete="username" :wajib="true" autofocus />
        <x-input name="password" label="Kata sandi" type="password" autocomplete="current-password" :wajib="true" />

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" class="rounded border-krem-200 text-marun-600 focus:ring-marun-600">
            Ingat saya
        </label>

        <x-tombol>Masuk</x-tombol>
    </form>
</x-layouts.guest>
