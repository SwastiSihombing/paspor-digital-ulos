@php
    // Setelah paspor terbit, hanya harga yang bisa diubah.
    $terkunci = $ulos->exists && $ulos->dataTerkunci();
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <x-select name="penenun_id" label="Penenun" :pilihan="$pilihanPenenun" :value="$ulos->penenun_id" kosong="Pilih penenun" :wajib="true"
        :disabled="$terkunci" bantuan="Hanya penenun yang sudah terverifikasi yang bisa dipilih." />
    <x-select name="jenis_ulos_id" label="Jenis ulos" :pilihan="$pilihanJenis" :value="$ulos->jenis_ulos_id"
        kosong="Pilih jenis ulos" :wajib="true" :disabled="$terkunci" />
    <x-input name="bahan" label="Bahan" :value="$ulos->bahan" :disabled="$terkunci" bantuan="Contoh: Benang katun" />
    <x-input name="ukuran" label="Ukuran" :value="$ulos->ukuran" :disabled="$terkunci" bantuan="Contoh: 200 x 70 cm" />
    <x-input name="warna" label="Warna" :value="$ulos->warna" :disabled="$terkunci" />
    <x-input name="lama_pengerjaan_hari" label="Lama pengerjaan (hari)" type="number" min="1" max="3650" :value="$ulos->lama_pengerjaan_hari"
        :disabled="$terkunci" />
    <x-input name="tanggal_selesai" label="Tanggal selesai ditenun" type="date" :max="today()->toDateString()"
        :value="$ulos->tanggal_selesai?->toDateString()" :disabled="$terkunci" />
    <x-input name="harga" label="Harga (Rp)" type="number" min="0" step="1000" :value="$ulos->harga"
        bantuan="Angka saja tanpa titik. Kosongkan bila tidak dijual." />
</div>
