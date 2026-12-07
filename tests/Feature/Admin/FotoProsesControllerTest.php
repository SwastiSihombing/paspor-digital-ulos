<?php

namespace Tests\Feature\Admin;

use App\Models\Ulos;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class FotoProsesControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_uploads_several_photos_at_once(): void
    {
        Storage::fake('public');
        $ulos = Ulos::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.ulos.foto-proses.store', $ulos), [
                'foto' => [
                    UploadedFile::fake()->image('satu.jpg'),
                    UploadedFile::fake()->image('dua.png'),
                    UploadedFile::fake()->image('tiga.webp'),
                ],
                'tahap' => 'di_alat_tenun',
                'keterangan' => 'Benang dipasang',
            ])
            ->assertRedirect(route('admin.ulos.show', $ulos))
            ->assertSessionHas('sukses', '3 foto proses berhasil ditambahkan.');

        $daftarFoto = $ulos->fotoProses()->get();
        $this->assertCount(3, $daftarFoto);
        foreach ($daftarFoto as $foto) {
            $this->assertSame('di_alat_tenun', $foto->tahap);
            $this->assertSame('Benang dipasang', $foto->keterangan);
            $this->assertStringStartsWith('foto-proses/', $foto->file_path);
            Storage::disk('public')->assertExists($foto->file_path);
        }
    }

    #[TestWith(['besar.jpg', 2049, 'di_alat_tenun', 'foto.0', 'Ukuran foto maksimal 2048 kilobyte.'])]
    #[TestWith(['dokumen.pdf', 10, 'di_alat_tenun', 'foto.0', 'Isian foto harus berupa gambar.'])]
    #[TestWith(['tenun.jpg', 10, 'dijemur', 'tahap', 'Pilihan tahap tidak dikenal.'])]
    public function test_invalid_upload_is_rejected(string $namaBerkas, int $kilobyte, string $tahap, string $kolom, string $pesan): void
    {
        Storage::fake('public');
        $ulos = Ulos::factory()->create();
        $berkas = str_ends_with($namaBerkas, '.jpg')
            ? UploadedFile::fake()->image($namaBerkas)->size($kilobyte)
            : UploadedFile::fake()->create($namaBerkas, $kilobyte, 'application/pdf');

        $this->actingAs($this->admin())
            ->post(route('admin.ulos.foto-proses.store', $ulos), ['foto' => [$berkas], 'tahap' => $tahap])
            ->assertSessionHasErrors([$kolom => $pesan]);

        $this->assertDatabaseCount('foto_proses', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_one_invalid_file_rejects_the_whole_upload(): void
    {
        Storage::fake('public');
        $ulos = Ulos::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.ulos.foto-proses.store', $ulos), [
                'foto' => [UploadedFile::fake()->image('baik.jpg'), UploadedFile::fake()->image('besar.jpg')->size(3000)],
                'tahap' => 'selesai',
            ])
            ->assertSessionHasErrors('foto.1');

        $this->assertDatabaseCount('foto_proses', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_more_than_ten_photos_are_rejected(): void
    {
        Storage::fake('public');
        $ulos = Ulos::factory()->create();
        $daftarBerkas = array_map(fn (int $nomor) => UploadedFile::fake()->image("foto-{$nomor}.jpg"), range(1, 11));

        $this->actingAs($this->admin())
            ->post(route('admin.ulos.foto-proses.store', $ulos), ['foto' => $daftarBerkas, 'tahap' => 'selesai'])
            ->assertSessionHasErrors(['foto' => 'Maksimal 10 foto dalam satu kali unggah.']);

        $this->assertDatabaseCount('foto_proses', 0);
    }

    public function test_photo_is_required(): void
    {
        $ulos = Ulos::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.ulos.foto-proses.store', $ulos), ['tahap' => 'selesai'])
            ->assertSessionHasErrors(['foto' => 'Isian foto wajib diisi.']);
    }

    public function test_admin_deletes_photo_and_its_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('foto-proses/a.jpg', 'isi');
        $ulos = Ulos::factory()->create();
        $foto = $ulos->fotoProses()->create(['file_path' => 'foto-proses/a.jpg', 'tahap' => 'selesai']);

        $this->actingAs($this->admin())
            ->delete(route('admin.ulos.foto-proses.destroy', [$ulos, $foto]))
            ->assertRedirect(route('admin.ulos.show', $ulos));

        $this->assertModelMissing($foto);
        Storage::disk('public')->assertMissing('foto-proses/a.jpg');
    }

    public function test_last_loom_photo_of_published_passport_cannot_be_deleted(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('foto-proses/alat.jpg', 'isi');
        $ulos = Ulos::factory()->terverifikasi()->create();
        $foto = $ulos->fotoProses()->create(['file_path' => 'foto-proses/alat.jpg', 'tahap' => 'di_alat_tenun']);
        // Foto tahap selesai tidak menggantikan bukti di alat tenun.
        $ulos->fotoProses()->create(['file_path' => 'foto-proses/jadi.jpg', 'tahap' => 'selesai']);

        $this->actingAs($this->admin())
            ->from(route('admin.ulos.show', $ulos))
            ->delete(route('admin.ulos.foto-proses.destroy', [$ulos, $foto]))
            ->assertRedirect(route('admin.ulos.show', $ulos))
            ->assertSessionHas('gagal', 'Foto ini tidak bisa dihapus karena menjadi satu-satunya bukti tahap "Di alat tenun" '
                .'untuk paspor yang sudah terbit. Unggah foto di alat tenun yang lain terlebih dahulu bila ingin menggantinya.');

        $this->assertModelExists($foto);
        Storage::disk('public')->assertExists('foto-proses/alat.jpg');
    }

    public function test_loom_photo_can_be_deleted_when_another_remains(): void
    {
        Storage::fake('public');
        $ulos = Ulos::factory()->terverifikasi()->create();
        $foto = $ulos->fotoProses()->create(['file_path' => 'foto-proses/a.jpg', 'tahap' => 'di_alat_tenun']);
        $ulos->fotoProses()->create(['file_path' => 'foto-proses/b.jpg', 'tahap' => 'di_alat_tenun']);

        $this->actingAs($this->admin())
            ->delete(route('admin.ulos.foto-proses.destroy', [$ulos, $foto]))
            ->assertSessionHas('sukses', 'Foto proses berhasil dihapus.');

        $this->assertModelMissing($foto);
    }

    #[TestWith(['draft'])]
    #[TestWith(['dicabut'])]
    public function test_last_loom_photo_can_be_deleted_when_passport_is_not_published(string $status): void
    {
        Storage::fake('public');
        $ulos = Ulos::factory()->create(['status_paspor' => $status]);
        $foto = $ulos->fotoProses()->create(['file_path' => 'foto-proses/a.jpg', 'tahap' => 'di_alat_tenun']);

        $this->actingAs($this->admin())
            ->delete(route('admin.ulos.foto-proses.destroy', [$ulos, $foto]))
            ->assertSessionHas('sukses');

        $this->assertModelMissing($foto);
    }

    public function test_show_page_hides_delete_button_of_the_last_proof(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create();
        $bukti = $ulos->fotoProses()->create(['file_path' => 'foto-proses/a.jpg', 'tahap' => 'di_alat_tenun']);
        $lain = $ulos->fotoProses()->create(['file_path' => 'foto-proses/b.jpg', 'tahap' => 'selesai']);

        $this->actingAs($this->admin())
            ->get(route('admin.ulos.show', $ulos))
            ->assertSee('Bukti wajib paspor terbit, tidak bisa dihapus.')
            ->assertDontSee(route('admin.ulos.foto-proses.destroy', [$ulos, $bukti]).'"', false)
            ->assertSee(route('admin.ulos.foto-proses.destroy', [$ulos, $lain]).'"', false);
    }

    public function test_verifier_uploads_photo(): void
    {
        Storage::fake('public');
        $ulos = Ulos::factory()->create();

        $this->actingAs(User::factory()->create(['role' => 'verifikator']))
            ->post(route('admin.ulos.foto-proses.store', $ulos), [
                'foto' => [UploadedFile::fake()->image('tenun.jpg')],
                'tahap' => 'di_alat_tenun',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, $ulos->fotoProses()->count());
    }

    public function test_photo_of_another_ulos_cannot_be_deleted_through_this_ulos(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('foto-proses/a.jpg', 'isi');
        $pemilik = Ulos::factory()->create();
        $foto = $pemilik->fotoProses()->create(['file_path' => 'foto-proses/a.jpg', 'tahap' => 'selesai']);
        $lain = Ulos::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.ulos.foto-proses.destroy', [$lain, $foto]))
            ->assertNotFound();

        $this->assertModelExists($foto);
        Storage::disk('public')->assertExists('foto-proses/a.jpg');
    }

    public function test_show_page_lists_the_photos(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('foto-proses/a.jpg', 'isi');
        $ulos = Ulos::factory()->create();
        $ulos->fotoProses()->create(['file_path' => 'foto-proses/a.jpg', 'tahap' => 'selesai', 'keterangan' => 'Siap dipakai']);

        $this->actingAs($this->admin())
            ->get(route('admin.ulos.show', $ulos))
            ->assertOk()
            ->assertSee('storage/foto-proses/a.jpg')
            ->assertSee('Siap dipakai');
    }
}
