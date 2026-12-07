<x-layouts.admin judul="Dashboard">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ([
            'Penenun terverifikasi' => $penenunTerverifikasi,
            'Penenun menunggu verifikasi' => $penenunMenunggu,
            'Jenis ulos' => $jumlahJenisUlos,
            'Ulos' => $jumlahUlos,
            'Booking menunggu konfirmasi' => $bookingMenunggu,
        ] as $label => $jumlah)
            <div class="rounded-lg border border-l-4 border-krem-200 border-l-marun-600 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-600">{{ $label }}</p>
                <p class="mt-2 text-3xl font-semibold">{{ $jumlah }}</p>
            </div>
        @endforeach
    </div>
</x-layouts.admin>
