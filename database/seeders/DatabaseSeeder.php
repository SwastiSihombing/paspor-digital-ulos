<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Event model sengaja tetap aktif (tanpa WithoutModelEvents), karena slug
 * penenun dibuat lewat event "creating".
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Folder foto yang diisi ulang setiap seeding. Dikosongkan dulu supaya
     * berkas contoh dari seeding sebelumnya tidak menumpuk.
     *
     * @var list<string>
     */
    private const FOLDER_FOTO = ['foto-proses', 'penenun'];

    public function run(): void
    {
        foreach (self::FOLDER_FOTO as $folder) {
            Storage::disk('public')->deleteDirectory($folder);
        }

        // Urutan penting: penenun butuh user, ulos butuh penenun dan jenis ulos,
        // booking butuh penenun yang menerima kunjungan.
        $this->call([
            UserSeeder::class,
            JenisUlosSeeder::class,
            PenenunSeeder::class,
            UlosSeeder::class,
            BookingKunjunganSeeder::class,
        ]);
    }
}
