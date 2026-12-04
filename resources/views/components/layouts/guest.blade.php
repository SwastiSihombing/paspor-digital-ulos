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
    <body class="flex min-h-screen flex-col items-center justify-center bg-krem-50 p-4 font-sans text-hitam antialiased">
        <div class="w-full max-w-sm overflow-hidden rounded-lg border border-krem-200 bg-white shadow-sm">
            <div class="garis-ulos"></div>
            <div class="p-6">
                <p class="mb-6 text-center text-lg font-semibold text-marun-700">Paspor Digital Ulos</p>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
