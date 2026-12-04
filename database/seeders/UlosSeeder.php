<?php

namespace Database\Seeders;

use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use Illuminate\Database\Seeder;

class UlosSeeder extends Seeder
{
    /**
     * Ulos berstatus terverifikasi hanya milik penenun yang sudah terverifikasi.
     */
    public function run(): void
    {
        $penenun = Penenun::pluck('id', 'nama');
        $jenis = JenisUlos::pluck('id', 'nama');

        // [penenun, jenis, warna, lama (hari), tanggal selesai, harga (Rp), status]
        $daftarUlos = [
            ['Satu', 'Ragi Hotang', 'Merah marun', 21, '2026-10-05', 850000, 'terverifikasi'],
            ['Satu', 'Sadum', 'Merah cerah', 14, '2026-10-20', 600000, 'terverifikasi'],
            ['Dua', 'Ragidup', 'Merah dan hitam', 45, '2026-11-01', 2500000, 'terverifikasi'],
            ['Dua', 'Sibolang', 'Biru tua', 18, '2026-11-15', 700000, 'draft'],
            ['Tiga', 'Mangiring', 'Merah bata', null, null, null, 'draft'],
        ];

        foreach ($daftarUlos as $index => [$nomorPenenun, $namaJenis, $warna, $lama, $tanggal, $harga, $status]) {
            Ulos::create([
                'kode_paspor' => sprintf('PDU-2026-%04d', $index + 1),
                'penenun_id' => $penenun["Penenun Contoh {$nomorPenenun} (Fiktif)"],
                'jenis_ulos_id' => $jenis[$namaJenis],
                'bahan' => 'Benang katun',
                'ukuran' => '200 x 70 cm',
                'warna' => $warna,
                'lama_pengerjaan_hari' => $lama,
                'tanggal_selesai' => $tanggal,
                'harga' => $harga,
                'status_paspor' => $status,
            ]);
        }
    }
}
