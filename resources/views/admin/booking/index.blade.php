<x-layouts.admin judul="Booking Kunjungan">
    <form method="GET" action="{{ route('admin.booking.index') }}" class="flex flex-col gap-3 sm:flex-row">
        <select name="status" aria-label="Status booking"
            class="rounded-md border-krem-200 bg-white text-sm focus:border-marun-600 focus:ring-marun-600">
            <option value="">Semua status</option>
            @foreach (\App\Models\BookingKunjungan::DAFTAR_STATUS as $nilai => $label)
                <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="penenun" aria-label="Penenun"
            class="rounded-md border-krem-200 bg-white text-sm focus:border-marun-600 focus:ring-marun-600">
            <option value="">Semua penenun</option>
            @foreach ($pilihanPenenun as $id => $nama)
                <option value="{{ $id }}" @selected($penenun === (string) $id)>{{ $nama }}</option>
            @endforeach
        </select>
        <x-tombol>Terapkan</x-tombol>
        <x-tombol varian="sekunder" :href="route('admin.booking.index')">Atur ulang</x-tombol>
    </form>

    <div class="flex flex-col gap-3">
        @forelse ($daftarBooking as $booking)
            @php $sudahLewat = $booking->sudahLewat(); @endphp
            <article class="flex flex-col gap-4 rounded-lg border border-krem-200 bg-white p-5 md:flex-row md:items-start md:justify-between">
                <div class="flex flex-col gap-2 text-sm">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="text-base font-semibold">{{ $booking->tanggal_kunjungan->translatedFormat('l, d F Y') }}</p>
                        <x-badge-status :status="$booking->status" />
                        @if ($sudahLewat && in_array($booking->status, ['menunggu', 'dikonfirmasi'], true))
                            <span class="text-xs font-semibold text-red-700">
                                Tanggal sudah lewat{{ $booking->status === 'menunggu' ? ', tidak bisa dikonfirmasi' : '' }}
                            </span>
                        @endif
                    </div>
                    <p>
                        <span class="font-medium">{{ $booking->nama_pengunjung }}</span>
                        &middot; {{ $booking->jumlah_orang }} orang
                        &middot; {{ \App\Models\BookingKunjungan::DAFTAR_KEGIATAN[$booking->jenis_kegiatan] }}
                    </p>
                    <p class="text-stone-600">
                        Penenun:
                        <a class="text-marun-700 hover:underline" href="{{ route('admin.penenun.show', $booking->penenun) }}">{{ $booking->penenun->nama }}</a>
                        &middot; WA {{ $booking->no_whatsapp }}
                    </p>
                    @if (filled($booking->catatan))
                        <p class="text-stone-600 whitespace-pre-line">Catatan: {{ $booking->catatan }}</p>
                    @endif
                </div>

                <div class="flex flex-wrap gap-2 md:shrink-0 md:justify-end">
                    <x-tombol varian="sekunder" :href="$booking->tautanWhatsapp()" target="_blank" rel="noopener">Hubungi via WhatsApp</x-tombol>
                    @if ($booking->bisaBerubahMenjadi('dikonfirmasi'))
                        <form method="POST" action="{{ route('admin.booking.konfirmasi', $booking) }}">
                            @csrf
                            @method('PATCH')
                            <x-tombol varian="sukses">Konfirmasi</x-tombol>
                        </form>
                    @endif
                    @if ($booking->bisaBerubahMenjadi('selesai'))
                        <form method="POST" action="{{ route('admin.booking.selesai', $booking) }}">
                            @csrf
                            @method('PATCH')
                            <x-tombol>Selesai</x-tombol>
                        </form>
                    @endif
                    @if ($booking->bisaBerubahMenjadi('dibatalkan'))
                        <form method="POST" action="{{ route('admin.booking.batalkan', $booking) }}"
                            onsubmit="return confirm('Batalkan booking ini?')">
                            @csrf
                            @method('PATCH')
                            <x-tombol varian="bahaya">Batalkan</x-tombol>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <p class="rounded-lg border border-krem-200 bg-white px-5 py-8 text-center text-sm text-stone-500">Tidak ada booking.</p>
        @endforelse
    </div>

    {{ $daftarBooking->links() }}
</x-layouts.admin>
