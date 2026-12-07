<?php

namespace Database\Seeders;

use App\Models\FotoProses;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Memulihkan berkas foto contoh yang hilang (misalnya hosting gratis dimulai
 * ulang dan folder storage kosong lagi) tanpa mengubah isi database.
 *
 *     php artisan db:seed --class=PulihkanFotoContohSeeder --force
 *
 * Hanya foto bertanda FotoProses::KETERANGAN_CONTOH yang dipulihkan. Foto asli
 * unggahan admin tidak pernah diganti gambar contoh, karena foto itu adalah
 * bukti proses tenun yang sebenarnya.
 */
class PulihkanFotoContohSeeder extends Seeder
{
    /** @var array<string, list<string>> */
    private const GAMBAR_PER_TAHAP = [
        'di_alat_tenun' => ['alat-tenun-1.jpg', 'alat-tenun-2.jpg'],
        'selesai' => ['ulos-selesai.jpg'],
    ];

    public function run(): void
    {
        $jumlahDipulihkan = 0;

        FotoProses::where('keterangan', FotoProses::KETERANGAN_CONTOH)
            ->orderBy('id')
            ->each(function (FotoProses $foto) use (&$jumlahDipulihkan): void {
                if ($foto->berkasAda()) {
                    return;
                }

                $pilihan = self::GAMBAR_PER_TAHAP[$foto->tahap];
                $gambar = $pilihan[$foto->id % count($pilihan)];

                Storage::disk('public')->put($foto->file_path, file_get_contents(database_path("seeders/images/{$gambar}")));
                $jumlahDipulihkan++;
            });

        $this->command?->info("{$jumlahDipulihkan} foto contoh dipulihkan.");
    }
}
