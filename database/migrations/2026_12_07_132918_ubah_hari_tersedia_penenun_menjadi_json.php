<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * hari_tersedia berubah dari teks bebas ("Senin, Rabu, Sabtu") menjadi
 * JSON berisi nomor hari ([1, 3, 6]; 0 = Minggu sampai 6 = Sabtu).
 *
 * Isi diubah dulu menjadi teks JSON yang sah, baru tipe kolomnya diganti,
 * karena MySQL menolak kolom JSON yang isinya bukan JSON.
 */
return new class extends Migration
{
    /** @var array<int, string> */
    private const NAMA_HARI = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 0 => 'Minggu'];

    public function up(): void
    {
        DB::table('penenun')->orderBy('id')->each(function (object $penenun): void {
            // Diurutkan seperti yang disimpan model Penenun.
            $hari = $this->hariDariTeks($penenun->hari_tersedia);
            sort($hari);

            DB::table('penenun')->where('id', $penenun->id)->update([
                'hari_tersedia' => $hari === [] ? null : json_encode($hari),
            ]);
        });

        Schema::table('penenun', function (Blueprint $table) {
            $table->json('hari_tersedia')->nullable()->change();
        });
    }

    public function down(): void
    {
        $daftarTeks = DB::table('penenun')->pluck('hari_tersedia', 'id')->map(function (?string $json): ?string {
            $hari = json_decode((string) $json, true) ?: [];

            return $hari === [] ? null : implode(', ', array_map(fn (int $nomor) => self::NAMA_HARI[$nomor], $hari));
        });

        Schema::table('penenun', function (Blueprint $table) {
            $table->string('hari_tersedia')->nullable()->change();
        });

        foreach ($daftarTeks as $id => $teks) {
            DB::table('penenun')->where('id', $id)->update(['hari_tersedia' => $teks]);
        }
    }

    /**
     * Membaca nama hari dari teks lama, misalnya "jum'at & minggu" atau "Senin-Rabu".
     * Hasil diurutkan Senin sampai Minggu.
     *
     * @return list<int>
     */
    public function hariDariTeks(?string $teks): array
    {
        $teks = mb_strtolower(str_replace(["'", '’'], '', (string) $teks));
        $teks = str_replace('ahad', 'minggu', $teks);

        return array_values(array_filter(
            array_keys(self::NAMA_HARI),
            fn (int $hari) => preg_match('/\b'.mb_strtolower(self::NAMA_HARI[$hari]).'\b/u', $teks) === 1,
        ));
    }
};
