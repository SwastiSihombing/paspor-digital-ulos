<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFotoProsesRequest;
use App\Models\FotoProses;
use App\Models\Ulos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class FotoProsesController extends Controller
{
    public function store(StoreFotoProsesRequest $request, Ulos $ulos): RedirectResponse
    {
        $daftarBerkas = $request->file('foto');

        foreach ($daftarBerkas as $berkas) {
            $ulos->fotoProses()->create([
                'file_path' => $berkas->store('foto-proses', 'public'),
                'tahap' => $request->validated('tahap'),
                'keterangan' => $request->validated('keterangan'),
            ]);
        }

        return redirect()->route('admin.ulos.show', $ulos)
            ->with('sukses', count($daftarBerkas).' foto proses berhasil ditambahkan.');
    }

    public function destroy(Ulos $ulos, FotoProses $fotoProses): RedirectResponse
    {
        // Foto milik ulos lain dianggap tidak ada, supaya URL tidak bisa diakali.
        abort_unless((int) $fotoProses->ulos_id === $ulos->id, 404);

        if ($this->adalahBuktiTerakhir($ulos, $fotoProses)) {
            return back()->with('gagal', 'Foto ini tidak bisa dihapus karena menjadi satu-satunya bukti tahap "Di alat tenun" '
                .'untuk paspor yang sudah terbit. Unggah foto di alat tenun yang lain terlebih dahulu bila ingin menggantinya.');
        }

        $fotoProses->delete();
        Storage::disk('public')->delete($fotoProses->file_path);

        return redirect()->route('admin.ulos.show', $ulos)
            ->with('sukses', 'Foto proses berhasil dihapus.');
    }

    /**
     * Paspor terbit wajib punya minimal satu foto di alat tenun sebagai bukti.
     */
    private function adalahBuktiTerakhir(Ulos $ulos, FotoProses $fotoProses): bool
    {
        return $ulos->status_paspor === 'terverifikasi'
            && $fotoProses->tahap === 'di_alat_tenun'
            && $ulos->fotoProses()->where('tahap', 'di_alat_tenun')->count() === 1;
    }
}
