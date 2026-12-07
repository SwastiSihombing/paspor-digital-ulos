<?php

namespace Tests\Feature\Admin;

use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use App\Models\User;
use App\Services\QrCodeService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class UlosControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * @param  array<string, mixed>  $ubahan
     * @return array<string, mixed>
     */
    private function dataUlos(array $ubahan = []): array
    {
        return [
            'penenun_id' => Penenun::factory()->terverifikasi()->create()->id,
            'jenis_ulos_id' => JenisUlos::factory()->create()->id,
            'bahan' => 'Benang katun',
            'ukuran' => '200 x 70 cm',
            'warna' => 'Merah marun',
            'lama_pengerjaan_hari' => '21',
            'tanggal_selesai' => '2026-10-05',
            'harga' => '850000',
            ...$ubahan,
        ];
    }

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    /**
     * Draft milik penenun terverifikasi dan sudah punya foto tahap di alat tenun.
     */
    private function ulosSiapTerbit(): Ulos
    {
        $ulos = Ulos::factory()->for(Penenun::factory()->terverifikasi())->create();
        $ulos->fotoProses()->create(['file_path' => 'foto-proses/alat.jpg', 'tahap' => 'di_alat_tenun']);

        return $ulos;
    }

    // ---- Kode paspor ----

    public function test_admin_creates_draft_ulos_with_generated_passport_code(): void
    {
        $this->travelTo('2026-12-07 10:00:00');

        $response = $this->actingAs($this->admin())->post(route('admin.ulos.store'), $this->dataUlos());

        $ulos = Ulos::sole();
        $response->assertRedirect(route('admin.ulos.show', $ulos))
            ->assertSessionHas('sukses', 'Ulos berhasil ditambahkan dengan kode paspor PDU-2026-0001.');
        $this->assertSame('PDU-2026-0001', $ulos->kode_paspor);
        $this->assertSame('draft', $ulos->status_paspor);
        $this->assertSame(850000, $ulos->harga);
        $this->assertSame('2026-10-05', $ulos->tanggal_selesai->toDateString());
    }

    public function test_consecutive_saves_get_unique_sequential_codes(): void
    {
        $this->travelTo('2026-12-07 10:00:00');
        $admin = $this->admin();

        foreach (range(1, 3) as $urutan) {
            $this->actingAs($admin)->post(route('admin.ulos.store'), $this->dataUlos());
        }

        $this->assertSame(
            ['PDU-2026-0001', 'PDU-2026-0002', 'PDU-2026-0003'],
            Ulos::orderBy('id')->pluck('kode_paspor')->all(),
        );
    }

    public function test_passport_code_continues_from_the_highest_number_of_the_year(): void
    {
        $this->travelTo('2026-12-07 10:00:00');
        Ulos::factory()->create(['kode_paspor' => 'PDU-2026-0009']);
        Ulos::factory()->create(['kode_paspor' => 'PDU-2026-0010']);
        Ulos::factory()->create(['kode_paspor' => 'PDU-2025-0500']);

        $this->assertSame('PDU-2026-0011', Ulos::buatDenganKodeOtomatis($this->dataUlos())->kode_paspor);
    }

    public function test_numbering_restarts_in_a_new_year(): void
    {
        $this->travelTo('2027-01-01 08:00:00');
        Ulos::factory()->create(['kode_paspor' => 'PDU-2026-0042']);

        $this->assertSame('PDU-2027-0001', Ulos::buatDenganKodeOtomatis($this->dataUlos())->kode_paspor);
    }

    public function test_passport_code_beyond_four_digits_keeps_counting(): void
    {
        $this->travelTo('2026-12-07 10:00:00');
        Ulos::factory()->create(['kode_paspor' => 'PDU-2026-9999']);
        Ulos::factory()->create(['kode_paspor' => 'PDU-2026-10000']);

        $this->assertSame('PDU-2026-10001', Ulos::buatDenganKodeOtomatis($this->dataUlos())->kode_paspor);
    }

    public function test_code_and_status_sent_through_the_form_are_ignored(): void
    {
        $ulos = Ulos::factory()->create(['kode_paspor' => 'PDU-2026-0001']);
        $this->actingAs($this->admin());

        $this->post(route('admin.ulos.store'), $this->dataUlos([
            'kode_paspor' => 'PALSU-1',
            'status_paspor' => 'terverifikasi',
        ]));
        $this->put(route('admin.ulos.update', $ulos), $this->dataUlos([
            'kode_paspor' => 'PALSU-2',
            'status_paspor' => 'terverifikasi',
        ]));

        $baru = Ulos::latest('id')->first();
        $this->assertStringStartsWith('PDU-', $baru->kode_paspor);
        $this->assertSame('draft', $baru->status_paspor);
        $this->assertSame('PDU-2026-0001', $ulos->refresh()->kode_paspor);
        $this->assertSame('draft', $ulos->status_paspor);
    }

    // ---- Validasi form ----

    public function test_empty_payload_is_rejected_with_indonesian_messages(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.ulos.store'), [])
            ->assertSessionHasErrors([
                'penenun_id' => 'Isian penenun wajib diisi.',
                'jenis_ulos_id' => 'Isian jenis ulos wajib diisi.',
            ]);

        $this->assertDatabaseCount('ulos', 0);
    }

    #[TestWith(['lama_pengerjaan_hari', '0', 'Isian lama pengerjaan minimal 1.'])]
    #[TestWith(['harga', '-5', 'Isian harga minimal 0.'])]
    #[TestWith(['harga', '12.5', 'Isian harga harus berupa bilangan bulat.'])]
    #[TestWith(['tanggal_selesai', '2999-01-01', 'Tanggal selesai tidak boleh melewati hari ini.'])]
    public function test_invalid_number_or_date_is_rejected(string $kolom, string $nilai, string $pesan): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.ulos.store'), $this->dataUlos([$kolom => $nilai]))
            ->assertSessionHasErrors([$kolom => $pesan]);

        $this->assertDatabaseCount('ulos', 0);
    }

    #[TestWith(['menunggu'])]
    #[TestWith(['ditolak'])]
    public function test_unverified_penenun_cannot_be_chosen(string $status): void
    {
        $penenun = Penenun::factory()->create(['status_verifikasi' => $status]);

        $this->actingAs($this->admin())
            ->post(route('admin.ulos.store'), $this->dataUlos(['penenun_id' => $penenun->id]))
            ->assertSessionHasErrors(['penenun_id' => 'Pilih penenun yang sudah terverifikasi.']);

        $this->assertDatabaseCount('ulos', 0);
    }

    public function test_create_form_lists_only_verified_penenun(): void
    {
        Penenun::factory()->terverifikasi()->create(['nama' => 'Sudah Diverifikasi']);
        Penenun::factory()->create(['nama' => 'Masih Menunggu']);
        Penenun::factory()->create(['nama' => 'Sudah Ditolak', 'status_verifikasi' => 'ditolak']);

        $this->actingAs($this->admin())
            ->get(route('admin.ulos.create'))
            ->assertOk()
            ->assertSee('Sudah Diverifikasi')
            ->assertDontSee('Masih Menunggu')
            ->assertDontSee('Sudah Ditolak');
    }

    public function test_edit_keeps_current_penenun_even_if_no_longer_verified(): void
    {
        $penenun = Penenun::factory()->create(['nama' => 'Kembali Menunggu']);
        $ulos = Ulos::factory()->for($penenun)->create();
        $this->actingAs($this->admin());

        $this->get(route('admin.ulos.edit', $ulos))->assertOk()->assertSee('Kembali Menunggu (menunggu)');

        $this->put(route('admin.ulos.update', $ulos), $this->dataUlos(['penenun_id' => $penenun->id, 'warna' => 'Biru tua']))
            ->assertSessionHasNoErrors();
        $this->assertSame('Biru tua', $ulos->refresh()->warna);
    }

    public function test_admin_updates_draft_ulos(): void
    {
        $ulos = Ulos::factory()->create();

        $this->actingAs($this->admin())
            ->put(route('admin.ulos.update', $ulos), $this->dataUlos(['warna' => 'Biru tua', 'harga' => '']))
            ->assertRedirect(route('admin.ulos.show', $ulos));

        $ulos->refresh();
        $this->assertSame('Biru tua', $ulos->warna);
        $this->assertNull($ulos->harga);
        $this->assertSame('draft', $ulos->status_paspor);
    }

    // ---- Data terkunci setelah terbit ----

    #[TestWith(['terverifikasi'])]
    #[TestWith(['dicabut'])]
    public function test_only_price_can_change_after_publishing(string $status): void
    {
        $ulos = Ulos::factory()->create(['status_paspor' => $status, 'warna' => 'Merah', 'harga' => 500000]);

        $this->actingAs($this->admin())
            ->put(route('admin.ulos.update', $ulos), ['harga' => '750000'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.ulos.show', $ulos));

        $ulos->refresh();
        $this->assertSame(750000, $ulos->harga);
        $this->assertSame('Merah', $ulos->warna);
    }

    #[TestWith(['penenun_id'])]
    #[TestWith(['jenis_ulos_id'])]
    #[TestWith(['bahan'])]
    #[TestWith(['ukuran'])]
    #[TestWith(['warna'])]
    #[TestWith(['lama_pengerjaan_hari'])]
    #[TestWith(['tanggal_selesai'])]
    public function test_locked_field_is_rejected_after_publishing(string $kolom): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create(['harga' => 500000]);
        $sebelum = $ulos->only(Ulos::KOLOM_TERKUNCI);
        $nilaiBaru = $this->dataUlos()[$kolom];

        $this->actingAs($this->admin())
            ->put(route('admin.ulos.update', $ulos), [$kolom => $nilaiBaru, 'harga' => '900000'])
            ->assertSessionHasErrors($kolom);

        $ulos->refresh();
        $this->assertSame($sebelum, $ulos->only(Ulos::KOLOM_TERKUNCI));
        $this->assertSame(500000, $ulos->harga);
    }

    public function test_empty_locked_field_does_not_erase_data(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create(['warna' => 'Merah', 'bahan' => 'Katun']);

        $this->actingAs($this->admin())
            ->put(route('admin.ulos.update', $ulos), ['warna' => '', 'bahan' => '', 'harga' => '100000'])
            ->assertSessionHasNoErrors();

        $ulos->refresh();
        $this->assertSame('Merah', $ulos->warna);
        $this->assertSame('Katun', $ulos->bahan);
        $this->assertSame(100000, $ulos->harga);
    }

    public function test_edit_form_disables_locked_fields_after_publishing(): void
    {
        $terbit = Ulos::factory()->terverifikasi()->create();
        $draft = Ulos::factory()->create();
        $this->actingAs($this->admin());

        $respons = $this->get(route('admin.ulos.edit', $terbit))->assertOk()->assertSee('data asal-usul ulos terkunci');
        // Atribut disabled sungguhan, bukan kelas Tailwind "disabled:...".
        foreach (Ulos::KOLOM_TERKUNCI as $kolom) {
            $this->assertMatchesRegularExpression('/<(input|select)[^>]*name="'.$kolom.'"[^>]*\sdisabled="disabled"/s', $respons->getContent());
        }
        $this->assertDoesNotMatchRegularExpression('/<input[^>]*name="harga"[^>]*\sdisabled="disabled"/s', $respons->getContent());

        $this->get(route('admin.ulos.edit', $draft))->assertOk()->assertDontSee('disabled="disabled"', false);
    }

    // ---- Hak akses verifikator ----

    #[TestWith(['admin.ulos.terbitkan'])]
    #[TestWith(['admin.ulos.cabut'])]
    public function test_verifier_cannot_publish_or_revoke(string $rute): void
    {
        $ulos = $this->ulosSiapTerbit();
        if ($rute === 'admin.ulos.cabut') {
            $ulos->update(['status_paspor' => 'terverifikasi']);
        }
        $statusAwal = $ulos->status_paspor;

        $this->actingAs(User::factory()->create(['role' => 'verifikator']))
            ->patch(route($rute, $ulos))
            ->assertForbidden();

        $this->assertSame($statusAwal, $ulos->refresh()->status_paspor);
    }

    public function test_verifier_does_not_see_publish_or_revoke_buttons(): void
    {
        $draft = $this->ulosSiapTerbit();
        $terbit = Ulos::factory()->terverifikasi()->create();
        $this->actingAs(User::factory()->create(['role' => 'verifikator']));

        $this->get(route('admin.ulos.show', $draft))->assertOk()
            ->assertDontSee('Terbitkan Paspor')
            ->assertSee('Minta admin untuk menerbitkannya.');
        $this->get(route('admin.ulos.show', $terbit))->assertOk()
            ->assertDontSee('Cabut Paspor');
    }

    public function test_verifier_creates_and_edits_draft_ulos(): void
    {
        $verifikator = User::factory()->create(['role' => 'verifikator']);

        $this->actingAs($verifikator)->post(route('admin.ulos.store'), $this->dataUlos())->assertSessionHasNoErrors();
        $ulos = Ulos::sole();

        $this->actingAs($verifikator)
            ->put(route('admin.ulos.update', $ulos), $this->dataUlos(['warna' => 'Hijau']))
            ->assertSessionHasNoErrors();

        $this->assertSame('Hijau', $ulos->refresh()->warna);
        $this->assertSame('draft', $ulos->status_paspor);
    }

    public function test_show_warns_when_published_passport_is_under_review(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->for(Penenun::factory())->create();

        $this->actingAs($this->admin())
            ->get(route('admin.ulos.show', $ulos))
            ->assertOk()
            ->assertSee('Dalam peninjauan ulang');
    }

    // ---- Status paspor ----

    public function test_publishing_fails_without_verified_penenun(): void
    {
        $ulos = Ulos::factory()->for(Penenun::factory())->create();
        $ulos->fotoProses()->create(['file_path' => 'foto-proses/alat.jpg', 'tahap' => 'di_alat_tenun']);

        $this->actingAs($this->admin())
            ->patch(route('admin.ulos.terbitkan', $ulos))
            ->assertSessionHas('gagal', 'Paspor belum bisa diterbitkan: Penenun belum terverifikasi.');

        $this->assertSame('draft', $ulos->refresh()->status_paspor);
    }

    public function test_publishing_fails_without_a_loom_photo(): void
    {
        $ulos = Ulos::factory()->for(Penenun::factory()->terverifikasi())->create();
        // Foto tahap selesai saja belum cukup.
        $ulos->fotoProses()->create(['file_path' => 'foto-proses/jadi.jpg', 'tahap' => 'selesai']);

        $this->actingAs($this->admin())
            ->patch(route('admin.ulos.terbitkan', $ulos))
            ->assertSessionHas('gagal', 'Paspor belum bisa diterbitkan: Belum ada foto proses tahap "Di alat tenun".');

        $this->assertSame('draft', $ulos->refresh()->status_paspor);
    }

    public function test_publishing_message_lists_every_missing_requirement(): void
    {
        $ulos = Ulos::factory()->create();

        $this->actingAs($this->admin())
            ->patch(route('admin.ulos.terbitkan', $ulos))
            ->assertSessionHas('gagal', 'Paspor belum bisa diterbitkan: Penenun belum terverifikasi. Belum ada foto proses tahap "Di alat tenun".');
    }

    public function test_publishing_succeeds_when_requirements_are_met(): void
    {
        $ulos = $this->ulosSiapTerbit();

        $this->actingAs($this->admin())
            ->patch(route('admin.ulos.terbitkan', $ulos))
            ->assertSessionHas('sukses');

        $this->assertSame('terverifikasi', $ulos->refresh()->status_paspor);
    }

    public function test_published_passport_is_revoked(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create();

        $this->actingAs($this->admin())
            ->patch(route('admin.ulos.cabut', $ulos))
            ->assertSessionHas('sukses', 'Paspor berhasil dicabut.');

        $this->assertSame('dicabut', $ulos->refresh()->status_paspor);
    }

    #[TestWith(['terverifikasi'])]
    #[TestWith(['dicabut'])]
    public function test_only_draft_can_be_published(string $status): void
    {
        $ulos = $this->ulosSiapTerbit();
        $ulos->update(['status_paspor' => $status]);

        $this->actingAs($this->admin())
            ->patch(route('admin.ulos.terbitkan', $ulos))
            ->assertSessionHas('gagal', 'Hanya paspor berstatus draft yang bisa diterbitkan.');

        $this->assertSame($status, $ulos->refresh()->status_paspor);
    }

    #[TestWith(['draft'])]
    #[TestWith(['dicabut'])]
    public function test_only_published_passport_can_be_revoked(string $status): void
    {
        $ulos = Ulos::factory()->create(['status_paspor' => $status]);

        $this->actingAs($this->admin())
            ->patch(route('admin.ulos.cabut', $ulos))
            ->assertSessionHas('gagal', 'Hanya paspor yang sudah terbit yang bisa dicabut.');

        $this->assertSame($status, $ulos->refresh()->status_paspor);
    }

    // ---- QR code ----

    public function test_qr_of_published_passport_is_downloaded_as_svg_pointing_to_public_page(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create(['kode_paspor' => 'PDU-2026-0001']);

        $response = $this->actingAs($this->admin())->get(route('admin.ulos.qr', $ulos));

        $response->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml')
            ->assertHeader('Content-Disposition', 'attachment; filename="qr-PDU-2026-0001.svg"');
        $this->assertStringStartsWith('<svg', $response->getContent());
        $this->assertSame(url('/ulos/PDU-2026-0001'), route('paspor.show', $ulos));
    }

    public function test_qr_encodes_public_url_marked_as_qr_scan(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create(['kode_paspor' => 'PDU-2026-0001']);
        $this->mock(QrCodeService::class)
            ->shouldReceive('svg')
            ->once()
            ->with(url('/ulos/PDU-2026-0001?src=qr'), 600)
            ->andReturn('<svg></svg>');

        $this->actingAs($this->admin())->get(route('admin.ulos.qr', $ulos))->assertOk();
    }

    #[TestWith(['draft'])]
    #[TestWith(['dicabut'])]
    public function test_qr_and_label_are_unavailable_unless_published(string $status): void
    {
        $ulos = Ulos::factory()->create(['status_paspor' => $status]);
        $this->actingAs($this->admin());

        foreach (['admin.ulos.qr', 'admin.ulos.label'] as $rute) {
            $response = $this->get(route($rute, $ulos));

            $response->assertRedirect(route('admin.ulos.show', $ulos))
                ->assertSessionHas('gagal', 'QR code hanya tersedia untuk paspor yang sudah terbit dan tidak dicabut.');
            $this->assertStringNotContainsString('<svg', $response->getContent());
        }
    }

    public function test_label_contains_qr_code_penenun_and_type(): void
    {
        $ulos = Ulos::factory()->terverifikasi()
            ->for(Penenun::factory()->terverifikasi()->state(['nama' => 'Ibu Penenun']))
            ->for(JenisUlos::factory()->state(['nama' => 'Ragi Hotang']))
            ->create(['kode_paspor' => 'PDU-2026-0001']);

        $this->actingAs($this->admin())
            ->get(route('admin.ulos.label', $ulos))
            ->assertOk()
            ->assertSee('<svg', false)
            ->assertSee('PDU-2026-0001')
            ->assertSee('Ibu Penenun')
            ->assertSee('Ragi Hotang')
            ->assertSee('@media print', false);
    }

    public function test_show_of_published_passport_has_qr_and_actions(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.ulos.show', $ulos))
            ->assertOk()
            ->assertSee('<svg', false)
            ->assertSee(route('admin.ulos.qr', $ulos))
            ->assertSee(route('admin.ulos.label', $ulos))
            ->assertSee('Cabut Paspor')
            ->assertDontSee('Terbitkan Paspor');
    }

    public function test_show_of_draft_lists_missing_requirements_without_qr(): void
    {
        $ulos = Ulos::factory()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.ulos.show', $ulos))
            ->assertOk()
            ->assertSee('Terbitkan Paspor')
            ->assertSee('Penenun belum terverifikasi.')
            ->assertSee('Belum ada foto proses tahap')
            ->assertSee('QR code tersedia setelah paspor diterbitkan.')
            ->assertDontSee(route('admin.ulos.qr', $ulos));
    }

    public function test_show_counts_scans(): void
    {
        $ulos = Ulos::factory()->terverifikasi()->create();
        $ulos->logScan()->createMany([
            ['ip_hash' => str_repeat('a', 64)],
            ['ip_hash' => str_repeat('b', 64)],
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.ulos.show', $ulos))
            ->assertOk()
            ->assertSee('2 kali');
    }

    // ---- Hapus ----

    public function test_admin_deletes_draft_together_with_its_process_photos(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('foto-proses/a.jpg', 'isi');
        $ulos = Ulos::factory()->create();
        $ulos->fotoProses()->create(['file_path' => 'foto-proses/a.jpg', 'tahap' => 'selesai']);

        $this->actingAs($this->admin())
            ->delete(route('admin.ulos.destroy', $ulos))
            ->assertRedirect(route('admin.ulos.index'));

        $this->assertModelMissing($ulos);
        $this->assertDatabaseCount('foto_proses', 0);
        Storage::disk('public')->assertMissing('foto-proses/a.jpg');
    }

    #[TestWith(['terverifikasi'])]
    #[TestWith(['dicabut'])]
    public function test_published_passport_cannot_be_deleted(string $status): void
    {
        $ulos = Ulos::factory()->create(['status_paspor' => $status]);

        $this->actingAs($this->admin())
            ->from(route('admin.ulos.show', $ulos))
            ->delete(route('admin.ulos.destroy', $ulos))
            ->assertRedirect(route('admin.ulos.show', $ulos))
            ->assertSessionHas('gagal');

        $this->assertModelExists($ulos);
    }

    // ---- Daftar ----

    public function test_index_filters_by_code_status_and_penenun(): void
    {
        $penenun = Penenun::factory()->terverifikasi()->create();
        $cocok = Ulos::factory()->terverifikasi()->for($penenun)->create(['kode_paspor' => 'PDU-2026-0042']);
        Ulos::factory()->for($penenun)->create(['kode_paspor' => 'PDU-2026-1042']);
        Ulos::factory()->terverifikasi()->create(['kode_paspor' => 'PDU-2026-2042']);
        Ulos::factory()->terverifikasi()->for($penenun)->create(['kode_paspor' => 'PDU-2026-0099']);

        $response = $this->actingAs($this->admin())->get(route('admin.ulos.index', [
            'cari' => '042',
            'status' => 'terverifikasi',
            'penenun' => $penenun->id,
        ]));

        $response->assertOk();
        $this->assertSame([$cocok->id], $response->viewData('daftarUlos')->pluck('id')->all());
    }

    public function test_index_is_paginated_by_ten_and_keeps_the_filter(): void
    {
        Ulos::factory()->count(11)->create();

        $response = $this->actingAs($this->admin())
            ->get(route('admin.ulos.index', ['status' => 'draft']));

        $this->assertCount(10, $response->viewData('daftarUlos'));
        $response->assertSee('status=draft&amp;page=2', false);
    }

    public function test_unknown_penenun_filter_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.ulos.index', ['penenun' => 999]))
            ->assertSessionHasErrors('penenun');
    }

    public function test_forms_render(): void
    {
        $ulos = Ulos::factory()->create(['warna' => 'Warna Tersimpan']);
        $this->actingAs($this->admin());

        $this->get(route('admin.ulos.create'))->assertOk();
        $this->get(route('admin.ulos.edit', $ulos))->assertOk()->assertSee('Warna Tersimpan');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $ulos = Ulos::factory()->create();

        $this->get(route('admin.ulos.index'))->assertRedirect(route('login'));
        $this->get(route('admin.ulos.qr', $ulos))->assertRedirect(route('login'));
        $this->patch(route('admin.ulos.terbitkan', $ulos))->assertRedirect(route('login'));

        $this->assertSame('draft', $ulos->refresh()->status_paspor);
    }
}
