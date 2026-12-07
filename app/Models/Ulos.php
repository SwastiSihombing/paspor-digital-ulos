<?php

namespace App\Models;

use Database\Factories\UlosFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Ulos extends Model
{
    /** @use HasFactory<UlosFactory> */
    use HasFactory;

    /** @var array<string, string> */
    public const DAFTAR_STATUS = [
        'draft' => 'Draft',
        'terverifikasi' => 'Terverifikasi',
        'dicabut' => 'Dicabut',
    ];

    /**
     * Status yang dilihat pengunjung di halaman publik. Bisa berbeda dari
     * status_paspor, misalnya saat penenun sedang diverifikasi ulang.
     *
     * @var array<string, string>
     */
    public const DAFTAR_STATUS_PUBLIK = [
        'draft' => 'Belum terbit',
        'terverifikasi' => 'Terverifikasi',
        'peninjauan_ulang' => 'Dalam peninjauan ulang',
        'dicabut' => 'Dicabut',
    ];

    /**
     * Kolom yang tidak bisa diubah lagi setelah paspor terbit. Hanya harga
     * yang tetap boleh diubah.
     *
     * @var list<string>
     */
    public const KOLOM_TERKUNCI = [
        'penenun_id',
        'jenis_ulos_id',
        'bahan',
        'ukuran',
        'warna',
        'lama_pengerjaan_hari',
        'tanggal_selesai',
    ];

    protected $table = 'ulos';

    protected $fillable = [
        'kode_paspor',
        'penenun_id',
        'jenis_ulos_id',
        'bahan',
        'ukuran',
        'warna',
        'lama_pengerjaan_hari',
        'tanggal_selesai',
        'harga',
        'status_paspor',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'lama_pengerjaan_hari' => 'integer',
            'tanggal_selesai' => 'date',
            'harga' => 'integer',
        ];
    }

    /**
     * Menyimpan ulos baru berstatus draft dengan kode paspor otomatis.
     *
     * Pembacaan kode terakhir dan penyimpanan kode baru terjadi dalam satu
     * transaksi yang mengunci baris kode tahun berjalan. Penyimpanan kedua yang
     * datang bersamaan harus menunggu sampai yang pertama selesai, sehingga
     * keduanya tidak mendapat nomor yang sama. Bila database mendeteksi deadlock,
     * transaksi diulang paling banyak tiga kali.
     *
     * @param  array<string, mixed>  $atribut
     */
    public static function buatDenganKodeOtomatis(array $atribut): self
    {
        return DB::transaction(fn () => static::create([
            ...$atribut,
            'kode_paspor' => static::buatKodePaspor(),
            'status_paspor' => 'draft',
        ]), 3);
    }

    /**
     * Kode berikutnya untuk tahun berjalan, misalnya PDU-2026-0006.
     * Harus dipanggil di dalam transaksi supaya kunci baris berlaku.
     *
     * Diurutkan menurut panjang dulu supaya PDU-2026-10000 tetap dianggap
     * lebih besar daripada PDU-2026-9999.
     */
    public static function buatKodePaspor(): string
    {
        $awalan = 'PDU-'.now()->year.'-';

        $kodeTerakhir = static::query()
            ->where('kode_paspor', 'like', $awalan.'%')
            ->orderByRaw('LENGTH(kode_paspor) DESC')
            ->orderByDesc('kode_paspor')
            ->lockForUpdate()
            ->value('kode_paspor');

        $nomor = $kodeTerakhir ? (int) Str::afterLast($kodeTerakhir, '-') + 1 : 1;

        return $awalan.str_pad((string) $nomor, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Status untuk pengunjung. Paspor hanya tampil terverifikasi bila paspornya
     * terbit dan penenunnya juga masih terverifikasi. Status di database tidak
     * diubah, supaya paspor otomatis pulih setelah penenun diverifikasi ulang.
     */
    public function statusPublik(): string
    {
        return match (true) {
            $this->status_paspor === 'draft' => 'draft',
            $this->status_paspor === 'dicabut' => 'dicabut',
            $this->penenun->status_verifikasi !== 'terverifikasi' => 'peninjauan_ulang',
            default => 'terverifikasi',
        };
    }

    /**
     * Ulos yang di halaman publik berstatus terverifikasi, sama dengan
     * statusPublik() === 'terverifikasi' tetapi dalam bentuk query.
     */
    #[Scope]
    protected function terverifikasiPublik(Builder $query): void
    {
        $query->where('status_paspor', 'terverifikasi')
            ->whereRelation('penenun', 'status_verifikasi', 'terverifikasi');
    }

    /**
     * Foto sampul: foto tahap selesai bila ada, kalau tidak foto pertama.
     * Foto yang berkasnya sudah hilang dari storage dilewati.
     * Memakai relasi fotoProses yang sudah dimuat.
     */
    public function fotoUtama(): ?FotoProses
    {
        $tersedia = $this->fotoProses->filter(fn (FotoProses $foto) => $foto->berkasAda());

        return $tersedia->firstWhere('tahap', 'selesai') ?? $tersedia->first();
    }

    /**
     * Setelah paspor terbit (atau dicabut), data asal-usul ulos tidak boleh berubah.
     */
    public function dataTerkunci(): bool
    {
        return $this->status_paspor !== 'draft';
    }

    /**
     * Alasan paspor belum boleh diterbitkan. Kosong berarti siap terbit.
     *
     * @return list<string>
     */
    public function kekuranganUntukTerbit(): array
    {
        $kekurangan = [];

        if ($this->penenun->status_verifikasi !== 'terverifikasi') {
            $kekurangan[] = 'Penenun belum terverifikasi.';
        }

        if (! $this->fotoProses()->where('tahap', 'di_alat_tenun')->exists()) {
            $kekurangan[] = 'Belum ada foto proses tahap "Di alat tenun".';
        }

        return $kekurangan;
    }

    public function penenun(): BelongsTo
    {
        return $this->belongsTo(Penenun::class, 'penenun_id');
    }

    public function jenisUlos(): BelongsTo
    {
        return $this->belongsTo(JenisUlos::class, 'jenis_ulos_id');
    }

    public function fotoProses(): HasMany
    {
        return $this->hasMany(FotoProses::class, 'ulos_id');
    }

    public function logScan(): HasMany
    {
        return $this->hasMany(LogScan::class, 'ulos_id');
    }
}
