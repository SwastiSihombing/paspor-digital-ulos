<?php

namespace Tests\Feature\Admin;

use App\Models\JenisUlos;
use App\Models\Ulos;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JenisUlosControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * @param  array<string, mixed>  $ubahan
     * @return array<string, mixed>
     */
    private function dataJenis(array $ubahan = []): array
    {
        return [
            'nama' => 'Ragi Uji',
            'makna' => 'Makna uji.',
            'penggunaan_adat' => 'Adat uji.',
            'asal_daerah' => 'Toba',
            'sumber_referensi' => 'Referensi uji.',
            ...$ubahan,
        ];
    }

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_creates_jenis_ulos_with_photo(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin())->post(route('admin.jenis-ulos.store'), $this->dataJenis([
            'foto' => UploadedFile::fake()->image('corak.jpg'),
        ]));

        $jenis = JenisUlos::sole();
        $response->assertRedirect(route('admin.jenis-ulos.show', $jenis))
            ->assertSessionHas('sukses', 'Jenis ulos berhasil ditambahkan.');
        $this->assertDatabaseHas('jenis_ulos', $this->dataJenis());
        $this->assertStringStartsWith('jenis-ulos/', $jenis->foto);
        Storage::disk('public')->assertExists($jenis->foto);
    }

    public function test_index_show_and_forms_render_the_data(): void
    {
        $jenis = JenisUlos::factory()->create(['nama' => 'Corak Terlihat']);
        $this->actingAs($this->admin());

        $this->get(route('admin.jenis-ulos.index'))->assertOk()->assertSee('Corak Terlihat');
        $this->get(route('admin.jenis-ulos.show', $jenis))->assertOk()->assertSee('Corak Terlihat');
        $this->get(route('admin.jenis-ulos.edit', $jenis))->assertOk()->assertSee('Corak Terlihat');
        $this->get(route('admin.jenis-ulos.create'))->assertOk();
    }

    public function test_admin_updates_jenis_ulos(): void
    {
        $jenis = JenisUlos::factory()->create();

        $this->actingAs($this->admin())
            ->put(route('admin.jenis-ulos.update', $jenis), $this->dataJenis(['nama' => 'Nama Baru']))
            ->assertRedirect(route('admin.jenis-ulos.show', $jenis));

        $this->assertSame('Nama Baru', $jenis->refresh()->nama);
    }

    public function test_missing_required_fields_are_rejected_with_indonesian_messages(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.jenis-ulos.store'), [])
            ->assertSessionHasErrors([
                'nama' => 'Isian nama wajib diisi.',
                'makna' => 'Isian makna wajib diisi.',
            ]);

        $this->assertDatabaseCount('jenis_ulos', 0);
    }

    public function test_oversized_photo_is_rejected(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.jenis-ulos.store'), $this->dataJenis([
                'foto' => UploadedFile::fake()->image('besar.jpg')->size(2049),
            ]))
            ->assertSessionHasErrors(['foto' => 'Ukuran foto maksimal 2048 kilobyte.']);

        $this->assertDatabaseCount('jenis_ulos', 0);
    }

    public function test_unused_jenis_ulos_is_deleted_with_its_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('jenis-ulos/lama.jpg', 'isi');
        $jenis = JenisUlos::factory()->create(['foto' => 'jenis-ulos/lama.jpg']);

        $this->actingAs($this->admin())
            ->delete(route('admin.jenis-ulos.destroy', $jenis))
            ->assertRedirect(route('admin.jenis-ulos.index'));

        $this->assertModelMissing($jenis);
        Storage::disk('public')->assertMissing('jenis-ulos/lama.jpg');
    }

    public function test_jenis_ulos_in_use_cannot_be_deleted(): void
    {
        $jenis = JenisUlos::factory()->create();
        Ulos::factory()->for($jenis, 'jenisUlos')->create();

        $this->actingAs($this->admin())
            ->from(route('admin.jenis-ulos.show', $jenis))
            ->delete(route('admin.jenis-ulos.destroy', $jenis))
            ->assertRedirect(route('admin.jenis-ulos.show', $jenis))
            ->assertSessionHas('gagal', 'Jenis ulos tidak bisa dihapus karena masih dipakai data ulos.');

        $this->assertModelExists($jenis);
    }
}
