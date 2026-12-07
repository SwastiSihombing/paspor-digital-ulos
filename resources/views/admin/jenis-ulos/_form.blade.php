<div class="grid gap-4 sm:grid-cols-2">
    <x-input name="nama" label="Nama" :value="$jenisUlos->nama" :wajib="true" />
    <x-input name="asal_daerah" label="Asal daerah" :value="$jenisUlos->asal_daerah" />
</div>

<x-textarea name="makna" label="Makna" :value="$jenisUlos->makna" :wajib="true" />
<x-textarea name="penggunaan_adat" label="Penggunaan adat" :value="$jenisUlos->penggunaan_adat" />
<div>
    <x-textarea name="sumber_referensi" label="Sumber referensi" :value="$jenisUlos->sumber_referensi" rows="4" />
    <p class="mt-1 text-xs text-stone-500">Satu sumber per baris. Alamat yang diawali http:// atau https:// tampil sebagai tautan di halaman publik.</p>
</div>

<x-input name="foto" label="Foto" type="file" accept="image/jpeg,image/png,image/webp"
    bantuan="JPG, PNG, atau WEBP. Maksimal 2 MB." />
@if ($jenisUlos->fotoAda())
    <img src="{{ asset('storage/'.$jenisUlos->foto) }}" alt="Foto {{ $jenisUlos->nama }} saat ini" class="size-32 rounded-md object-cover">
@elseif ($jenisUlos->foto)
    <p class="text-sm text-amber-800">Berkas foto lama hilang dari storage. Silakan unggah foto baru.</p>
@endif
