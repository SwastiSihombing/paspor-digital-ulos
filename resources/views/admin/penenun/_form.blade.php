<div class="grid gap-4 sm:grid-cols-2">
    <x-input name="nama" label="Nama" :value="$penenun->nama" :wajib="true" />
    <x-input name="no_whatsapp" label="Nomor WhatsApp" :value="$penenun->no_whatsapp" :wajib="true"
        inputmode="numeric" bantuan="Hanya angka, diawali 62. Contoh: 6281234567890" />
    <x-input name="desa" label="Desa" :value="$penenun->desa" :wajib="true" />
    <x-input name="kecamatan" label="Kecamatan" :value="$penenun->kecamatan" :wajib="true" />
    <x-input name="kabupaten" label="Kabupaten" :value="$penenun->kabupaten" :wajib="true" />
    <x-input name="hari_tersedia" label="Hari tersedia" :value="$penenun->hari_tersedia" bantuan="Contoh: Senin, Rabu, Sabtu" />
</div>

<x-textarea name="cerita" label="Cerita" :value="$penenun->cerita" />

<x-input name="foto" label="Foto" type="file" accept="image/jpeg,image/png,image/webp"
    bantuan="JPG, PNG, atau WEBP. Maksimal 2 MB." />
@if ($penenun->foto)
    <img src="{{ asset('storage/'.$penenun->foto) }}" alt="Foto {{ $penenun->nama }} saat ini" class="size-32 rounded-md object-cover">
@endif

<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="terima_kunjungan" value="1" class="rounded border-krem-200 text-marun-600 focus:ring-marun-600"
        @checked(old('_token') ? old('terima_kunjungan') : $penenun->terima_kunjungan)>
    Menerima kunjungan wisata
</label>
