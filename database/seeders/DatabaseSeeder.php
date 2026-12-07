<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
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
