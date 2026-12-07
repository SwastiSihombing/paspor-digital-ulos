<?php

namespace Tests\Feature\Admin;

use App\Models\BookingKunjungan;
use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_dashboard_shows_summary_counts(): void
    {
        $terverifikasi = Penenun::factory()->terverifikasi()->count(2)->create();
        Penenun::factory()->count(3)->create();
        Penenun::factory()->create(['status_verifikasi' => 'ditolak']);
        $jenis = JenisUlos::factory()->count(4)->create();
        Ulos::factory()->recycle($terverifikasi)->recycle($jenis)->create();
        BookingKunjungan::factory()->recycle($terverifikasi)->count(2)->create();
        BookingKunjungan::factory()->recycle($terverifikasi)->status('dikonfirmasi')->create();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('penenunTerverifikasi', 2)
            ->assertViewHas('penenunMenunggu', 3)
            ->assertViewHas('jumlahJenisUlos', 4)
            ->assertViewHas('jumlahUlos', 1)
            ->assertViewHas('bookingMenunggu', 2);
    }
}
