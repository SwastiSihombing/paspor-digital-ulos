<?php

namespace Database\Factories;

use App\Models\JenisUlos;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JenisUlos>
 */
class JenisUlosFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => 'Jenis Uji '.fake()->unique()->numberBetween(1, 100000),
            'makna' => 'Makna untuk pengujian.',
        ];
    }
}
