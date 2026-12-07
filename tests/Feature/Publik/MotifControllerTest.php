<?php

namespace Tests\Feature\Publik;

use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class MotifControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_list_shows_every_motif(): void
    {
        JenisUlos::factory()->create(['nama' => 'Ragi Hotang']);
        JenisUlos::factory()->create(['nama' => 'Sadum']);

        $this->get(route('motif.index'))
            ->assertOk()
            ->assertSeeInOrder(['Ulos Ragi Hotang', 'Ulos Sadum']);
    }

    public function test_detail_shows_meaning_custom_origin_and_source(): void
    {
        $motif = JenisUlos::factory()->create([
            'nama' => 'Ragidup',
            'makna' => 'Lambang kehidupan.',
            'penggunaan_adat' => 'Dipakai pada upacara penting.',
            'asal_daerah' => 'Batak Toba',
            'sumber_referensi' => 'Buku Ulos Batak, 2020',
        ]);

        $this->get(route('motif.show', $motif))
            ->assertOk()
            ->assertSeeInOrder(['Makna', 'Lambang kehidupan.', 'Penggunaan dalam Adat', 'Dipakai pada upacara penting.', 'Sumber', 'Buku Ulos Batak, 2020'])
            ->assertSee('Asal daerah: Batak Toba');
    }

    public function test_detail_lists_only_publicly_verified_ulos_of_that_motif(): void
    {
        $motif = JenisUlos::factory()->create();
        $penenun = Penenun::factory()->terverifikasi()->create();
        Ulos::factory()->terverifikasi()->for($penenun)->for($motif)->create(['kode_paspor' => 'PDU-2026-0001']);
        Ulos::factory()->for($penenun)->for($motif)->create(['kode_paspor' => 'PDU-2026-0002']);
        Ulos::factory()->terverifikasi()->for(Penenun::factory())->for($motif)->create(['kode_paspor' => 'PDU-2026-0003']);
        Ulos::factory()->terverifikasi()->for($penenun)->create(['kode_paspor' => 'PDU-2026-0004']);

        $this->get(route('motif.show', $motif))
            ->assertOk()
            ->assertSee('PDU-2026-0001')
            ->assertDontSee('PDU-2026-0002')
            ->assertDontSee('PDU-2026-0003')
            ->assertDontSee('PDU-2026-0004');
    }

    public function test_unknown_motif_is_not_found(): void
    {
        $this->get('/motif/999')->assertNotFound();
    }

    public function test_sources_are_listed_as_clickable_links_one_per_line(): void
    {
        $motif = JenisUlos::factory()->create([
            'sumber_referensi' => "Desiani (2022). Jurnal Ilmu Budaya. https://contoh.test/a?b=1&c=2\nBuku tanpa tautan",
        ]);

        $this->get(route('motif.show', $motif))
            ->assertOk()
            ->assertSee('<a href="https://contoh.test/a?b=1&amp;c=2" target="_blank" rel="noopener noreferrer"', false)
            ->assertSeeInOrder(['<li>Desiani (2022). Jurnal Ilmu Budaya.', '<li>Buku tanpa tautan</li>'], false);
    }

    public function test_html_in_sources_is_escaped_and_only_http_links_are_made(): void
    {
        $motif = JenisUlos::factory()->create([
            'sumber_referensi' => '<script>alert(1)</script> javascript:alert(2) https://contoh.test/x"onmouseover="alert(3)',
        ]);

        $html = $this->get(route('motif.show', $motif))->assertOk()->getContent();

        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringNotContainsString('href="javascript:', $html);
        $this->assertStringNotContainsString('"onmouseover="', $html);
    }

    public function test_source_section_is_hidden_when_empty(): void
    {
        $motif = JenisUlos::factory()->create(['sumber_referensi' => null]);

        $this->get(route('motif.show', $motif))
            ->assertOk()
            ->assertDontSee('>Sumber</h2>', false);
    }
}
