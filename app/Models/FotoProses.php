<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class FotoProses extends Model
{
    /** @var array<string, string> */
    public const DAFTAR_TAHAP = [
        'di_alat_tenun' => 'Di alat tenun',
        'selesai' => 'Selesai ditenun',
    ];

    protected $table = 'foto_proses';

    protected $fillable = [
        'ulos_id',
        'file_path',
        'tahap',
        'keterangan',
    ];

    /**
     * Penanda foto bawaan seeder. Hanya foto dengan keterangan ini yang boleh
     * dipulihkan otomatis oleh PulihkanFotoContohSeeder.
     */
    public const KETERANGAN_CONTOH = 'Foto contoh untuk demo';

    /**
     * Hosting gratis bisa menghapus berkas upload saat restart, sementara
     * barisnya di database tetap ada. Halaman memakai gambar pengganti bila
     * berkasnya sudah tidak ada. Hasilnya diingat selama satu permintaan.
     */
    public function berkasAda(): bool
    {
        return once(fn () => filled($this->file_path) && Storage::disk('public')->exists($this->file_path));
    }

    public function ulos(): BelongsTo
    {
        return $this->belongsTo(Ulos::class, 'ulos_id');
    }
}
