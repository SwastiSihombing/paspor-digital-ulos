<?php

namespace Database\Factories;

use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ulos>
 */
class UlosFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_paspor' => 'UJI-'.fake()->unique()->numerify('######'),
            'penenun_id' => Penenun::factory(),
            'jenis_ulos_id' => JenisUlos::factory(),
            'status_paspor' => 'draft',
        ];
    }

    public function terverifikasi(): static
    {
        return $this->state(['status_paspor' => 'terverifikasi']);
    }

    public function dicabut(): static
    {
        return $this->state(['status_paspor' => 'dicabut']);
    }
}
