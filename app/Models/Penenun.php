<?php

namespace App\Models;

use Database\Factories\PenenunFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Penenun extends Model
{
    /** @use HasFactory<PenenunFactory> */
    use HasFactory;

    /** @var array<string, string> */
    public const DAFTAR_STATUS = [
        'menunggu' => 'Menunggu',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
    ];

    /**
     * Kolom yang diperiksa saat verifikasi. Bila salah satunya berubah,
     * penenun harus diverifikasi ulang.
     *
     * @var list<string>
     */
    public const KOLOM_IDENTITAS = ['nama', 'desa', 'kecamatan', 'kabupaten', 'no_whatsapp'];

    /**
     * Nomor hari mengikuti Carbon: 0 = Minggu sampai 6 = Sabtu.
     *
     * @var array<int, string>
     */
    public const NAMA_HARI = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        0 => 'Minggu',
    ];

    protected $table = 'penenun';

    protected $fillable = [
        'nama',
        'foto',
        'desa',
        'kecamatan',
        'kabupaten',
        'cerita',
        'no_whatsapp',
        'terima_kunjungan',
        'hari_tersedia',
        'status_verifikasi',
        'diverifikasi_oleh',
        'tanggal_verifikasi',
    ];

    /**
     * Slug dibuat sekali saat penenun didaftarkan dan tidak ikut berubah bila
     * nama diubah, supaya tautan profil yang sudah dibagikan tetap berlaku.
     */
    protected static function booted(): void
    {
        static::creating(function (Penenun $penenun): void {
            $penenun->slug ??= static::buatSlugUnik($penenun->nama);
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'terima_kunjungan' => 'boolean',
            'tanggal_verifikasi' => 'date',
        ];
    }

    /**
     * Disimpan sebagai JSON berisi nomor hari unik yang terurut, misalnya [1,3,6].
     * Tanpa hari yang dipilih disimpan sebagai null.
     */
    protected function hariTersedia(): Attribute
    {
        return Attribute::make(
            get: fn (?string $nilai): array => $nilai === null ? [] : array_map('intval', json_decode($nilai, true) ?: []),
            set: function (?array $nilai): ?string {
                $hari = array_values(array_unique(array_map('intval', $nilai ?? [])));
                sort($hari);

                return $hari === [] ? null : json_encode($hari);
            },
        );
    }

    /**
     * Slug dari nama. Bila sudah dipakai, diberi akhiran -2, -3, dan seterusnya.
     */
    public static function buatSlugUnik(string $nama): string
    {
        $dasar = Str::slug($nama) ?: 'penenun';
        $slug = $dasar;
        $urutan = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = "{$dasar}-{$urutan}";
            $urutan++;
        }

        return $slug;
    }

    /**
     * Hanya penenun terverifikasi yang boleh tampil di halaman publik.
     */
    #[Scope]
    protected function terverifikasi(Builder $query): void
    {
        $query->where('status_verifikasi', 'terverifikasi');
    }

    /**
     * Nomor hari (0 = Minggu) dari kolom hari_tersedia, diurutkan Senin sampai Minggu.
     *
     * @return list<int>
     */
    public function daftarHariTersedia(): array
    {
        return array_values(array_filter(
            array_keys(self::NAMA_HARI),
            fn (int $hari) => in_array($hari, $this->hari_tersedia, true),
        ));
    }

    /**
     * @return list<string>
     */
    public function namaHariTersedia(): array
    {
        return array_map(fn (int $hari) => self::NAMA_HARI[$hari], $this->daftarHariTersedia());
    }

    /**
     * Form booking hanya dibuka untuk penenun terverifikasi yang menerima
     * kunjungan dan sudah menyebutkan hari tersedianya.
     */
    public function menerimaBooking(): bool
    {
        return $this->status_verifikasi === 'terverifikasi'
            && $this->terima_kunjungan
            && $this->daftarHariTersedia() !== [];
    }

    /**
     * Foto diisi dan berkasnya masih ada di storage. Bila tidak, halaman
     * memakai avatar inisial. Lihat FotoProses::berkasAda().
     */
    public function fotoAda(): bool
    {
        return once(fn () => filled($this->foto) && Storage::disk('public')->exists($this->foto));
    }

    public function ulos(): HasMany
    {
        return $this->hasMany(Ulos::class, 'penenun_id');
    }

    public function bookingKunjungan(): HasMany
    {
        return $this->hasMany(BookingKunjungan::class, 'penenun_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
