<?php

namespace Tests\Feature;

use App\Models\JenisUlos;
use App\Models\LogScan;
use App\Models\Penenun;
use App\Models\Ulos;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PasporUlosControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_sees_verified_passport_with_ulos_type_and_penenun(): void
    {
        $penenun = Penenun::factory()->terverifikasi()->create([
            'nama' => 'Penenun Uji',
            'kecamatan' => 'Simanindo',
            'terima_kunjungan' => true,
            'hari_tersedia' => [6],
        ]);
        $jenis = JenisUlos::factory()->create(['nama' => 'Ragi Hotang', 'makna' => 'Ikatan yang kuat.']);
        $ulos = Ulos::factory()->terverifikasi()->for($penenun)->for($jenis)->create([
            'kode_paspor' => 'PDU-UJI-0001',
            'warna' => 'Merah marun',
            'lama_pengerjaan_hari' => 21,
            'tanggal_selesai' => '2026-10-05',
            'harga' => 850000,
        ]);

        $this->get(route('paspor.show', $ulos))
            ->assertOk()
            ->assertSeeInOrder(['Terverifikasi', 'Ragi Hotang', 'PDU-UJI-0001'])
            ->assertSee('Merah marun')
            ->assertSee('21 hari')
            ->assertSee('05 Oktober 2026')
            ->assertSee('Rp 850.000')
            ->assertSee('Ikatan yang kuat.')
            ->assertSee('Penenun Uji')
            ->assertSee('Kec. Simanindo')
            ->assertSee('menerima kunjungan pada hari Sabtu')
            ->assertSee(route('kunjungan.create', $penenun))
            ->assertSee(route('penenun.show', $penenun))
            ->assertSee(route('motif.show', $jenis));
    }

    public function test_published_passport_of_unverified_penenun_is_shown_as_under_review(): void
    {
        $penenun = Penenun::factory()->create(['status_verifikasi' => 'menunggu']);
        $ulos = Ulos::factory()->terverifikasi()->for($penenun)->create();

        $this->get(route('paspor.show', $ulos))
            ->assertOk()
            ->assertSee('Dalam peninjauan ulang')
            ->assertDontSee('Terverifikasi');

        // Status di database tetap, supaya pulih sendiri setelah penenun diverifikasi ulang.
        $this->assertSame('terverifikasi', $ulos->refresh()->status_paspor);
    }

    public function test_passport_shows_verified_again_after_penenun_is_reverified(): void
    {
        $penenun = Penenun::factory()->create(['status_verifikasi' => 'menunggu']);
        $ulos = Ulos::factory()->terverifikasi()->for($penenun)->create();

        $penenun->update(['status_verifikasi' => 'terverifikasi']);

        $this->get(route('paspor.show', $ulos))
            ->assertOk()
            ->assertSee('Terverifikasi')
            ->assertDontSee('Dalam peninjauan ulang');
    }

    #[TestWith(['draft', 'terverifikasi', 'draft'])]
    #[TestWith(['draft', 'menunggu', 'draft'])]
    #[TestWith(['terverifikasi', 'terverifikasi', 'terverifikasi'])]
    #[TestWith(['terverifikasi', 'menunggu', 'peninjauan_ulang'])]
    #[TestWith(['terverifikasi', 'ditolak', 'peninjauan_ulang'])]
    #[TestWith(['dicabut', 'terverifikasi', 'dicabut'])]
    #[TestWith(['dicabut', 'menunggu', 'dicabut'])]
    public function test_public_status_combines_passport_and_penenun_status(string $statusPaspor, string $statusPenenun, string $harapan): void
    {
        $ulos = Ulos::factory()
            ->for(Penenun::factory()->state(['status_verifikasi' => $statusPenenun]))
            ->create(['status_paspor' => $statusPaspor]);

        $this->assertSame($harapan, $ulos->statusPublik());
    }

    public function test_empty_details_are_not_shown(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create(['harga' => null, 'bahan' => null]);

        $this->get(route('paspor.show', $ulos))
            ->assertOk()
            ->assertDontSee('Harga')
            ->assertDontSee('Bahan');
    }

    public function test_process_photos_are_listed_with_their_stage(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('foto-proses/alat.jpg', 'isi');
        $ulos = Ulos::factory()->terverifikasi()->create();
        $ulos->fotoProses()->create([
            'file_path' => 'foto-proses/alat.jpg',
            'tahap' => 'di_alat_tenun',
            'keterangan' => 'Benang mulai dipasang',
        ]);

        $this->get(route('paspor.show', $ulos))
            ->assertOk()
            ->assertSee('Jejak Proses Menenun')
            ->assertSee('Di alat tenun')
            ->assertSee('Benang mulai dipasang')
            ->assertSee('storage/foto-proses/alat.jpg');
    }

    public function test_qr_scan_is_logged_with_hashed_ip_then_redirected_to_clean_url(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create(['kode_paspor' => 'PDU-2026-0001']);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.7'])
            ->withHeader('User-Agent', 'Peramban Uji')
            ->get('/ulos/PDU-2026-0001?src=qr')
            ->assertRedirect('/ulos/PDU-2026-0001');

        $log = LogScan::sole();
        $this->assertSame($ulos->id, $log->ulos_id);
        $this->assertSame(hash_hmac('sha256', '203.0.113.7', config('app.key')), $log->ip_hash);
        $this->assertSame(64, strlen($log->ip_hash));
        $this->assertStringNotContainsString('203.0.113.7', $log->ip_hash);
        $this->assertSame('Peramban Uji', $log->user_agent);
    }

    public function test_visit_without_qr_marker_is_not_logged(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create();

        $this->get(route('paspor.show', $ulos))->assertOk();
        $this->get(route('paspor.show', ['ulos' => $ulos, 'src' => 'tautan']))->assertOk();

        $this->assertDatabaseCount('log_scan', 0);
    }

    public function test_qr_scan_by_logged_in_user_is_not_logged(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('paspor.show', ['ulos' => $ulos, 'src' => 'qr']))
            ->assertRedirect(route('paspor.show', $ulos));

        $this->assertDatabaseCount('log_scan', 0);
    }

    public function test_long_user_agent_is_cut_to_column_length(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create();

        $this->withHeader('User-Agent', str_repeat('a', 300))
            ->get(route('paspor.show', ['ulos' => $ulos, 'src' => 'qr']));

        $this->assertSame(255, strlen(LogScan::sole()->user_agent));
    }

    public function test_draft_passport_shows_not_found_page_and_is_not_logged(): void
    {
        $ulos = Ulos::factory()->create(['kode_paspor' => 'PDU-2026-0099', 'warna' => 'Warna Rahasia']);

        $this->get(route('paspor.show', ['ulos' => $ulos, 'src' => 'qr']))
            ->assertNotFound()
            ->assertSee('Paspor tidak ditemukan')
            ->assertDontSee('Warna Rahasia');

        $this->assertDatabaseCount('log_scan', 0);
    }

    public function test_unknown_code_shows_friendly_not_found_page_with_check_form(): void
    {
        $this->get('/ulos/TIDAK-ADA')
            ->assertNotFound()
            ->assertSee('Paspor tidak ditemukan')
            ->assertSee('Ulos dengan kode ini tidak terdaftar, kemungkinan bukan ulos berpaspor.')
            ->assertSee('action="'.route('cek').'"', false)
            ->assertSee('value="TIDAK-ADA"', false);
    }

    public function test_revoked_passport_shows_warning_without_details(): void
    {
        $penenun = Penenun::factory()->create(['nama' => 'Penenun Rahasia']);
        $ulos = Ulos::factory()->dicabut()->for($penenun)->create([
            'kode_paspor' => 'PDU-UJI-CABUT',
            'harga' => 500000,
        ]);

        $this->get(route('paspor.show', $ulos))
            ->assertOk()
            ->assertSee('Paspor dicabut')
            ->assertSee('bg-red-700', false)
            ->assertSee('PDU-UJI-CABUT')
            ->assertDontSee('>Tenun Tangan Terverifikasi</h1>', false)
            ->assertDontSee('Penenun Rahasia')
            ->assertDontSee('Rp 500.000');
    }

    public function test_html_in_penenun_story_is_escaped(): void
    {
        $penenun = Penenun::factory()->create(['cerita' => '<script>alert(1)</script>']);
        $ulos = Ulos::factory()->terverifikasi()->for($penenun)->create();

        $this->get(route('paspor.show', $ulos))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
