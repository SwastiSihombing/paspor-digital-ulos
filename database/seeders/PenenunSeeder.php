<?php

namespace Database\Seeders;

use App\Models\Penenun;
use App\Models\User;
use Illuminate\Database\Seeder;

class PenenunSeeder extends Seeder
{
    /**
     * Semua penenun di sini fiktif, termasuk nama desa dan nomor WhatsApp.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@pasporulos.test')->firstOrFail();

        Penenun::create([
            'nama' => 'Penenun Contoh Satu (Fiktif)',
            'desa' => 'Desa Contoh A',
            'kecamatan' => 'Pangururan',
            'kabupaten' => 'Samosir',
            'cerita' => 'Data contoh untuk demo. Menenun di rumah dan menerima tamu yang ingin melihat prosesnya.',
            'no_whatsapp' => '620000000001',
            'terima_kunjungan' => true,
            'hari_tersedia' => 'Senin, Rabu, Sabtu',
            'status_verifikasi' => 'terverifikasi',
            'diverifikasi_oleh' => $admin->id,
            'tanggal_verifikasi' => '2026-11-02',
        ]);

        Penenun::create([
            'nama' => 'Penenun Contoh Dua (Fiktif)',
            'desa' => 'Desa Contoh B',
            'kecamatan' => 'Simanindo',
            'kabupaten' => 'Samosir',
            'cerita' => 'Data contoh untuk demo. Belajar menenun dari keluarga sejak remaja.',
            'no_whatsapp' => '620000000002',
            'terima_kunjungan' => true,
            'hari_tersedia' => 'Jumat, Minggu',
            'status_verifikasi' => 'terverifikasi',
            'diverifikasi_oleh' => $admin->id,
            'tanggal_verifikasi' => '2026-11-09',
        ]);

        Penenun::create([
            'nama' => 'Penenun Contoh Tiga (Fiktif)',
            'desa' => 'Desa Contoh C',
            'kecamatan' => 'Balige',
            'kabupaten' => 'Toba',
            'cerita' => 'Data contoh untuk demo. Baru mendaftar dan menunggu verifikasi.',
            'no_whatsapp' => '620000000003',
        ]);
    }
}
