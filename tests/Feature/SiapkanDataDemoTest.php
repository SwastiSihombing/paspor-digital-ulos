<?php

namespace Tests\Feature;

use App\Models\BookingKunjungan;
use App\Models\FotoProses;
use App\Models\Ulos;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

/**
 * Perintah yang dijalankan job Wasmer setelah setiap deploy.
 */
class SiapkanDataDemoTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_empty_database_gets_demo_data_with_sample_photos(): void
    {
        $this->artisan('app:siapkan-data-demo')->assertSuccessful();

        $this->assertSame(2, User::count());
        $this->assertSame(5, Ulos::count());
        $this->assertSame(5, BookingKunjungan::count());
        $this->assertTrue(FotoProses::all()->every->berkasAda());
    }

    public function test_running_again_skips_the_seeder_and_keeps_the_data(): void
    {
        $this->artisan('app:siapkan-data-demo')->assertSuccessful();

        $this->artisan('app:siapkan-data-demo')
            ->expectsOutputToContain('seeder data demo dilewati')
            ->assertSuccessful();

        $this->assertSame(2, User::count());
        $this->assertSame(5, Ulos::count());
    }

    public function test_database_with_real_data_is_never_seeded(): void
    {
        User::factory()->admin()->create(['email' => 'admin-asli@contoh.test']);

        $this->artisan('app:siapkan-data-demo')->assertSuccessful();

        $this->assertSame(['admin-asli@contoh.test'], User::pluck('email')->all());
        $this->assertSame(0, Ulos::count());
    }

    public function test_sample_photos_lost_after_redeploy_are_restored(): void
    {
        $this->artisan('app:siapkan-data-demo')->assertSuccessful();
        $foto = FotoProses::firstOrFail();
        Storage::disk('public')->delete($foto->file_path);

        $this->artisan('app:siapkan-data-demo')->assertSuccessful();

        Storage::disk('public')->assertExists($foto->file_path);
    }

    public function test_failed_seeding_leaves_the_database_empty_for_the_next_attempt(): void
    {
        $this->app->bind(DatabaseSeeder::class, fn () => new class extends Seeder
        {
            public function run(): void
            {
                User::factory()->create();

                throw new RuntimeException('Seeding gagal di tengah jalan.');
            }
        });

        try {
            $this->artisan('app:siapkan-data-demo')->run();
            $this->fail('Kegagalan seeding seharusnya diteruskan agar job Wasmer tercatat gagal.');
        } catch (RuntimeException $e) {
            $this->assertSame('Seeding gagal di tengah jalan.', $e->getMessage());
        }

        $this->assertSame(0, User::count());
    }
}
