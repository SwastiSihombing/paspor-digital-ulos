<?php

namespace Tests\Feature;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

/**
 * Migration yang mengubah hari_tersedia dari teks bebas menjadi JSON.
 */
class MigrasiHariTersediaTest extends TestCase
{
    // Bukan RefreshDatabase: di MySQL perubahan skema menutup transaksi uji secara otomatis.
    use DatabaseMigrations;

    private function migrasi(): Migration
    {
        return require database_path('migrations/2026_12_07_132918_ubah_hari_tersedia_penenun_menjadi_json.php');
    }

    private function tambahPenenunLama(string $nama, ?string $hariTersedia): int
    {
        return DB::table('penenun')->insertGetId([
            'nama' => $nama,
            'slug' => str($nama)->slug(),
            'desa' => 'Desa Uji',
            'kecamatan' => 'Pangururan',
            'kabupaten' => 'Samosir',
            'no_whatsapp' => '6281234567890',
            'hari_tersedia' => $hariTersedia,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * @param  list<int>  $harapan
     */
    #[TestWith(['Senin, Rabu, Sabtu', [1, 3, 6]])]
    #[TestWith(["jum'at & minggu", [5, 0]])]
    #[TestWith(['Setiap SABTU dan Ahad', [6, 0]])]
    #[TestWith(['Selasa-Kamis', [2, 4]])]
    #[TestWith(['', []])]
    #[TestWith(['kapan saja', []])]
    public function test_old_free_text_is_read_as_day_numbers(string $teks, array $harapan): void
    {
        $this->assertSame($harapan, $this->migrasi()->hariDariTeks($teks));
    }

    public function test_existing_rows_are_converted_and_can_be_rolled_back(): void
    {
        $migrasi = $this->migrasi();
        $migrasi->down();
        $lengkap = $this->tambahPenenunLama('Penenun Lengkap', "Sabtu, jum'at, Senin");
        $kosong = $this->tambahPenenunLama('Penenun Kosong', 'kapan saja');
        $tanpaIsi = $this->tambahPenenunLama('Penenun Tanpa Isi', null);

        $migrasi->up();

        $this->assertSame([1, 5, 6], json_decode(DB::table('penenun')->where('id', $lengkap)->value('hari_tersedia'), true));
        $this->assertNull(DB::table('penenun')->where('id', $kosong)->value('hari_tersedia'));
        $this->assertNull(DB::table('penenun')->where('id', $tanpaIsi)->value('hari_tersedia'));

        $migrasi->down();

        $this->assertSame('Senin, Jumat, Sabtu', DB::table('penenun')->where('id', $lengkap)->value('hari_tersedia'));
        $migrasi->up();
    }
}
