<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Label {{ $ulos->kode_paspor }} - Paspor Digital Ulos</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            /* Ukuran label dalam satuan cetak supaya hasil print sama di semua printer. */
            .label-paspor {
                width: 6cm;
                padding: 0.4cm;
            }

            .label-paspor svg {
                width: 4.6cm;
                height: 4.6cm;
            }

            @media print {
                @page {
                    margin: 1cm;
                }

                body {
                    background: #fff;
                }

                .label-paspor {
                    box-shadow: none;
                    break-inside: avoid;
                }
            }
        </style>
    </head>
    <body class="bg-krem-50 font-sans text-hitam antialiased">
        <div class="mx-auto flex max-w-md flex-col items-center gap-6 p-6 print:block print:p-0">
            <div class="flex flex-wrap justify-center gap-2 print:hidden">
                <x-tombol type="button" onclick="window.print()">Cetak Label</x-tombol>
                <x-tombol varian="sekunder" :href="route('admin.ulos.show', $ulos)">Kembali</x-tombol>
            </div>

            <div class="label-paspor flex flex-col items-center gap-1 rounded-md border-2 border-hitam bg-white text-center shadow-sm">
                <p class="text-[8pt] font-semibold tracking-widest uppercase">Paspor Digital Ulos</p>
                {!! $qr !!}
                <p class="font-mono text-[11pt] font-bold tracking-wide">{{ $ulos->kode_paspor }}</p>
                <p class="text-[9pt] font-semibold">{{ $ulos->jenisUlos->nama }}</p>
                <p class="text-[8pt]">Ditenun oleh {{ $ulos->penenun->nama }}</p>
                <p class="mt-1 text-[7pt] text-stone-600">Pindai untuk melihat asal-usul ulos ini</p>
            </div>

            <p class="text-center text-xs text-stone-500 print:hidden">
                Ukuran label 6 cm. Saat mencetak, pastikan skala printer 100% (bukan "sesuaikan halaman").
            </p>
        </div>
    </body>
</html>
