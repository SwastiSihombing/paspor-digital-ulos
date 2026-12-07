<?php

namespace Tests\Feature\Admin;

use App\Models\Penenun;
use App\Models\Ulos;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PenenunControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * @param  array<string, mixed>  $ubahan
     * @return array<string, mixed>
     */
    private function dataPenenun(array $ubahan = []): array
    {
        return [
            'nama' => 'Penenun Uji',
            'desa' => 'Desa Uji',
            'kecamatan' => 'Simanindo',
            'kabupaten' => 'Samosir',
            'cerita' => 'Cerita uji.',
            'no_whatsapp' => '6281234567890',
            'terima_kunjungan' => '1',
            'hari_tersedia' => ['1'],
            ...$ubahan,
        ];
    }

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_creates_penenun_with_waiting_status(): void
    {
        $response = $this->actingAs($this->admin())
            ->post(route('admin.penenun.store'), $this->dataPenenun());

        $penenun = Penenun::sole();
        $response->assertRedirect(route('admin.penenun.show', $penenun))
            ->assertSessionHas('sukses', 'Data penenun berhasil ditambahkan.');
        $this->assertSame('Penenun Uji', $penenun->nama);
        $this->assertTrue($penenun->terima_kunjungan);
        $this->assertSame('menunggu', $penenun->status_verifikasi);
    }

    public function test_verification_fields_sent_through_the_form_are_ignored(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.penenun.store'), $this->dataPenenun([
            'status_verifikasi' => 'terverifikasi',
            'diverifikasi_oleh' => $admin->id,
            'tanggal_verifikasi' => '2020-01-01',
        ]));

        $penenun = Penenun::sole();
        $this->assertSame('menunggu', $penenun->status_verifikasi);
        $this->assertNull($penenun->diverifikasi_oleh);
        $this->assertNull($penenun->tanggal_verifikasi);
    }

    public function test_admin_updates_penenun_and_unchecked_visit_box_becomes_false(): void
    {
        $penenun = Penenun::factory()->create(['terima_kunjungan' => true]);
        $data = $this->dataPenenun(['nama' => 'Nama Baru']);
        unset($data['terima_kunjungan']);

        $this->actingAs($this->admin())
            ->put(route('admin.penenun.update', $penenun), $data)
            ->assertRedirect(route('admin.penenun.show', $penenun));

        $penenun->refresh();
        $this->assertSame('Nama Baru', $penenun->nama);
        $this->assertFalse($penenun->terima_kunjungan);
    }

    #[TestWith(['verifikasi', 'terverifikasi'])]
    #[TestWith(['tolak', 'ditolak'])]
    public function test_status_action_records_status_user_and_local_date(string $aksi, string $status): void
    {
        // 23.30 UTC sudah berganti hari di WIB.
        $this->travelTo(Carbon::parse('2026-03-10 23:30:00', 'UTC'));
        $admin = $this->admin();
        $penenun = Penenun::factory()->create();

        $this->actingAs($admin)
            ->patch(route("admin.penenun.{$aksi}", $penenun))
            ->assertSessionHas('sukses');

        $penenun->refresh();
        $this->assertSame($status, $penenun->status_verifikasi);
        $this->assertSame($admin->id, $penenun->diverifikasi_oleh);
        $this->assertSame('2026-03-11', $penenun->tanggal_verifikasi->toDateString());
    }

    public function test_guest_cannot_verify_penenun(): void
    {
        $penenun = Penenun::factory()->create();

        $this->patch(route('admin.penenun.verifikasi', $penenun))->assertRedirect(route('login'));

        $this->assertSame('menunggu', $penenun->refresh()->status_verifikasi);
    }

    public function test_empty_payload_is_rejected_with_indonesian_messages(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.penenun.store'), [])
            ->assertSessionHasErrors([
                'nama' => 'Isian nama wajib diisi.',
                'desa' => 'Isian desa wajib diisi.',
                'kecamatan' => 'Isian kecamatan wajib diisi.',
                'kabupaten' => 'Isian kabupaten wajib diisi.',
                'no_whatsapp' => 'Isian nomor WhatsApp wajib diisi.',
            ]);

        $this->assertDatabaseCount('penenun', 0);
    }

    #[TestWith(['081234567890'])]
    #[TestWith(['+6281234567890'])]
    #[TestWith(['62812-3456-789'])]
    #[TestWith(['62812abc4567'])]
    #[TestWith(['621234567'])]
    #[TestWith(['6212345678901234'])]
    public function test_invalid_whatsapp_number_is_rejected(string $nomor): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.penenun.store'), $this->dataPenenun(['no_whatsapp' => $nomor]))
            ->assertSessionHasErrors([
                'no_whatsapp' => 'Nomor WhatsApp hanya boleh angka, diawali 62, total 10 sampai 15 digit.',
            ]);

        $this->assertDatabaseCount('penenun', 0);
    }

    public function test_invalid_update_does_not_change_data(): void
    {
        $penenun = Penenun::factory()->create(['nama' => 'Nama Lama']);

        $this->actingAs($this->admin())
            ->put(route('admin.penenun.update', $penenun), $this->dataPenenun(['nama' => '']))
            ->assertSessionHasErrors('nama');

        $this->assertSame('Nama Lama', $penenun->refresh()->nama);
    }

    public function test_uploaded_photo_is_stored_in_penenun_folder(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post(route('admin.penenun.store'), $this->dataPenenun([
            'foto' => UploadedFile::fake()->image('wajah.jpg')->size(2048),
        ]));

        $foto = Penenun::sole()->foto;
        $this->assertStringStartsWith('penenun/', $foto);
        Storage::disk('public')->assertExists($foto);
    }

    #[TestWith(['besar.jpg', 2049, 'Ukuran foto maksimal 2048 kilobyte.'])]
    #[TestWith(['dokumen.pdf', 10, 'Isian foto harus berupa gambar.'])]
    public function test_invalid_photo_is_rejected(string $namaBerkas, int $kilobyte, string $pesan): void
    {
        Storage::fake('public');
        $berkas = str_ends_with($namaBerkas, '.jpg')
            ? UploadedFile::fake()->image($namaBerkas)->size($kilobyte)
            : UploadedFile::fake()->create($namaBerkas, $kilobyte, 'application/pdf');

        $this->actingAs($this->admin())
            ->post(route('admin.penenun.store'), $this->dataPenenun(['foto' => $berkas]))
            ->assertSessionHasErrors(['foto' => $pesan]);

        $this->assertDatabaseCount('penenun', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_new_photo_replaces_and_deletes_the_old_one(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('penenun/lama.jpg', 'isi');
        $penenun = Penenun::factory()->create(['foto' => 'penenun/lama.jpg']);

        $this->actingAs($this->admin())->put(route('admin.penenun.update', $penenun), $this->dataPenenun([
            'foto' => UploadedFile::fake()->image('baru.png'),
        ]));

        Storage::disk('public')->assertMissing('penenun/lama.jpg');
        Storage::disk('public')->assertExists($penenun->refresh()->foto);
    }

    public function test_update_without_a_new_photo_keeps_the_old_one(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('penenun/lama.jpg', 'isi');
        $penenun = Penenun::factory()->create(['foto' => 'penenun/lama.jpg']);

        $this->actingAs($this->admin())
            ->put(route('admin.penenun.update', $penenun), $this->dataPenenun(['foto' => null]))
            ->assertSessionHasNoErrors();

        $this->assertSame('penenun/lama.jpg', $penenun->refresh()->foto);
        Storage::disk('public')->assertExists('penenun/lama.jpg');
    }

    public function test_penenun_with_ulos_cannot_be_deleted(): void
    {
        $penenun = Penenun::factory()->create();
        Ulos::factory()->for($penenun)->create();

        $this->actingAs($this->admin())
            ->from(route('admin.penenun.show', $penenun))
            ->delete(route('admin.penenun.destroy', $penenun))
            ->assertRedirect(route('admin.penenun.show', $penenun))
            ->assertSessionHas('gagal', 'Penenun tidak bisa dihapus karena masih memiliki data ulos.');

        $this->assertModelExists($penenun);
    }

    public function test_penenun_without_ulos_is_deleted_with_its_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('penenun/lama.jpg', 'isi');
        $penenun = Penenun::factory()->create(['foto' => 'penenun/lama.jpg']);

        $this->actingAs($this->admin())
            ->delete(route('admin.penenun.destroy', $penenun))
            ->assertRedirect(route('admin.penenun.index'));

        $this->assertModelMissing($penenun);
        Storage::disk('public')->assertMissing('penenun/lama.jpg');
    }

    public function test_search_matches_name_or_village_within_the_selected_status(): void
    {
        $cocokNama = Penenun::factory()->terverifikasi()->create(['nama' => 'Tiurma']);
        $cocokDesa = Penenun::factory()->terverifikasi()->create(['desa' => 'Tiurma Jaya']);
        Penenun::factory()->create(['nama' => 'Tiurma Menunggu']);
        Penenun::factory()->terverifikasi()->create(['nama' => 'Lain']);

        $response = $this->actingAs($this->admin())
            ->get(route('admin.penenun.index', ['cari' => 'Tiurma', 'status' => 'terverifikasi']));

        $response->assertOk();
        $this->assertSame(
            [$cocokDesa->id, $cocokNama->id],
            $response->viewData('daftarPenenun')->pluck('id')->all(),
        );
    }

    public function test_percent_sign_in_search_is_not_a_wildcard(): void
    {
        Penenun::factory()->create();

        $response = $this->actingAs($this->admin())
            ->get(route('admin.penenun.index', ['cari' => '%']));

        $this->assertSame(0, $response->viewData('daftarPenenun')->total());
    }

    public function test_unknown_status_filter_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.penenun.index', ['status' => 'apa-saja']))
            ->assertSessionHasErrors('status');
    }

    public function test_index_is_paginated_by_ten_and_keeps_the_filter(): void
    {
        Penenun::factory()->count(11)->create();

        $response = $this->actingAs($this->admin())
            ->get(route('admin.penenun.index', ['status' => 'menunggu']));

        $this->assertCount(10, $response->viewData('daftarPenenun'));
        $response->assertSee('status=menunggu&amp;page=2', false)
            ->assertSee('Menampilkan');
    }

    public function test_show_lists_only_the_ulos_of_that_penenun(): void
    {
        $penenun = Penenun::factory()->create();
        Ulos::factory()->for($penenun)->create(['kode_paspor' => 'UJI-MILIK']);
        Ulos::factory()->create(['kode_paspor' => 'UJI-ORANG-LAIN']);

        $this->actingAs($this->admin())
            ->get(route('admin.penenun.show', $penenun))
            ->assertOk()
            ->assertSee('UJI-MILIK')
            ->assertDontSee('UJI-ORANG-LAIN');
    }

    public function test_create_and_edit_forms_render(): void
    {
        $penenun = Penenun::factory()->create(['nama' => 'Nama Tersimpan']);
        $this->actingAs($this->admin());

        $this->get(route('admin.penenun.create'))->assertOk();
        $this->get(route('admin.penenun.edit', $penenun))->assertOk()->assertSee('Nama Tersimpan');
    }

    /**
     * Penenun terverifikasi yang datanya sama dengan dataPenenun().
     */
    private function penenunTerverifikasi(User $verifikator): Penenun
    {
        $data = $this->dataPenenun();
        unset($data['terima_kunjungan']);

        return Penenun::factory()->create([
            ...$data,
            'terima_kunjungan' => true,
            'status_verifikasi' => 'terverifikasi',
            'diverifikasi_oleh' => $verifikator->id,
            'tanggal_verifikasi' => '2026-11-01',
        ]);
    }

    #[TestWith(['nama', 'Nama Lain'])]
    #[TestWith(['desa', 'Desa Lain'])]
    #[TestWith(['kecamatan', 'Pangururan'])]
    #[TestWith(['kabupaten', 'Toba'])]
    #[TestWith(['no_whatsapp', '6289999999999'])]
    public function test_changing_identity_of_verified_penenun_resets_verification(string $kolom, string $nilaiBaru): void
    {
        $admin = $this->admin();
        $penenun = $this->penenunTerverifikasi($admin);

        $this->actingAs($admin)
            ->put(route('admin.penenun.update', $penenun), $this->dataPenenun([$kolom => $nilaiBaru]))
            ->assertRedirect(route('admin.penenun.show', $penenun))
            ->assertSessionHas('sukses', 'Data penenun berhasil diperbarui. Karena data identitas berubah, status kembali menjadi menunggu dan penenun perlu diverifikasi ulang.');

        $penenun->refresh();
        $this->assertSame($nilaiBaru, $penenun->{$kolom});
        $this->assertSame('menunggu', $penenun->status_verifikasi);
        $this->assertNull($penenun->diverifikasi_oleh);
        $this->assertNull($penenun->tanggal_verifikasi);
    }

    /**
     * @param  array<string, mixed>  $ubahan
     */
    #[TestWith([['cerita' => 'Cerita baru.']])]
    #[TestWith([['hari_tersedia' => ['0']]])]
    #[TestWith([['terima_kunjungan' => '0']])]
    #[TestWith([[]])]
    public function test_changing_non_identity_fields_keeps_verification(array $ubahan): void
    {
        $admin = $this->admin();
        $penenun = $this->penenunTerverifikasi($admin);

        $this->actingAs($admin)
            ->put(route('admin.penenun.update', $penenun), $this->dataPenenun($ubahan))
            ->assertSessionHas('sukses', 'Data penenun berhasil diperbarui.');

        $penenun->refresh();
        $this->assertSame('terverifikasi', $penenun->status_verifikasi);
        $this->assertSame($admin->id, $penenun->diverifikasi_oleh);
        $this->assertSame('2026-11-01', $penenun->tanggal_verifikasi->toDateString());
    }

    public function test_new_photo_keeps_verification(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $penenun = $this->penenunTerverifikasi($admin);

        $this->actingAs($admin)->put(route('admin.penenun.update', $penenun), $this->dataPenenun([
            'foto' => UploadedFile::fake()->image('baru.jpg'),
        ]));

        $this->assertSame('terverifikasi', $penenun->refresh()->status_verifikasi);
    }

    public function test_identity_change_on_waiting_penenun_keeps_normal_message(): void
    {
        $penenun = Penenun::factory()->create();

        $this->actingAs($this->admin())
            ->put(route('admin.penenun.update', $penenun), $this->dataPenenun(['nama' => 'Nama Baru']))
            ->assertSessionHas('sukses', 'Data penenun berhasil diperbarui.');

        $this->assertSame('menunggu', $penenun->refresh()->status_verifikasi);
    }

    // ---- Checkbox hari tersedia ----

    public function test_checked_days_are_saved_as_sorted_json_array(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.penenun.store'), $this->dataPenenun(['hari_tersedia' => ['6', '0', '3']]))
            ->assertSessionHasNoErrors();

        $penenun = Penenun::sole();
        // Dibandingkan setelah di-decode: MySQL menyimpan JSON dengan spasi, SQLite tidak.
        $this->assertSame([0, 3, 6], json_decode($penenun->getRawOriginal('hari_tersedia'), true));
        $this->assertSame(['Rabu', 'Sabtu', 'Minggu'], $penenun->namaHariTersedia());
    }

    public function test_at_least_one_day_is_required_when_accepting_visits(): void
    {
        $data = $this->dataPenenun();
        unset($data['hari_tersedia']);

        $this->actingAs($this->admin())
            ->post(route('admin.penenun.store'), $data)
            ->assertSessionHasErrors(['hari_tersedia' => 'Pilih minimal satu hari kunjungan bila penenun menerima kunjungan.']);

        $this->assertDatabaseCount('penenun', 0);
    }

    public function test_days_are_optional_when_not_accepting_visits(): void
    {
        $data = $this->dataPenenun();
        unset($data['hari_tersedia'], $data['terima_kunjungan']);

        $this->actingAs($this->admin())
            ->post(route('admin.penenun.store'), $data)
            ->assertSessionHasNoErrors();

        $penenun = Penenun::sole();
        $this->assertFalse($penenun->terima_kunjungan);
        $this->assertNull($penenun->getRawOriginal('hari_tersedia'));
    }

    /**
     * @param  array<int, mixed>|string  $hari
     */
    #[TestWith([['7']])]
    #[TestWith([['-1']])]
    #[TestWith([['senin']])]
    #[TestWith([['1', '1']])]
    #[TestWith(['Senin, Rabu'])]
    public function test_unknown_day_values_are_rejected(array|string $hari): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.penenun.store'), $this->dataPenenun(['hari_tersedia' => $hari]))
            ->assertSessionHasErrors();

        $this->assertDatabaseCount('penenun', 0);
    }

    public function test_unchecking_all_days_on_update_clears_them(): void
    {
        $penenun = Penenun::factory()->create(['terima_kunjungan' => true, 'hari_tersedia' => [1, 3]]);
        $data = $this->dataPenenun();
        unset($data['hari_tersedia'], $data['terima_kunjungan']);

        $this->actingAs($this->admin())->put(route('admin.penenun.update', $penenun), $data)->assertSessionHasNoErrors();

        $this->assertSame([], $penenun->refresh()->hari_tersedia);
    }

    public function test_edit_form_shows_seven_day_checkboxes_with_saved_days_checked(): void
    {
        $penenun = Penenun::factory()->create(['terima_kunjungan' => true, 'hari_tersedia' => [3, 6]]);

        $html = $this->actingAs($this->admin())
            ->get(route('admin.penenun.edit', $penenun))
            ->assertOk()
            ->assertSeeInOrder(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'])
            ->getContent();

        $this->assertSame(7, substr_count($html, 'name="hari_tersedia[]"'));
        $this->assertMatchesRegularExpression('/name="hari_tersedia\[\]" value="3"[^>]*checked/s', $html);
        $this->assertMatchesRegularExpression('/name="hari_tersedia\[\]" value="6"[^>]*checked/s', $html);
        $this->assertDoesNotMatchRegularExpression('/name="hari_tersedia\[\]" value="1"[^>]*checked/s', $html);
    }

    public function test_html_in_the_name_is_escaped(): void
    {
        $penenun = Penenun::factory()->create(['nama' => '<script>alert(1)</script>']);

        $this->actingAs($this->admin())
            ->get(route('admin.penenun.show', $penenun))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
