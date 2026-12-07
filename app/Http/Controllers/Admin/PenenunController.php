<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePenenunRequest;
use App\Http\Requests\UpdatePenenunRequest;
use App\Models\Penenun;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenenunController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Penenun::DAFTAR_STATUS))],
        ]);

        $daftarPenenun = Penenun::query()
            ->when($filter['cari'] ?? null, function (Builder $query, string $cari): void {
                // Karakter % dan _ dari pengguna dicari apa adanya, bukan sebagai wildcard.
                $kata = '%'.addcslashes($cari, '%_\\').'%';

                // Dikelompokkan supaya OR tidak membatalkan filter status.
                $query->where(fn (Builder $grup) => $grup
                    ->where('nama', 'like', $kata)
                    ->orWhere('desa', 'like', $kata));
            })
            ->when($filter['status'] ?? null, fn (Builder $query, string $status) => $query->where('status_verifikasi', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.penenun.index', [
            'daftarPenenun' => $daftarPenenun,
            'cari' => $filter['cari'] ?? '',
            'status' => $filter['status'] ?? '',
        ]);
    }

    public function create(): View
    {
        return view('admin.penenun.create', ['penenun' => new Penenun]);
    }

    public function store(StorePenenunRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('penenun', 'public');
        }

        $penenun = Penenun::create($data);

        return redirect()->route('admin.penenun.show', $penenun)
            ->with('sukses', 'Data penenun berhasil ditambahkan.');
    }

    public function show(Penenun $penenun): View
    {
        $penenun->load(['verifikator', 'ulos.jenisUlos']);

        return view('admin.penenun.show', ['penenun' => $penenun]);
    }

    public function edit(Penenun $penenun): View
    {
        return view('admin.penenun.edit', ['penenun' => $penenun]);
    }

    public function update(UpdatePenenunRequest $request, Penenun $penenun): RedirectResponse
    {
        $data = $request->safe()->except('foto');
        $fotoLama = $penenun->foto;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('penenun', 'public');
        }

        $penenun->fill($data);
        $verifikasiDibatalkan = $penenun->status_verifikasi === 'terverifikasi'
            && $penenun->isDirty(Penenun::KOLOM_IDENTITAS);

        if ($verifikasiDibatalkan) {
            $penenun->forceFill([
                'status_verifikasi' => 'menunggu',
                'diverifikasi_oleh' => null,
                'tanggal_verifikasi' => null,
            ]);
        }

        $penenun->save();

        if (isset($data['foto']) && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        $pesan = $verifikasiDibatalkan
            ? 'Data penenun berhasil diperbarui. Karena data identitas berubah, status kembali menjadi menunggu dan penenun perlu diverifikasi ulang.'
            : 'Data penenun berhasil diperbarui.';

        return redirect()->route('admin.penenun.show', $penenun)->with('sukses', $pesan);
    }

    public function destroy(Penenun $penenun): RedirectResponse
    {
        if ($penenun->ulos()->exists()) {
            return back()->with('gagal', 'Penenun tidak bisa dihapus karena masih memiliki data ulos.');
        }

        $foto = $penenun->foto;
        $penenun->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->route('admin.penenun.index')
            ->with('sukses', 'Data penenun berhasil dihapus.');
    }

    public function verifikasi(Request $request, Penenun $penenun): RedirectResponse
    {
        $this->tetapkanStatus($request, $penenun, 'terverifikasi');

        return back()->with('sukses', 'Penenun berhasil diverifikasi.');
    }

    public function tolak(Request $request, Penenun $penenun): RedirectResponse
    {
        $this->tetapkanStatus($request, $penenun, 'ditolak');

        return back()->with('sukses', 'Pendaftaran penenun ditolak.');
    }

    private function tetapkanStatus(Request $request, Penenun $penenun, string $status): void
    {
        $penenun->update([
            'status_verifikasi' => $status,
            'diverifikasi_oleh' => $request->user()->id,
            'tanggal_verifikasi' => today(),
        ]);
    }
}
