<?php

namespace Database\Seeders;

use App\Models\Penenun;
use App\Models\User;
use Illuminate\Database\Seeder;

class PenenunSeeder extends Seeder
{
    /**
     * Nama fiktif dengan inisial berbeda supaya avatar inisial mudah dibedakan.
     * Dipakai juga oleh UlosSeeder.
     *
     * @var array<string, string>
     */
    public const NAMA = [
        'pertama' => 'Rosdiana Simbolon',
        'kedua' => 'Lamtiur Sitanggang',
        'ketiga' => 'Hotmaida Pardede',
    ];

    /**
     * Semua penenun di sini fiktif, termasuk nama, desa, cerita, dan nomor WhatsApp.
     * Situs menampilkan keterangan data contoh di footer (APP_DEMO_NOTICE).
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@pasporulos.test')->firstOrFail();

        Penenun::create([
            'nama' => self::NAMA['pertama'],
            'desa' => 'Desa Contoh A',
            'kecamatan' => 'Pangururan',
            'kabupaten' => 'Samosir',
            'cerita' => "Belajar menenun dari ibunya sejak usia belasan tahun.\nKini menenun di teras rumah dan senang menunjukkan prosesnya kepada tamu yang datang.",
            'no_whatsapp' => '620000000001',
            'terima_kunjungan' => true,
            'hari_tersedia' => [1, 3, 6],
            'status_verifikasi' => 'terverifikasi',
            'diverifikasi_oleh' => $admin->id,
            'tanggal_verifikasi' => '2026-11-02',
        ]);

        Penenun::create([
            'nama' => self::NAMA['kedua'],
            'desa' => 'Desa Contoh B',
            'kecamatan' => 'Simanindo',
            'kabupaten' => 'Samosir',
            'cerita' => 'Menenun bersama kelompok penenun di desanya. Paling sering mengerjakan ulos berukuran besar yang butuh waktu lebih dari sebulan.',
            'no_whatsapp' => '620000000002',
            'terima_kunjungan' => true,
            'hari_tersedia' => [5, 0],
            'status_verifikasi' => 'terverifikasi',
            'diverifikasi_oleh' => $admin->id,
            'tanggal_verifikasi' => '2026-11-09',
        ]);

        Penenun::create([
            'nama' => self::NAMA['ketiga'],
            'desa' => 'Desa Contoh C',
            'kecamatan' => 'Balige',
            'kabupaten' => 'Toba',
            'cerita' => 'Baru mendaftar dan sedang menunggu verifikasi.',
            'no_whatsapp' => '620000000003',
        ]);
    }
}
