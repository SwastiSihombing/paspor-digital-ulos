<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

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
        // Pengaman: seeding hanya untuk database kosong (setelah migrate:fresh).
        // Tanpa ini, db:seed di server yang sudah berisi data akan menghapus
        // foto unggahan asli lalu gagal karena akun demo sudah ada.
        if (User::query()->exists()) {
            throw new RuntimeException(
                'Database sudah berisi data. Gunakan "php artisan migrate:fresh --seed" untuk mengulang dari awal, '
                .'atau "php artisan db:seed --class=PulihkanFotoContohSeeder" untuk memulihkan foto contoh saja.'
            );
        }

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
