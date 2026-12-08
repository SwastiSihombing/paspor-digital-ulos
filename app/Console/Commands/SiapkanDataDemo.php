<?php

namespace App\Console\Commands;

use App\Models\User;
use Database\Seeders\PulihkanFotoContohSeeder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Menyiapkan database di server setelah deploy. Aman dijalankan berulang:
 * migration hanya menjalankan yang belum ada, data demo hanya diisi ke
 * database yang masih kosong, dan foto contoh hanya dipulihkan yang hilang.
 */
#[Signature('app:siapkan-data-demo')]
#[Description('Jalankan migration, isi data demo bila database masih kosong, lalu pulihkan foto contoh')]
class SiapkanDataDemo extends Command
{
    public function handle(): int
    {
        if ($this->call('migrate', ['--force' => true]) !== self::SUCCESS) {
            $this->error('Migration gagal, data demo tidak diisi.');

            return self::FAILURE;
        }

        if (User::query()->exists()) {
            $this->info('Database sudah berisi data, seeder data demo dilewati.');
        } else {
            // Satu transaksi: bila seeding gagal di tengah, database tetap kosong
            // sehingga deploy berikutnya bisa mencoba lagi dari awal.
            DB::transaction(fn () => $this->call('db:seed', ['--force' => true]));
        }

        $this->call('db:seed', ['--class' => PulihkanFotoContohSeeder::class, '--force' => true]);

        return self::SUCCESS;
    }
}
