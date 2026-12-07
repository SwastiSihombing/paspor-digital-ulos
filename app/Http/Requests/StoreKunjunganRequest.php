<?php

namespace App\Http\Requests;

use App\Models\BookingKunjungan;
use App\Models\Penenun;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class StoreKunjunganRequest extends FormRequest
{
    /** Kolom jebakan yang disembunyikan dari pengunjung. Hanya bot yang mengisinya. */
    public const KOLOM_JEBAKAN = 'situs_web';

    public const MAKSIMAL_BULAN_KE_DEPAN = 3;

    /**
     * Penenun yang tidak menerima booking dianggap tidak punya form booking.
     */
    public function authorize(): bool
    {
        abort_unless($this->penenun()->menerimaBooking(), 404);

        return true;
    }

    /**
     * Nomor WhatsApp dirapikan dulu: spasi, tanda hubung, titik, kurung, dan
     * tanda + dibuang, lalu awalan 0 diganti 62.
     */
    protected function prepareForValidation(): void
    {
        $nomor = preg_replace('/[\s\-.()+]/', '', (string) $this->input('no_whatsapp'));

        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        }

        $this->merge(['no_whatsapp' => $nomor]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_pengunjung' => ['required', 'string', 'max:100'],
            'no_whatsapp' => ['required', 'string', 'regex:/^62[0-9]{8,13}$/'],
            'tanggal_kunjungan' => [
                'bail',
                'required',
                'date_format:Y-m-d',
                'after_or_equal:tomorrow',
                'before_or_equal:'.self::tanggalTerakhir()->toDateString(),
                $this->aturanHariTersedia(),
                $this->aturanTanggalBelumTerisi(),
            ],
            'jumlah_orang' => ['required', 'integer', 'min:1', 'max:4'],
            'jenis_kegiatan' => ['required', Rule::in(array_keys(BookingKunjungan::DAFTAR_KEGIATAN))],
            'catatan' => ['nullable', 'string', 'max:500'],
            self::KOLOM_JEBAKAN => ['prohibited'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'no_whatsapp.regex' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890 atau 6281234567890.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan paling cepat besok.',
            'tanggal_kunjungan.before_or_equal' => 'Tanggal kunjungan paling lambat '
                .self::tanggalTerakhir()->translatedFormat('d F Y').' (3 bulan dari hari ini).',
            'jumlah_orang.max' => 'Satu booking paling banyak untuk 4 orang.',
            self::KOLOM_JEBAKAN.'.prohibited' => 'Permintaan tidak dapat diproses. Muat ulang halaman lalu coba lagi.',
        ];
    }

    public static function tanggalTerakhir(): Carbon
    {
        return today()->addMonthsNoOverflow(self::MAKSIMAL_BULAN_KE_DEPAN);
    }

    public function penenun(): Penenun
    {
        return $this->route('penenun');
    }

    public static function pesanTanggalTerisi(string $tanggal): string
    {
        return 'Tanggal '.Carbon::parse($tanggal)->translatedFormat('d F Y')
            .' sudah dipesan pengunjung lain. Silakan pilih tanggal lain.';
    }

    /**
     * Pemeriksaan awal supaya pengunjung langsung mendapat pesan yang jelas.
     * Pemeriksaan penentu tetap dilakukan lagi di dalam transaksi saat menyimpan.
     */
    private function aturanTanggalBelumTerisi(): Closure
    {
        return function (string $atribut, mixed $nilai, Closure $gagal): void {
            if (BookingKunjungan::tanggalSudahTerisi($this->penenun()->id, $nilai)) {
                $gagal(self::pesanTanggalTerisi($nilai));
            }
        };
    }

    private function aturanHariTersedia(): Closure
    {
        return function (string $atribut, mixed $nilai, Closure $gagal): void {
            $hari = Carbon::createFromFormat('Y-m-d', $nilai)->dayOfWeek;

            if (! in_array($hari, $this->penenun()->daftarHariTersedia(), true)) {
                $gagal('Penenun hanya menerima kunjungan pada hari '.implode(', ', $this->penenun()->namaHariTersedia()).'.');
            }
        };
    }
}
