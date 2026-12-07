<?php

namespace Tests\Feature;

use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Hosting gratis bisa mengosongkan storage saat dimulai ulang, sementara
 * database tetap menyimpan path foto. Halaman tidak boleh rusak.
 */
class FotoHilangTest extends TestCase
{
    use LazilyRefreshDatabase;

    private Penenun $penenun;

    private JenisUlos $motif;

    private Ulos $ulos;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::disk('public')->put('foto-proses/masih-ada.jpg', 'isi');

        $this->penenun = Penenun::factory()->terverifikasi()->create([
            'nama' => 'Rosdiana Simbolon',
            'foto' => 'penenun/hilang.jpg',
        ]);
        $this->motif = JenisUlos::factory()->create(['nama' => 'Ragi Hotang', 'foto' => 'jenis-ulos/hilang.jpg']);
        $this->ulos = Ulos::factory()->terverifikasi()->for($this->penenun)->for($this->motif)->create();
        $this->ulos->fotoProses()->create(['file_path' => 'foto-proses/hilang-selesai.jpg', 'tahap' => 'selesai']);
        $this->ulos->fotoProses()->create(['file_path' => 'foto-proses/masih-ada.jpg', 'tahap' => 'di_alat_tenun']);
    }

    public function test_public_pages_still_render_without_broken_image_links(): void
    {
        foreach ([
            route('beranda'),
            route('penenun.index'),
            route('penenun.show', $this->penenun),
            route('motif.index'),
            route('motif.show', $this->motif),
            route('paspor.show', $this->ulos),
        ] as $alamat) {
            $this->get($alamat)
                ->assertOk()
                ->assertDontSee('storage/penenun/hilang.jpg')
                ->assertDontSee('storage/jenis-ulos/hilang.jpg')
                ->assertDontSee('storage/foto-proses/hilang-selesai.jpg');
        }
    }

    public function test_missing_penenun_photo_falls_back_to_initials(): void
    {
        $this->get(route('penenun.show', $this->penenun))
            ->assertOk()
            ->assertSee('aria-label="Inisial Rosdiana Simbolon"', false)
            ->assertSee('>RS</span>', false);
    }

    public function test_passport_uses_remaining_photo_as_cover_and_pattern_for_missing_one(): void
    {
        $html = $this->get(route('paspor.show', $this->ulos))
            ->assertOk()
            ->assertSee('Foto tidak tersedia')
            ->getContent();

        // Foto sampul pindah ke foto yang masih ada.
        $this->assertMatchesRegularExpression('~<img src="[^"]*storage/foto-proses/masih-ada\.jpg" alt="Ulos Ragi Hotang dengan kode paspor~', $html);
    }

    public function test_motif_without_photo_file_shows_pattern(): void
    {
        $this->get(route('motif.show', $this->motif))
            ->assertOk()
            ->assertSee('aria-label="Ilustrasi corak ulos Ragi Hotang"', false);
    }

    public function test_admin_is_told_which_files_are_missing(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.penenun.show', $this->penenun))->assertOk()->assertSee('Berkas foto hilang dari storage');
        $this->get(route('admin.jenis-ulos.show', $this->motif))->assertOk()->assertSee('Berkas foto hilang dari storage');
        $this->get(route('admin.ulos.show', $this->ulos))->assertOk()->assertSee('Berkas foto hilang dari storage. Hapus lalu unggah ulang.');
        $this->get(route('admin.penenun.edit', $this->penenun))->assertOk()->assertSee('Berkas foto lama hilang dari storage');
    }
}
