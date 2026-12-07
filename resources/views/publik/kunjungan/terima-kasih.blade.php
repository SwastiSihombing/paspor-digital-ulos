@php
    // Nomor disamarkan sebagian karena tautan halaman ini bisa saja diteruskan ke orang lain.
    $nomor = $booking->no_whatsapp;
    $nomorSamar = substr($nomor, 0, 4).str_repeat('•', max(strlen($nomor) - 7, 0)).substr($nomor, -3);
@endphp

<x-layouts.publik judul="Permintaan Kunjungan Terkirim" deskripsi="Permintaan kunjungan Anda sudah kami terima.">
    <section class="mx-auto max-w-2xl px-4 py-14 sm:px-6 sm:py-20">
        <div class="text-center">
            <div class="mx-auto flex size-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-700" aria-hidden="true">
                <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="mt-6 font-display text-3xl font-bold tracking-tight sm:text-4xl">Terima kasih, {{ $booking->nama_pengunjung }}!</h1>
            <p class="mx-auto mt-3 max-w-md text-lg text-stone-600">Permintaan kunjungan Anda sudah kami terima.</p>
        </div>

        <div class="mt-10 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-krem-200">
            <div class="garis-ulos"></div>
            <dl class="divide-y divide-krem-200 px-6 sm:px-8">
                @foreach ([
                    'Penenun' => $booking->penenun->nama.' ('.$booking->penenun->desa.', '.$booking->penenun->kabupaten.')',
                    'Tanggal' => $booking->tanggal_kunjungan->translatedFormat('l, d F Y'),
                    'Jumlah orang' => $booking->jumlah_orang.' orang',
                    'Kegiatan' => \App\Models\BookingKunjungan::DAFTAR_KEGIATAN[$booking->jenis_kegiatan],
                    'WhatsApp' => $nomorSamar,
                    'Status' => 'Menunggu konfirmasi',
                ] as $label => $isi)
                    <div class="flex flex-col gap-1 py-4 sm:flex-row sm:justify-between sm:gap-6">
                        <dt class="text-sm text-stone-500">{{ $label }}</dt>
                        <dd class="font-medium sm:text-right">{{ $isi }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="mt-6 flex gap-3 rounded-2xl bg-krem-100 p-5 text-sm leading-relaxed">
            <svg class="mt-0.5 size-5 shrink-0 text-marun-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path stroke-linecap="round" d="M12 11v5m0-8h.01" />
            </svg>
            <p>
                Admin Paspor Digital Ulos akan menghubungi Anda lewat <strong>WhatsApp</strong> untuk mengonfirmasi jadwal.
                Kunjungan belum pasti sampai dikonfirmasi, jadi mohon tunggu kabar dari kami sebelum berangkat.
            </p>
        </div>

        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ route('penenun.show', $booking->penenun) }}"
                class="inline-flex items-center justify-center rounded-xl px-6 py-3 font-semibold text-marun-700 ring-1 ring-krem-300 hover:bg-white">
                Kembali ke profil penenun
            </a>
            <a href="{{ route('beranda') }}"
                class="inline-flex items-center justify-center rounded-xl bg-marun-600 px-6 py-3 font-semibold text-white hover:bg-marun-700">
                Ke beranda
            </a>
        </div>
    </section>
</x-layouts.publik>
