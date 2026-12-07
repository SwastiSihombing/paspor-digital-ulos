<?php

namespace Tests\Feature\Admin;

use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/**
 * Menghapus penenun, jenis ulos, dan ulos hanya boleh dilakukan admin.
 */
class HakHapusTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function verifikator(): User
    {
        return User::factory()->create(['role' => 'verifikator']);
    }

    public function test_verifier_cannot_delete_penenun(): void
    {
        $penenun = Penenun::factory()->create();

        $this->actingAs($this->verifikator())
            ->delete(route('admin.penenun.destroy', $penenun))
            ->assertForbidden();

        $this->assertModelExists($penenun);
    }

    public function test_verifier_cannot_delete_jenis_ulos(): void
    {
        $jenis = JenisUlos::factory()->create();

        $this->actingAs($this->verifikator())
            ->delete(route('admin.jenis-ulos.destroy', $jenis))
            ->assertForbidden();

        $this->assertModelExists($jenis);
    }

    public function test_verifier_cannot_delete_ulos(): void
    {
        $ulos = Ulos::factory()->create();

        $this->actingAs($this->verifikator())
            ->delete(route('admin.ulos.destroy', $ulos))
            ->assertForbidden();

        $this->assertModelExists($ulos);
    }

    public function test_verifier_does_not_see_delete_buttons(): void
    {
        $penenun = Penenun::factory()->create();
        $jenis = JenisUlos::factory()->create();
        $ulos = Ulos::factory()->create();
        $this->actingAs($this->verifikator());

        $this->get(route('admin.penenun.show', $penenun))->assertOk()
            ->assertDontSee(route('admin.penenun.destroy', $penenun).'"', false);
        $this->get(route('admin.jenis-ulos.show', $jenis))->assertOk()
            ->assertDontSee(route('admin.jenis-ulos.destroy', $jenis).'"', false);
        $this->get(route('admin.ulos.show', $ulos))->assertOk()
            ->assertDontSee(route('admin.ulos.destroy', $ulos).'"', false);
    }

    public function test_admin_sees_delete_buttons(): void
    {
        $penenun = Penenun::factory()->create();
        $jenis = JenisUlos::factory()->create();
        $ulos = Ulos::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.penenun.show', $penenun))->assertSee(route('admin.penenun.destroy', $penenun).'"', false);
        $this->get(route('admin.jenis-ulos.show', $jenis))->assertSee(route('admin.jenis-ulos.destroy', $jenis).'"', false);
        $this->get(route('admin.ulos.show', $ulos))->assertSee(route('admin.ulos.destroy', $ulos).'"', false);
    }

    public function test_verifier_can_still_edit_and_verify(): void
    {
        $penenun = Penenun::factory()->create();

        $this->actingAs($this->verifikator())
            ->patch(route('admin.penenun.verifikasi', $penenun))
            ->assertSessionHas('sukses');

        $this->assertSame('terverifikasi', $penenun->refresh()->status_verifikasi);
    }
}
