<?php

namespace Database\Factories;

use App\Models\Penenun;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Penenun>
 */
class PenenunFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'desa' => 'Desa Uji',
            'kecamatan' => 'Pangururan',
            'kabupaten' => 'Samosir',
            'no_whatsapp' => '62'.fake()->numerify('##########'),
            'terima_kunjungan' => false,
            'status_verifikasi' => 'menunggu',
        ];
    }

    public function terverifikasi(): static
    {
        return $this->state(['status_verifikasi' => 'terverifikasi']);
    }
}
