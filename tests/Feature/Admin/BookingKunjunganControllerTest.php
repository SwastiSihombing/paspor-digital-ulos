<?php

namespace Tests\Feature\Admin;

use App\Models\BookingKunjungan;
use App\Models\Penenun;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class BookingKunjunganControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    #[TestWith(['konfirmasi', 'menunggu', 'dikonfirmasi'])]
    #[TestWith(['batalkan', 'menunggu', 'dibatalkan'])]
    #[TestWith(['selesai', 'dikonfirmasi', 'selesai'])]
    #[TestWith(['batalkan', 'dikonfirmasi', 'dibatalkan'])]
    public function test_valid_transition_is_applied(string $aksi, string $asal, string $tujuan): void
    {
        $booking = BookingKunjungan::factory()->status($asal)->create();

        $this->actingAs($this->admin())
            ->patch(route("admin.booking.{$aksi}", $booking))
            ->assertSessionHas('sukses');

        $this->assertSame($tujuan, $booking->refresh()->status);
    }

    #[TestWith(['selesai', 'menunggu'])]
    #[TestWith(['konfirmasi', 'dikonfirmasi'])]
    #[TestWith(['konfirmasi', 'selesai'])]
    #[TestWith(['batalkan', 'selesai'])]
    #[TestWith(['konfirmasi', 'dibatalkan'])]
    #[TestWith(['selesai', 'dibatalkan'])]
    public function test_invalid_transition_is_rejected(string $aksi, string $asal): void
    {
        $booking = BookingKunjungan::factory()->status($asal)->create();

        $this->actingAs($this->admin())
            ->patch(route("admin.booking.{$aksi}", $booking))
            ->assertSessionHas('gagal');

        $this->assertSame($asal, $booking->refresh()->status);
    }

    public function test_past_booking_cannot_be_confirmed(): void
    {
        $this->travelTo('2026-12-07 10:00:00');
        $booking = BookingKunjungan::factory()->create(['tanggal_kunjungan' => '2026-12-06']);

        $this->actingAs($this->admin())
            ->patch(route('admin.booking.konfirmasi', $booking))
            ->assertSessionHas('gagal', 'Booking yang tanggal kunjungannya sudah lewat tidak bisa dikonfirmasi.');

        $this->assertSame('menunggu', $booking->refresh()->status);
    }

    public function test_booking_for_today_can_still_be_confirmed(): void
    {
        $this->travelTo('2026-12-07 23:30:00');
        $booking = BookingKunjungan::factory()->create(['tanggal_kunjungan' => '2026-12-07']);

        $this->actingAs($this->admin())->patch(route('admin.booking.konfirmasi', $booking));

        $this->assertSame('dikonfirmasi', $booking->refresh()->status);
    }

    #[TestWith(['batalkan', 'menunggu', 'dibatalkan'])]
    #[TestWith(['selesai', 'dikonfirmasi', 'selesai'])]
    #[TestWith(['batalkan', 'dikonfirmasi', 'dibatalkan'])]
    public function test_past_booking_can_still_be_finished_or_cancelled(string $aksi, string $asal, string $tujuan): void
    {
        $this->travelTo('2026-12-07 10:00:00');
        $booking = BookingKunjungan::factory()->status($asal)->create(['tanggal_kunjungan' => '2026-11-30']);

        $this->actingAs($this->admin())
            ->patch(route("admin.booking.{$aksi}", $booking))
            ->assertSessionHas('sukses');

        $this->assertSame($tujuan, $booking->refresh()->status);
    }

    public function test_past_waiting_booking_shows_red_mark_without_confirm_button(): void
    {
        $this->travelTo('2026-12-07 10:00:00');
        $booking = BookingKunjungan::factory()->create(['tanggal_kunjungan' => '2026-12-01']);

        $this->actingAs($this->admin())
            ->get(route('admin.booking.index'))
            ->assertSee('Tanggal sudah lewat, tidak bisa dikonfirmasi')
            ->assertDontSee(route('admin.booking.konfirmasi', $booking))
            ->assertSee(route('admin.booking.batalkan', $booking));
    }

    public function test_rejection_message_names_both_statuses(): void
    {
        $booking = BookingKunjungan::factory()->status('selesai')->create();

        $this->actingAs($this->admin())
            ->patch(route('admin.booking.batalkan', $booking))
            ->assertSessionHas('gagal', 'Booking berstatus selesai tidak bisa diubah menjadi dibatalkan.');
    }

    public function test_index_puts_nearest_upcoming_first_then_most_recent_past(): void
    {
        $this->travelTo('2026-12-07 10:00:00');
        $lusa = BookingKunjungan::factory()->create(['tanggal_kunjungan' => '2026-12-09']);
        $bulanDepan = BookingKunjungan::factory()->create(['tanggal_kunjungan' => '2027-01-07']);
        $hariIni = BookingKunjungan::factory()->create(['tanggal_kunjungan' => '2026-12-07']);
        $kemarin = BookingKunjungan::factory()->create(['tanggal_kunjungan' => '2026-12-06']);
        $bulanLalu = BookingKunjungan::factory()->create(['tanggal_kunjungan' => '2026-11-07']);

        $response = $this->actingAs($this->admin())->get(route('admin.booking.index'));

        $response->assertOk();
        $this->assertSame(
            [$hariIni->id, $lusa->id, $bulanDepan->id, $kemarin->id, $bulanLalu->id],
            $response->viewData('daftarBooking')->pluck('id')->all(),
        );
    }

    public function test_index_filters_by_status_and_penenun(): void
    {
        $penenun = Penenun::factory()->terverifikasi()->create();
        $cocok = BookingKunjungan::factory()->for($penenun)->create();
        BookingKunjungan::factory()->for($penenun)->status('selesai')->create();
        BookingKunjungan::factory()->create();

        $response = $this->actingAs($this->admin())
            ->get(route('admin.booking.index', ['status' => 'menunggu', 'penenun' => $penenun->id]));

        $this->assertSame([$cocok->id], $response->viewData('daftarBooking')->pluck('id')->all());
    }

    public function test_index_is_paginated_by_ten(): void
    {
        BookingKunjungan::factory()->count(11)->create();

        $response = $this->actingAs($this->admin())->get(route('admin.booking.index'));

        $this->assertCount(10, $response->viewData('daftarBooking'));
    }

    public function test_index_only_shows_buttons_allowed_for_each_status(): void
    {
        $menunggu = BookingKunjungan::factory()->create();
        $selesai = BookingKunjungan::factory()->status('selesai')->create();

        $this->actingAs($this->admin())
            ->get(route('admin.booking.index'))
            ->assertOk()
            ->assertSee(route('admin.booking.konfirmasi', $menunggu))
            ->assertDontSee(route('admin.booking.selesai', $menunggu))
            ->assertDontSee(route('admin.booking.batalkan', $selesai));
    }

    public function test_whatsapp_link_contains_visitor_number_penenun_and_date(): void
    {
        $booking = BookingKunjungan::factory()
            ->for(Penenun::factory()->terverifikasi()->state(['nama' => 'Ibu Penenun']))
            ->create([
                'nama_pengunjung' => 'Budi',
                'no_whatsapp' => '6281234567890',
                'tanggal_kunjungan' => '2026-12-20',
            ]);

        $tautan = $booking->tautanWhatsapp();

        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $tautan);
        $pesan = rawurldecode(substr($tautan, strpos($tautan, '=') + 1));
        $this->assertStringContainsString('Halo Budi', $pesan);
        $this->assertStringContainsString('Ibu Penenun', $pesan);
        $this->assertStringContainsString('20 Desember 2026', $pesan);

        $this->actingAs($this->admin())
            ->get(route('admin.booking.index'))
            ->assertSee(e($tautan), false);
    }

    public function test_whatsapp_number_starting_with_zero_is_converted_to_62(): void
    {
        $booking = BookingKunjungan::factory()->create(['no_whatsapp' => '0812-3456-7890']);

        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $booking->tautanWhatsapp());
    }

    public function test_guest_cannot_change_booking_status(): void
    {
        $booking = BookingKunjungan::factory()->create();

        $this->patch(route('admin.booking.konfirmasi', $booking))->assertRedirect(route('login'));

        $this->assertSame('menunggu', $booking->refresh()->status);
    }
}
