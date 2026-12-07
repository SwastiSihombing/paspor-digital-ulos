@props(['judul'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $judul }} - Paspor Digital Ulos</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col bg-krem-50 font-sans text-hitam antialiased">
        <header class="bg-hitam text-krem-100">
            <div class="mx-auto flex max-w-2xl items-center px-4 py-3">
                <a href="{{ url('/') }}" class="font-semibold">Paspor Digital Ulos</a>
            </div>
            <div class="garis-ulos"></div>
        </header>

        <main class="mx-auto flex w-full max-w-2xl flex-1 flex-col gap-6 px-4 py-6">
            {{ $slot }}
        </main>

        <footer class="border-t border-krem-200 px-4 py-6 text-center text-xs text-stone-500">
            Paspor Digital Ulos &middot; Menjaga cerita di balik setiap helai ulos
        </footer>
    </body>
</html>
