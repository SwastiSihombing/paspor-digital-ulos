@php
    // Setelah validasi gagal, isian lama dipakai. Checkbox yang tidak dicentang tidak terkirim.
    $dariIsianLama = old('_token') !== null;
    $terimaKunjungan = $dariIsianLama ? (bool) old('terima_kunjungan') : $penenun->terima_kunjungan;
    $hariDipilih = $dariIsianLama
        ? array_map('intval', (array) old('hari_tersedia', []))
        : $penenun->hari_tersedia;
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <x-input name="nama" label="Nama" :value="$penenun->nama" :wajib="true" />
    <x-input name="no_whatsapp" label="Nomor WhatsApp" :value="$penenun->no_whatsapp" :wajib="true"
        inputmode="numeric" bantuan="Hanya angka, diawali 62. Contoh: 6281234567890" />
    <x-input name="desa" label="Desa" :value="$penenun->desa" :wajib="true" />
    <x-input name="kecamatan" label="Kecamatan" :value="$penenun->kecamatan" :wajib="true" />
    <x-input name="kabupaten" label="Kabupaten" :value="$penenun->kabupaten" :wajib="true" />
</div>

<x-textarea name="cerita" label="Cerita" :value="$penenun->cerita" />

<x-input name="foto" label="Foto" type="file" accept="image/jpeg,image/png,image/webp"
    bantuan="JPG, PNG, atau WEBP. Maksimal 2 MB." />
@if ($penenun->fotoAda())
    <img src="{{ asset('storage/'.$penenun->foto) }}" alt="Foto {{ $penenun->nama }} saat ini" class="size-32 rounded-md object-cover">
@elseif ($penenun->foto)
    <p class="text-sm text-amber-800">Berkas foto lama hilang dari storage. Silakan unggah foto baru.</p>
@endif

<div x-data="{ terima: @js($terimaKunjungan) }" class="flex flex-col gap-3">
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="terima_kunjungan" value="1" x-model="terima"
            class="rounded border-krem-200 text-marun-600 focus:ring-marun-600" @checked($terimaKunjungan)>
        Menerima kunjungan wisata
    </label>

    <fieldset x-show="terima" @if (! $terimaKunjungan) x-cloak @endif class="rounded-md border border-krem-200 p-4">
        <legend class="px-1 text-sm font-medium">
            Hari kunjungan tersedia <span class="text-marun-600" aria-hidden="true">*</span>
        </legend>
        <div class="flex flex-wrap gap-2">
            @foreach (\App\Models\Penenun::NAMA_HARI as $nomor => $namaHari)
                <label class="flex cursor-pointer items-center gap-2 rounded-md border border-krem-200 px-3 py-2 text-sm has-checked:border-marun-600 has-checked:bg-marun-50">
                    <input type="checkbox" name="hari_tersedia[]" value="{{ $nomor }}"
                        class="rounded border-krem-200 text-marun-600 focus:ring-marun-600" @checked(in_array($nomor, $hariDipilih, true))>
                    {{ $namaHari }}
                </label>
            @endforeach
        </div>
        <p class="mt-2 text-xs text-stone-500">Pilih minimal satu hari. Pengunjung hanya bisa memesan pada hari yang dipilih.</p>
        @error('hari_tersedia')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
        @error('hari_tersedia.*')
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </fieldset>
</div>
