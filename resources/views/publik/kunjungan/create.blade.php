@php
    $kolomJebakan = \App\Http\Requests\StoreKunjunganRequest::KOLOM_JEBAKAN;
    $hariTersedia = $penenun->namaHariTersedia();
@endphp

<x-layouts.publik :judul="'Kunjungi '.$penenun->nama"
    :deskripsi="'Pesan jadwal kunjungan ke tempat menenun '.$penenun->nama.' di '.$penenun->desa.', '.$penenun->kabupaten.'.'">
    <section class="pola-tenun text-krem-50">
        <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 sm:py-12">
            <a href="{{ route('penenun.show', $penenun) }}" class="text-sm font-semibold text-krem-200 hover:text-white">&larr; Profil {{ $penenun->nama }}</a>
            <h1 class="mt-3 font-display text-3xl font-bold tracking-tight sm:text-4xl">Pesan Kunjungan</h1>
            <p class="mt-2 max-w-2xl text-krem-100/90">Lihat langsung proses menenun atau ikut kelas singkat bersama {{ $penenun->nama }}.</p>
        </div>
    </section>

    <div class="mx-auto grid max-w-5xl gap-6 px-4 py-10 sm:px-6 lg:grid-cols-[1fr_20rem]">
        <form method="POST" action="{{ route('kunjungan.store', $penenun) }}" novalidate
            class="flex flex-col gap-5 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-krem-200 sm:p-8"
            x-data="{
                tanggal: @js(old('tanggal_kunjungan', '')),
                hariTersedia: @js($penenun->daftarHariTersedia()),
                tanggalTerisi: @js($tanggalTerisi),
                namaHari: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
                get hariDipilih() { return this.tanggal ? new Date(this.tanggal + 'T00:00:00').getDay() : null },
                get pesanTanggal() {
                    if (this.hariDipilih === null) return null;
                    const hari = 'Hari ' + this.namaHari[this.hariDipilih];
                    if (! this.hariTersedia.includes(this.hariDipilih)) {
                        return { baik: false, teks: hari + ': penenun tidak menerima kunjungan. Pilih hari {{ implode(', ', $hariTersedia) }}.' };
                    }
                    if (this.tanggalTerisi.includes(this.tanggal)) {
                        return { baik: false, teks: 'Tanggal ini sudah dipesan pengunjung lain. Silakan pilih tanggal lain.' };
                    }
                    return { baik: true, teks: hari + ': penenun tersedia.' };
                },
            }">
            @csrf

            @if ($errors->any())
                <x-alert jenis="gagal">
                    {{ $errors->has($kolomJebakan) ? $errors->first($kolomJebakan) : 'Ada isian yang perlu diperbaiki. Periksa tanda merah di bawah.' }}
                </x-alert>
            @endif

            <x-input name="nama_pengunjung" label="Nama Anda" autocomplete="name" maxlength="100" :wajib="true" />
            <x-input name="no_whatsapp" label="Nomor WhatsApp" type="tel" inputmode="tel" autocomplete="tel" :wajib="true"
                bantuan="Contoh: 081234567890. Tim kami akan menghubungi Anda lewat nomor ini." />

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <x-input name="tanggal_kunjungan" label="Tanggal kunjungan" type="date" :wajib="true" x-model="tanggal"
                        :min="today()->addDay()->toDateString()" :max="$tanggalTerakhir->toDateString()" />
                    <p class="mt-1 text-xs" x-cloak x-show="pesanTanggal" aria-live="polite"
                        :class="pesanTanggal?.baik ? 'text-emerald-700' : 'text-red-700'" x-text="pesanTanggal?.teks"></p>
                </div>
                <x-select name="jumlah_orang" label="Jumlah orang" :wajib="true"
                    :pilihan="[1 => '1 orang', 2 => '2 orang', 3 => '3 orang', 4 => '4 orang']" />
            </div>

            <fieldset>
                <legend class="text-sm font-medium">Jenis kegiatan <span class="text-marun-600" aria-hidden="true">*</span></legend>
                <div class="mt-2 grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        'lihat_proses' => 'Menyaksikan penenun bekerja di alat tenun dan bertanya tentang ulos.',
                        'kelas_tenun' => 'Mencoba menenun sendiri dengan bimbingan penenun.',
                    ] as $nilai => $penjelasan)
                        <label class="flex cursor-pointer gap-3 rounded-xl border border-krem-200 p-4 transition has-checked:border-marun-600 has-checked:bg-marun-50">
                            <input type="radio" name="jenis_kegiatan" value="{{ $nilai }}" required
                                @checked(old('jenis_kegiatan', 'lihat_proses') === $nilai)
                                class="mt-0.5 border-krem-300 text-marun-600 focus:ring-marun-600">
                            <span>
                                <span class="block font-semibold">{{ \App\Models\BookingKunjungan::DAFTAR_KEGIATAN[$nilai] }}</span>
                                <span class="block text-sm text-stone-600">{{ $penjelasan }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('jenis_kegiatan')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </fieldset>

            <x-textarea name="catatan" label="Catatan (opsional)" rows="3" maxlength="500"
                placeholder="Misalnya: ingin datang pagi hari, atau ada anak kecil dalam rombongan." />

            {{-- Jebakan bot: tersembunyi dari pengunjung dan pembaca layar. --}}
            <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
                <label for="{{ $kolomJebakan }}">Jangan isi kolom ini</label>
                <input id="{{ $kolomJebakan }}" name="{{ $kolomJebakan }}" type="text" tabindex="-1" autocomplete="off" value="">
            </div>

            <button type="submit"
                class="inline-flex items-center justify-center rounded-xl bg-marun-600 px-6 py-3.5 font-semibold text-white transition hover:bg-marun-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marun-600">
                Kirim Permintaan Kunjungan
            </button>
            <p class="text-xs text-stone-500">Kunjungan belum pasti sampai dikonfirmasi oleh tim kami lewat WhatsApp.</p>
        </form>

        <aside class="flex h-fit flex-col gap-5 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-krem-200 lg:sticky lg:top-24">
            <div class="flex items-center gap-3">
                <x-publik.foto-penenun :penenun="$penenun" class="size-14 shrink-0 rounded-full text-xl" />
                <div>
                    <p class="font-display font-semibold">{{ $penenun->nama }}</p>
                    <p class="text-sm text-stone-600">{{ $penenun->desa }}, {{ $penenun->kabupaten }}</p>
                </div>
            </div>

            <div>
                <p class="text-sm font-semibold">Hari kunjungan tersedia</p>
                <ul class="mt-2 flex flex-wrap gap-2">
                    @foreach ($hariTersedia as $hari)
                        <li class="rounded-full bg-krem-100 px-3 py-1 text-sm font-semibold text-marun-800">{{ $hari }}</li>
                    @endforeach
                </ul>
                <p class="mt-2 text-xs text-stone-500">Bisa dipesan mulai besok sampai {{ $tanggalTerakhir->translatedFormat('d F Y') }}. Maksimal 4 orang per booking.</p>
            </div>

            <div>
                <p class="text-sm font-semibold">Tanggal yang sudah terisi</p>
                @if ($tanggalTerisi === [])
                    <p class="mt-1 text-sm text-stone-600">Belum ada. Semua hari tersedia masih bisa dipesan.</p>
                @else
                    <p class="mt-1 text-xs text-stone-500">Penenun menerima satu rombongan per hari.</p>
                    <ul class="mt-2 flex flex-wrap gap-2" aria-label="Tanggal yang sudah dipesan">
                        @foreach ($tanggalTerisi as $tanggal)
                            <li class="rounded-full bg-stone-100 px-3 py-1 text-xs font-medium text-stone-500 line-through decoration-stone-400">
                                {{ \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('D, d M Y') }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="border-t border-krem-200 pt-5">
                <p class="text-sm font-semibold">Setelah Anda mengirim</p>
                <ol class="mt-3 space-y-3 text-sm text-stone-600">
                    @foreach (['Tim Paspor Digital Ulos memeriksa jadwal penenun.', 'Kami menghubungi Anda lewat WhatsApp untuk konfirmasi.', 'Datang sesuai jadwal dan nikmati kunjungannya.'] as $urutan => $langkah)
                        <li class="flex gap-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-marun-600 text-xs font-semibold text-white" aria-hidden="true">{{ $urutan + 1 }}</span>
                            {{ $langkah }}
                        </li>
                    @endforeach
                </ol>
            </div>
        </aside>
    </div>
</x-layouts.publik>
