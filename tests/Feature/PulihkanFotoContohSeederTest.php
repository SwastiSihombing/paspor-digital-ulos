<?php

namespace Tests\Feature;

use App\Models\FotoProses;
use App\Models\Ulos;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PulihkanFotoContohSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class PulihkanFotoContohSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_sample_photos_lost_after_restart_are_restored_without_touching_the_database(): void
    {
        $this->seed(DatabaseSeeder::class);
        $sebelum = FotoProses::orderBy('id')->get(['id', 'file_path', 'tahap'])->toArray();

        // Simulasi hosting dimulai ulang: semua berkas upload hilang.
        Storage::disk('public')->deleteDirectory('foto-proses');

        $this->seed(PulihkanFotoContohSeeder::class);

        $this->assertSame($sebelum, FotoProses::orderBy('id')->get(['id', 'file_path', 'tahap'])->toArray());
        foreach (FotoProses::all() as $foto) {
            Storage::disk('public')->assertExists($foto->file_path);
        }
    }

    public function test_real_uploaded_photos_are_never_replaced_with_sample_images(): void
    {
        $ulos = Ulos::factory()->create();
        $asli = $ulos->fotoProses()->create(['file_path' => 'foto-proses/asli.jpg', 'tahap' => 'di_alat_tenun', 'keterangan' => 'Foto dari penenun']);

        $this->seed(PulihkanFotoContohSeeder::class);

        Storage::disk('public')->assertMissing($asli->file_path);
    }

    public function test_existing_files_are_left_as_they_are(): void
    {
        $ulos = Ulos::factory()->create();
        Storage::disk('public')->put('foto-proses/ada.jpg', 'isi lama');
        $ulos->fotoProses()->create(['file_path' => 'foto-proses/ada.jpg', 'tahap' => 'selesai', 'keterangan' => FotoProses::KETERANGAN_CONTOH]);

        $this->seed(PulihkanFotoContohSeeder::class);

        $this->assertSame('isi lama', Storage::disk('public')->get('foto-proses/ada.jpg'));
    }

    public function test_full_seeder_refuses_to_run_on_a_filled_database_and_keeps_uploads(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::disk('public')->put('foto-proses/unggahan-asli.jpg', 'isi');

        try {
            $this->seed(DatabaseSeeder::class);
            $this->fail('Seeder seharusnya menolak database yang sudah berisi data.');
        } catch (RuntimeException $galat) {
            $this->assertStringContainsString('migrate:fresh --seed', $galat->getMessage());
        }

        Storage::disk('public')->assertExists('foto-proses/unggahan-asli.jpg');
    }
}
