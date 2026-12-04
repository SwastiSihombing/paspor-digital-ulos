<?php

namespace Database\Seeders;

use App\Models\JenisUlos;
use Illuminate\Database\Seeder;

class JenisUlosSeeder extends Seeder
{
    /**
     * Makna di bawah ini ringkasan umum dan belum diverifikasi dari jurnal.
     */
    public function run(): void
    {
        $daftarJenis = [
            [
                'nama' => 'Ragi Hotang',
                'makna' => 'Umumnya dimaknai sebagai ikatan yang kuat, seperti rotan (hotang).',
                'penggunaan_adat' => 'Sering diberikan kepada pengantin dalam upacara pernikahan adat.',
            ],
            [
                'nama' => 'Ragidup',
                'makna' => 'Umumnya dimaknai sebagai lambang kehidupan serta doa panjang umur.',
                'penggunaan_adat' => 'Digunakan dalam upacara adat yang dianggap penting.',
            ],
            [
                'nama' => 'Sibolang',
                'makna' => 'Umumnya dikaitkan dengan penghormatan, termasuk dalam suasana duka.',
                'penggunaan_adat' => 'Sering dijumpai dalam upacara adat kedukaan.',
            ],
            [
                'nama' => 'Sadum',
                'makna' => 'Umumnya dimaknai sebagai ungkapan sukacita, dengan warna yang cerah.',
                'penggunaan_adat' => 'Dipakai dalam acara bernuansa gembira atau sebagai kenang-kenangan.',
            ],
            [
                'nama' => 'Mangiring',
                'makna' => 'Umumnya dimaknai sebagai harapan akan keturunan yang saling beriringan.',
                'penggunaan_adat' => 'Sering diberikan kepada anak yang baru lahir.',
            ],
        ];

        foreach ($daftarJenis as $jenis) {
            JenisUlos::create([
                ...$jenis,
                'asal_daerah' => 'Batak Toba, Sumatera Utara',
                'sumber_referensi' => 'Perlu diverifikasi dari jurnal',
            ]);
        }
    }
}
