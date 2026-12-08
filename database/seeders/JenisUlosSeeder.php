<?php

namespace Database\Seeders;

use App\Models\JenisUlos;
use Illuminate\Database\Seeder;

class JenisUlosSeeder extends Seeder
{
    private const DESIANI_2022 = 'Desiani, I. F. (2022). Simbol dalam Kain Ulos pada Suku Batak Toba. Jurnal Ilmu Budaya, 18(2). '
        .'https://journal.unilak.ac.id/index.php/jib/article/download/9466/3754';

    /**
     * Makna dan penggunaan adat ditulis sejalan dengan sumber yang dicantumkan.
     * Penggunaan adat dikosongkan bila sumbernya tidak membahas hal itu.
     * Satu baris sumber_referensi berisi satu sumber.
     */
    public function run(): void
    {
        $daftarJenis = [
            [
                'nama' => 'Ragi Hotang',
                'makna' => 'Ulos Ragi Hotang membawa harapan agar penerimanya diberi hasil yang terbaik dan tekun dalam bekerja.',
                'penggunaan_adat' => 'Dipakai dalam pesta pernikahan dan juga dalam upacara kematian.',
                'sumber_referensi' => [
                    self::DESIANI_2022,
                    'Sinulingga, J., Tampubolon, R. B., & Siahaan, P. (2024). Motif Ulos Ragi Hotang Etnik Batak Toba: Kajian Semiotik Sosial. Jurnal Pendidikan Tambusai, 8(2). '
                        .'https://jptam.org/index.php/jptam/article/download/15681/11795/28745',
                ],
            ],
            [
                'nama' => 'Ragidup',
                'makna' => 'Warna, corak, dan pola Ulos Ragidup memberi kesan seolah-olah hidup, sehingga ulos ini menjadi simbol kehidupan. '
                    .'Ragidup tergolong ulos berderajat tinggi dan sulit dibuat.',
                'penggunaan_adat' => null,
                'sumber_referensi' => [
                    self::DESIANI_2022,
                    'Sitohang, D. H., Siregar, A., & Nurhidayati, S. A. (2023). Sejarah dan Makna Ulos Batak Toba. Jurnal Ilmiah Widya Pustaka Pendidikan, 11(2), 27-34. '
                        .'https://jiwpp.unram.ac.id/index.php/widya/article/download/116/102',
                ],
            ],
            [
                'nama' => 'Sibolang',
                'makna' => 'Ulos Sibolang diberikan dengan harapan agar penerimanya berhati-hati dalam kekerabatan dan menghormati keluarga pihak istri.',
                'penggunaan_adat' => null,
                'sumber_referensi' => [self::DESIANI_2022],
            ],
            [
                'nama' => 'Sadum',
                'makna' => 'Ulos Sadum memiliki banyak ragam motif (tercatat 27 motif), dan masing-masing motif memiliki makna simbolik.',
                'penggunaan_adat' => null,
                'sumber_referensi' => [
                    'Wesnina, Suliyanthini, D., & Pardede, A. F. R. (2024). Studi tentang Ulos Sadum. Prosiding Pendidikan Teknik Boga Busana, 19(1). '
                        .'https://journal.uny.ac.id/index.php/ptbb/article/view/82630',
                ],
            ],
            [
                'nama' => 'Mangiring',
                'makna' => 'Ulos Mangiring adalah salah satu jenis ulos adat Batak Toba yang memiliki fungsi dan makna simbolik dalam acara adat di Kabupaten Samosir.',
                'penggunaan_adat' => null,
                'sumber_referensi' => [
                    'Rodearni, S., Melay, R., & Tugiman. (2018). Makna Simbolik dan Fungsi Ulos Masyarakat Batak Toba Kabupaten Samosir. '
                        .'Jurnal Online Mahasiswa (JOM) Bidang Keguruan dan Ilmu Pendidikan, 5(1). https://jom.unri.ac.id/index.php/JOMFKIP/article/download/19524/18871',
                ],
            ],
        ];

        foreach ($daftarJenis as $jenis) {
            JenisUlos::create([
                ...$jenis,
                'asal_daerah' => 'Batak Toba, Sumatera Utara',
                'sumber_referensi' => implode("\n", $jenis['sumber_referensi']),
            ]);
        }
    }
}
