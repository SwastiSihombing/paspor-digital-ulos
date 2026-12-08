<?php

namespace Tests\Feature;

use App\Models\BookingKunjungan;
use App\Models\FotoProses;
use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        // Sisa seeding sebelumnya dan berkas lain yang harus tetap ada.
        Storage::disk('public')->put('foto-proses/lama.jpg', 'isi');
        Storage::disk('public')->put('penenun/lama.jpg', 'isi');
        Storage::disk('public')->put('jenis-ulos/tetap.jpg', 'isi');
        $this->seed();
    }

    public function test_old_sample_photos_are_cleared_before_seeding(): void
    {
        Storage::disk('public')->assertMissing('foto-proses/lama.jpg');
        Storage::disk('public')->assertMissing('penenun/lama.jpg');
        Storage::disk('public')->assertExists('jenis-ulos/tetap.jpg');
    }

    public function test_every_penenun_gets_a_unique_slug(): void
    {
        $daftarSlug = Penenun::pluck('slug');

        $this->assertNotContains(null, $daftarSlug);
        $this->assertSame($daftarSlug->count(), $daftarSlug->unique()->count());
        $this->assertContains('rosdiana-simbolon', $daftarSlug);
    }

    public function test_every_published_passport_meets_the_publishing_rules(): void
    {
        $daftarTerbit = Ulos::with('penenun')->where('status_paspor', 'terverifikasi')->get();

        $this->assertNotEmpty($daftarTerbit);
        foreach ($daftarTerbit as $ulos) {
            $this->assertSame('terverifikasi', $ulos->penenun->status_verifikasi, $ulos->kode_paspor);
            $this->assertSame([], $ulos->kekuranganUntukTerbit(), $ulos->kode_paspor);
            $this->assertSame('terverifikasi', $ulos->statusPublik(), $ulos->kode_paspor);
        }
    }

    public function test_some_drafts_remain_including_one_ready_to_publish(): void
    {
        $daftarDraft = Ulos::where('status_paspor', 'draft')->get();

        $this->assertGreaterThanOrEqual(2, $daftarDraft->count());
        $this->assertTrue($daftarDraft->contains(fn (Ulos $ulos) => $ulos->kekuranganUntukTerbit() === []));
        $this->assertTrue($daftarDraft->contains(fn (Ulos $ulos) => $ulos->kekuranganUntukTerbit() !== []));
    }

    public function test_photos_are_copied_into_public_storage_as_separate_files(): void
    {
        $daftarBerkas = FotoProses::pluck('file_path');

        $this->assertNotEmpty($daftarBerkas);
        $this->assertSame($daftarBerkas->count(), $daftarBerkas->unique()->count());
        foreach ($daftarBerkas as $berkas) {
            $this->assertStringStartsWith('foto-proses/', $berkas);
            Storage::disk('public')->assertExists($berkas);
        }
    }

    public function test_seeds_admin_verifier_and_five_bookings(): void
    {
        $this->assertSame(['admin', 'verifikator'], User::orderBy('role')->pluck('role')->all());
        $this->assertSame(5, BookingKunjungan::count());
    }

    public function test_sample_bookings_follow_the_visitor_limit_of_the_booking_form(): void
    {
        $this->assertSame(0, BookingKunjungan::whereNotBetween('jumlah_orang', [1, 4])->count());
    }

    public function test_sample_penenun_have_distinct_initials(): void
    {
        $daftarInisial = Penenun::pluck('nama')->map(fn (string $nama) => mb_substr($nama, 0, 1));

        $this->assertSame($daftarInisial->count(), $daftarInisial->unique()->count());
        $this->assertSame([], Penenun::where('nama', 'like', '%Contoh%')->pluck('nama')->all());
    }

    public function test_every_motif_has_a_linked_source(): void
    {
        foreach (JenisUlos::all() as $motif) {
            $this->assertMatchesRegularExpression('~https://\S+~', $motif->sumber_referensi, $motif->nama);
            $this->assertStringNotContainsString('Perlu diverifikasi', $motif->sumber_referensi);
        }
    }

    public function test_sample_penenun_store_available_days_as_arrays(): void
    {
        $this->assertSame(['Senin', 'Rabu', 'Sabtu'], Penenun::where('nama', 'Rosdiana Simbolon')->sole()->namaHariTersedia());
    }
}
