<?php

namespace Database\Factories;

use App\Models\BookingKunjungan;
use App\Models\Penenun;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookingKunjungan>
 */
class BookingKunjunganFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'penenun_id' => Penenun::factory()->terverifikasi()->state(['terima_kunjungan' => true]),
            'nama_pengunjung' => fake()->name(),
            'no_whatsapp' => '62'.fake()->numerify('##########'),
            'tanggal_kunjungan' => fake()->dateTimeBetween('+1 day', '+1 month')->format('Y-m-d'),
            'jumlah_orang' => fake()->numberBetween(1, 10),
            'jenis_kegiatan' => fake()->randomElement(array_keys(BookingKunjungan::DAFTAR_KEGIATAN)),
            'status' => 'menunggu',
        ];
    }

    public function status(string $status): static
    {
        return $this->state(['status' => $status]);
    }
}
