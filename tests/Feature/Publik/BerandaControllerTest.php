<?php

namespace Tests\Feature\Publik;

use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BerandaControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_home_page_has_hero_steps_and_calls_to_action(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Setiap Helai')
            ->assertSee('Punya Cerita')
            ->assertSee('Cek Keaslian Ulos')
            ->assertSee('Kenali Penenun')
            ->assertSee('Ulos mesin atau tenun tangan?')
            ->assertSeeInOrder(['Penenun menenun dan didokumentasikan', 'Paspor diterbitkan', 'Pindai QR untuk cek keaslian'])
            ->assertSee('Kunjungi Penenunnya')
            ->assertSee('href="'.route('cek').'"', false)
            ->assertSee('href="'.route('penenun.index').'"', false);
    }

    public function test_home_page_shows_three_newest_verified_penenun_only(): void
    {
        Penenun::factory()->terverifikasi()->create(['nama' => 'Penenun Lama', 'tanggal_verifikasi' => '2026-01-01']);
        foreach (['Penenun A', 'Penenun B', 'Penenun C'] as $urutan => $nama) {
            Penenun::factory()->terverifikasi()->create(['nama' => $nama, 'tanggal_verifikasi' => '2026-06-0'.($urutan + 1)]);
        }
        Penenun::factory()->create(['nama' => 'Penenun Menunggu']);

        $respons = $this->get(route('beranda'))->assertOk();

        $this->assertSame(['Penenun C', 'Penenun B', 'Penenun A'], $respons->viewData('daftarPenenun')->pluck('nama')->all());
        $respons->assertDontSee('Penenun Menunggu')->assertDontSee('Penenun Lama');
    }

    public function test_home_page_lists_motifs_and_public_counts(): void
    {
        JenisUlos::factory()->create(['nama' => 'Ragi Hotang']);
        $terverifikasi = Penenun::factory()->terverifikasi()->create();
        Ulos::factory()->terverifikasi()->for($terverifikasi)->count(2)->create();
        // Paspor terbit tapi penenunnya sedang ditinjau ulang: tidak dihitung.
        Ulos::factory()->terverifikasi()->for(Penenun::factory())->create();
        Ulos::factory()->for($terverifikasi)->create();

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Ulos Ragi Hotang')
            ->assertViewHas('jumlahPenenun', 1)
            ->assertViewHas('jumlahUlos', 2);
    }

    public function test_every_public_page_has_meta_tags(): void
    {
        $penenun = Penenun::factory()->terverifikasi()->create();
        $motif = JenisUlos::factory()->create();

        foreach ([route('beranda'), route('cek'), route('penenun.index'), route('penenun.show', $penenun), route('motif.index'), route('motif.show', $motif)] as $alamat) {
            $this->get($alamat)
                ->assertOk()
                ->assertSee('<meta name="description"', false)
                ->assertSee('<meta property="og:title"', false)
                ->assertSee('<meta property="og:description"', false);
        }
    }

    public function test_navbar_links_to_all_public_sections(): void
    {
        $this->get(route('beranda'))
            ->assertSeeInOrder(['Beranda', 'Cek Paspor', 'Penenun', 'Motif Ulos'])
            ->assertSee('href="'.route('motif.index').'"', false);
    }

    public function test_demo_notice_is_shown_in_the_footer_by_default(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Data penenun di situs ini adalah data contoh untuk keperluan demo.');
    }

    public function test_demo_notice_can_be_turned_off(): void
    {
        config(['app.demo_notice' => false]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertDontSee('data contoh untuk keperluan demo');
    }
}
