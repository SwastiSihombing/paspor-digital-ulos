<?php

namespace Database\Seeders;

use App\Models\FotoProses;
use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

class UlosSeeder extends Seeder
{
    /**
     * Data dibuat konsisten dengan aturan penerbitan paspor:
     * - ulos terverifikasi hanya milik penenun terverifikasi,
     * - ulos terverifikasi punya minimal satu foto tahap di alat tenun.
     *
     * Foto diambil dari database/seeders/images dan disalin ke storage publik.
     * Setiap foto disalin ke berkas sendiri, supaya menghapus satu foto di
     * aplikasi tidak ikut menghapus foto ulos lain.
     */
    public function run(): void
    {
        $penenun = Penenun::pluck('id', 'nama');
        $jenis = JenisUlos::pluck('id', 'nama');

        // [penenun, jenis, warna, lama (hari), tanggal selesai, harga (Rp), status, foto [berkas => tahap]]
        $daftarUlos = [
            ['pertama', 'Ragi Hotang', 'Merah marun', 21, '2026-10-05', 850000, 'terverifikasi', [
                'alat-tenun-1.jpg' => 'di_alat_tenun',
                'ulos-selesai.jpg' => 'selesai',
            ]],
            ['pertama', 'Sadum', 'Merah cerah', 14, '2026-10-20', 600000, 'terverifikasi', [
                'alat-tenun-2.jpg' => 'di_alat_tenun',
            ]],
            ['kedua', 'Ragidup', 'Merah dan hitam', 45, '2026-11-01', 2500000, 'terverifikasi', [
                'alat-tenun-1.jpg' => 'di_alat_tenun',
                'alat-tenun-2.jpg' => 'di_alat_tenun',
                'ulos-selesai.jpg' => 'selesai',
            ]],
            // Draft yang sudah memenuhi syarat, untuk mencoba tombol Terbitkan Paspor.
            ['kedua', 'Sibolang', 'Biru tua', 18, '2026-11-15', 700000, 'draft', [
                'alat-tenun-2.jpg' => 'di_alat_tenun',
            ]],
            // Draft yang belum memenuhi syarat: penenun belum terverifikasi dan belum ada foto.
            ['ketiga', 'Mangiring', 'Merah bata', null, null, null, 'draft', []],
        ];

        foreach ($daftarUlos as $index => [$urutanPenenun, $namaJenis, $warna, $lama, $tanggal, $harga, $status, $daftarFoto]) {
            $ulos = Ulos::create([
                'kode_paspor' => sprintf('PDU-2026-%04d', $index + 1),
                'penenun_id' => $penenun[PenenunSeeder::NAMA[$urutanPenenun]],
                'jenis_ulos_id' => $jenis[$namaJenis],
                'bahan' => 'Benang katun',
                'ukuran' => '200 x 70 cm',
                'warna' => $warna,
                'lama_pengerjaan_hari' => $lama,
                'tanggal_selesai' => $tanggal,
                'harga' => $harga,
                'status_paspor' => $status,
            ]);

            foreach ($daftarFoto as $berkas => $tahap) {
                $ulos->fotoProses()->create([
                    'file_path' => Storage::disk('public')->putFile('foto-proses', new File(database_path("seeders/images/{$berkas}"))),
                    'tahap' => $tahap,
                    'keterangan' => FotoProses::KETERANGAN_CONTOH,
                ]);
            }
        }
    }
}
