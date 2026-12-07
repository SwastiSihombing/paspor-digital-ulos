<?php

namespace Tests\Feature\Publik;

use App\Models\Penenun;
use App\Models\Ulos;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PenenunControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    // ---- Slug ----

    public function test_slug_is_generated_from_name_and_kept_unique(): void
    {
        $pertama = Penenun::factory()->create(['nama' => 'Tiurma Sihombing']);
        $kedua = Penenun::factory()->create(['nama' => 'Tiurma Sihombing']);
        $ketiga = Penenun::factory()->create(['nama' => 'Tiurma Sihombing']);

        $this->assertSame('tiurma-sihombing', $pertama->slug);
        $this->assertSame('tiurma-sihombing-2', $kedua->slug);
        $this->assertSame('tiurma-sihombing-3', $ketiga->slug);
    }

    public function test_slug_stays_when_name_changes(): void
    {
        $penenun = Penenun::factory()->create(['nama' => 'Nama Awal']);

        $penenun->update(['nama' => 'Nama Baru']);

        $this->assertSame('nama-awal', $penenun->refresh()->slug);
    }

    public function test_profile_url_uses_slug(): void
    {
        $penenun = Penenun::factory()->terverifikasi()->create(['nama' => 'Rosmawati Siregar']);

        $this->assertSame(url('/penenun/rosmawati-siregar'), route('penenun.show', $penenun));
        $this->get('/penenun/rosmawati-siregar')->assertOk()->assertSee('Rosmawati Siregar');
    }

    // ---- Hanya penenun terverifikasi ----

    public function test_list_shows_only_verified_penenun(): void
    {
        Penenun::factory()->terverifikasi()->create(['nama' => 'Sudah Diverifikasi']);
        Penenun::factory()->create(['nama' => 'Masih Menunggu']);
        Penenun::factory()->create(['nama' => 'Sudah Ditolak', 'status_verifikasi' => 'ditolak']);

        $this->get(route('penenun.index'))
            ->assertOk()
            ->assertSee('Sudah Diverifikasi')
            ->assertDontSee('Masih Menunggu')
            ->assertDontSee('Sudah Ditolak');
    }

    #[TestWith(['menunggu'])]
    #[TestWith(['ditolak'])]
    public function test_profile_of_unverified_penenun_is_not_found(string $status): void
    {
        $penenun = Penenun::factory()->create(['status_verifikasi' => $status]);

        $this->get(route('penenun.show', $penenun))->assertNotFound();
        $this->get(route('kunjungan.create', $penenun))->assertNotFound();
    }

    // ---- Isi profil ----

    public function test_profile_shows_story_location_days_and_published_ulos_only(): void
    {
        $penenun = Penenun::factory()->terverifikasi()->create([
            'nama' => 'Ibu Penenun',
            'desa' => 'Desa Lumban',
            'kecamatan' => 'Simanindo',
            'kabupaten' => 'Samosir',
            'cerita' => 'Menenun sejak kecil.',
            'terima_kunjungan' => true,
            'hari_tersedia' => [1, 6],
        ]);
        Ulos::factory()->terverifikasi()->for($penenun)->create(['kode_paspor' => 'PDU-2026-0001']);
        Ulos::factory()->for($penenun)->create(['kode_paspor' => 'PDU-2026-0002']);
        Ulos::factory()->dicabut()->for($penenun)->create(['kode_paspor' => 'PDU-2026-0003']);

        $this->get(route('penenun.show', $penenun))
            ->assertOk()
            ->assertSee('Menenun sejak kecil.')
            ->assertSee('Desa Lumban, Kecamatan Simanindo, Kabupaten Samosir')
            ->assertSeeInOrder(['Senin', 'Sabtu'])
            ->assertSee(route('kunjungan.create', $penenun))
            ->assertSee('PDU-2026-0001')
            ->assertDontSee('PDU-2026-0002')
            ->assertDontSee('PDU-2026-0003');
    }

    public function test_profile_without_visits_has_no_booking_button(): void
    {
        $penenun = Penenun::factory()->terverifikasi()->create(['terima_kunjungan' => false]);

        $this->get(route('penenun.show', $penenun))
            ->assertOk()
            ->assertSee('belum membuka jadwal kunjungan')
            ->assertDontSee(route('kunjungan.create', $penenun));
    }

    // ---- Privasi ----

    public function test_whatsapp_number_never_appears_in_public_html(): void
    {
        $penenun = Penenun::factory()->terverifikasi()->create([
            'no_whatsapp' => '6281299887766',
            'terima_kunjungan' => true,
            'hari_tersedia' => [1],
        ]);
        $ulos = Ulos::factory()->terverifikasi()->for($penenun)->create();

        foreach ([
            route('beranda'),
            route('penenun.index'),
            route('penenun.show', $penenun),
            route('kunjungan.create', $penenun),
            route('paspor.show', $ulos),
            route('motif.show', $ulos->jenis_ulos_id),
        ] as $alamat) {
            $this->get($alamat)->assertOk()->assertDontSee('81299887766', false);
        }
    }

    // ---- Hari tersedia ----

    public function test_days_are_stored_as_sorted_unique_json_and_shown_monday_first(): void
    {
        $penenun = Penenun::factory()->create(['hari_tersedia' => ['6', 0, 3, 3]]);

        // Dibandingkan setelah di-decode: MySQL menyimpan JSON dengan spasi, SQLite tidak.
        $this->assertSame([0, 3, 6], json_decode($penenun->getRawOriginal('hari_tersedia'), true));
        $this->assertSame([0, 3, 6], $penenun->refresh()->hari_tersedia);
        $this->assertSame([3, 6, 0], $penenun->daftarHariTersedia());
        $this->assertSame(['Rabu', 'Sabtu', 'Minggu'], $penenun->namaHariTersedia());
    }

    public function test_no_days_are_stored_as_null(): void
    {
        $penenun = Penenun::factory()->create(['hari_tersedia' => []]);

        $this->assertNull($penenun->getRawOriginal('hari_tersedia'));
        $this->assertSame([], $penenun->refresh()->daftarHariTersedia());
        $this->assertFalse($penenun->menerimaBooking());
    }

    public function test_public_profile_lists_available_day_names(): void
    {
        $penenun = Penenun::factory()->terverifikasi()->create(['terima_kunjungan' => true, 'hari_tersedia' => [0, 5]]);

        $this->get(route('penenun.show', $penenun))
            ->assertOk()
            ->assertSeeInOrder(['Hari kunjungan tersedia', 'Jumat', 'Minggu'], false);
    }
}
