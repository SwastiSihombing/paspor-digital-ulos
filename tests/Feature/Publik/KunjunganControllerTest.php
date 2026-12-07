<?php

namespace Tests\Feature\Publik;

use App\Models\BookingKunjungan;
use App\Models\Penenun;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class KunjunganControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Senin, 7 Desember 2026. Besok Selasa 8, Rabu 9, Sabtu 12.
        $this->travelTo('2026-12-07 10:00:00');
    }

    private function penenun(array $ubahan = []): Penenun
    {
        return Penenun::factory()->terverifikasi()->create([
            'nama' => 'Ibu Penenun',
            'terima_kunjungan' => true,
            'hari_tersedia' => 'Rabu, Sabtu',
            ...$ubahan,
        ]);
    }

    /**
     * @param  array<string, mixed>  $ubahan
     * @return array<string, mixed>
     */
    private function dataBooking(array $ubahan = []): array
    {
        return [
            'nama_pengunjung' => 'Budi Wisatawan',
            'no_whatsapp' => '0812-3456-7890',
            'tanggal_kunjungan' => '2026-12-09',
            'jumlah_orang' => '3',
            'jenis_kegiatan' => 'kelas_tenun',
            'catatan' => 'Datang pagi.',
            'situs_web' => '',
            ...$ubahan,
        ];
    }

    public function test_form_shows_available_days_and_date_limits(): void
    {
        $penenun = $this->penenun();

        $this->get(route('kunjungan.create', $penenun))
            ->assertOk()
            ->assertSeeInOrder(['Hari kunjungan tersedia', 'Rabu', 'Sabtu'])
            ->assertSee('min="2026-12-08"', false)
            ->assertSee('max="2027-03-07"', false)
            ->assertSee('name="situs_web"', false);
    }

    public function test_valid_booking_is_saved_as_waiting_and_shows_thank_you_page(): void
    {
        $penenun = $this->penenun();

        $respons = $this->post(route('kunjungan.store', $penenun), $this->dataBooking());

        $booking = BookingKunjungan::sole();
        $this->assertSame($penenun->id, $booking->penenun_id);
        $this->assertSame('6281234567890', $booking->no_whatsapp);
        $this->assertSame('2026-12-09', $booking->tanggal_kunjungan->toDateString());
        $this->assertSame(3, $booking->jumlah_orang);
        $this->assertSame('menunggu', $booking->status);

        $respons->assertRedirect();
        $this->get($respons->headers->get('Location'))
            ->assertOk()
            ->assertSee('Terima kasih, Budi Wisatawan!')
            ->assertSee('Rabu, 09 Desember 2026')
            ->assertSee('3 orang')
            ->assertSee('Kelas menenun')
            ->assertSee('akan menghubungi Anda lewat <strong>WhatsApp</strong>', false)
            ->assertSee('6281••••••890')
            ->assertDontSee('6281234567890');
    }

    public function test_thank_you_page_requires_a_valid_signature(): void
    {
        $booking = BookingKunjungan::factory()->create();

        $this->get(route('kunjungan.terima-kasih', $booking))->assertForbidden();
        $this->get(URL::temporarySignedRoute('kunjungan.terima-kasih', now()->addHour(), ['booking' => $booking]))->assertOk();
    }

    #[TestWith(['2026-12-07', 'Tanggal kunjungan paling cepat besok.'])]
    #[TestWith(['2026-12-01', 'Tanggal kunjungan paling cepat besok.'])]
    #[TestWith(['2027-03-10', 'Tanggal kunjungan paling lambat 07 Maret 2027 (3 bulan dari hari ini).'])]
    #[TestWith(['2026-12-08', 'Penenun hanya menerima kunjungan pada hari Rabu, Sabtu.'])]
    #[TestWith(['09-12-2026', 'Isian tanggal kunjungan harus berupa tanggal yang benar.'])]
    public function test_invalid_date_is_rejected(string $tanggal, string $pesan): void
    {
        $this->post(route('kunjungan.store', $this->penenun()), $this->dataBooking(['tanggal_kunjungan' => $tanggal]))
            ->assertSessionHasErrors(['tanggal_kunjungan' => $pesan]);

        $this->assertDatabaseCount('booking_kunjungan', 0);
    }

    #[TestWith(['0', 'Isian jumlah orang minimal 1.'])]
    #[TestWith(['5', 'Satu booking paling banyak untuk 4 orang.'])]
    public function test_group_size_must_be_between_one_and_four(string $jumlah, string $pesan): void
    {
        $this->post(route('kunjungan.store', $this->penenun()), $this->dataBooking(['jumlah_orang' => $jumlah]))
            ->assertSessionHasErrors(['jumlah_orang' => $pesan]);

        $this->assertDatabaseCount('booking_kunjungan', 0);
    }

    #[TestWith(['12345'])]
    #[TestWith(['nomor saya'])]
    #[TestWith(['+1 555 123 4567'])]
    public function test_invalid_whatsapp_number_is_rejected(string $nomor): void
    {
        $this->post(route('kunjungan.store', $this->penenun()), $this->dataBooking(['no_whatsapp' => $nomor]))
            ->assertSessionHasErrors(['no_whatsapp' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890 atau 6281234567890.']);
    }

    #[TestWith(['+62 812 3456 7890'])]
    #[TestWith(['(0812) 3456.7890'])]
    public function test_common_whatsapp_formats_are_accepted(string $nomor): void
    {
        $this->post(route('kunjungan.store', $this->penenun()), $this->dataBooking(['no_whatsapp' => $nomor]))
            ->assertSessionHasNoErrors();

        $this->assertSame('6281234567890', BookingKunjungan::sole()->no_whatsapp);
    }

    public function test_filled_honeypot_is_rejected(): void
    {
        $this->post(route('kunjungan.store', $this->penenun()), $this->dataBooking(['situs_web' => 'http://spam.test']))
            ->assertSessionHasErrors('situs_web');

        $this->assertDatabaseCount('booking_kunjungan', 0);
    }

    /**
     * @param  array<string, mixed>  $ubahan
     */
    #[TestWith([['terima_kunjungan' => false]])]
    #[TestWith([['status_verifikasi' => 'menunggu']])]
    #[TestWith([['hari_tersedia' => null]])]
    public function test_penenun_not_accepting_visits_has_no_booking_form(array $ubahan): void
    {
        $penenun = $this->penenun($ubahan);

        $this->get(route('kunjungan.create', $penenun))->assertNotFound();
        $this->post(route('kunjungan.store', $penenun), $this->dataBooking())->assertNotFound();

        $this->assertDatabaseCount('booking_kunjungan', 0);
    }

    public function test_booking_is_rate_limited_to_five_per_hour_per_ip(): void
    {
        $penenun = $this->penenun();

        foreach (range(1, 5) as $urutan) {
            $this->post(route('kunjungan.store', $penenun), $this->dataBooking())->assertRedirect();
        }

        $this->post(route('kunjungan.store', $penenun), $this->dataBooking())
            ->assertTooManyRequests()
            ->assertSee('Mohon tunggu sebentar');
        $this->assertDatabaseCount('booking_kunjungan', 5);

        // Satu jam kemudian bisa mengirim lagi.
        $this->travel(61)->minutes();
        $this->post(route('kunjungan.store', $penenun), $this->dataBooking())->assertRedirect();
    }

    public function test_status_and_penenun_cannot_be_injected(): void
    {
        $penenun = $this->penenun();
        $lain = $this->penenun(['nama' => 'Penenun Lain']);

        $this->post(route('kunjungan.store', $penenun), $this->dataBooking([
            'status' => 'dikonfirmasi',
            'penenun_id' => $lain->id,
        ]));

        $booking = BookingKunjungan::sole();
        $this->assertSame('menunggu', $booking->status);
        $this->assertSame($penenun->id, $booking->penenun_id);
    }
}
