<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUlosRequest;
use App\Http\Requests\UpdateUlosRequest;
use App\Models\JenisUlos;
use App\Models\Penenun;
use App\Models\Ulos;
use App\Services\QrCodeService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UlosController extends Controller
{
    public function __construct(private QrCodeService $qrCode) {}

    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Ulos::DAFTAR_STATUS))],
            'penenun' => ['nullable', 'integer', Rule::exists('penenun', 'id')],
        ]);

        $daftarUlos = Ulos::query()
            ->with(['penenun', 'jenisUlos'])
            ->withCount('logScan')
            ->when($filter['cari'] ?? null, function (Builder $query, string $cari): void {
                // Karakter % dan _ dari pengguna dicari apa adanya, bukan sebagai wildcard.
                $query->where('kode_paspor', 'like', '%'.addcslashes($cari, '%_\\').'%');
            })
            ->when($filter['status'] ?? null, fn (Builder $query, string $status) => $query->where('status_paspor', $status))
            ->when($filter['penenun'] ?? null, fn (Builder $query, int $penenunId) => $query->where('penenun_id', $penenunId))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.ulos.index', [
            'daftarUlos' => $daftarUlos,
            'pilihanPenenun' => Penenun::orderBy('nama')->pluck('nama', 'id'),
            'cari' => $filter['cari'] ?? '',
            'status' => $filter['status'] ?? '',
            'penenun' => (string) ($filter['penenun'] ?? ''),
        ]);
    }

    public function create(): View
    {
        return view('admin.ulos.create', $this->dataForm(new Ulos));
    }

    public function store(StoreUlosRequest $request): RedirectResponse
    {
        $ulos = Ulos::buatDenganKodeOtomatis($request->validated());

        return redirect()->route('admin.ulos.show', $ulos)
            ->with('sukses', "Ulos berhasil ditambahkan dengan kode paspor {$ulos->kode_paspor}.");
    }

    public function show(Ulos $ulos): View
    {
        $ulos->load([
            'penenun',
            'jenisUlos',
            'fotoProses' => fn ($query) => $query->orderBy('id'),
        ])->loadCount('logScan');

        return view('admin.ulos.show', [
            'ulos' => $ulos,
            'qr' => $ulos->status_paspor === 'terverifikasi' ? $this->buatQrSvg($ulos, 200) : null,
            'kekuranganTerbit' => $ulos->status_paspor === 'draft' ? $ulos->kekuranganUntukTerbit() : [],
        ]);
    }

    public function edit(Ulos $ulos): View
    {
        return view('admin.ulos.edit', $this->dataForm($ulos));
    }

    public function update(UpdateUlosRequest $request, Ulos $ulos): RedirectResponse
    {
        // Kolom terkunci yang dikirim kosong lolos aturan "prohibited", jadi tetap dibuang di sini.
        $ulos->update($ulos->dataTerkunci()
            ? $request->safe()->except(Ulos::KOLOM_TERKUNCI)
            : $request->validated());

        return redirect()->route('admin.ulos.show', $ulos)
            ->with('sukses', 'Data ulos berhasil diperbarui.');
    }

    /**
     * Hanya draft yang boleh dihapus. Paspor yang sudah terbit mungkin sudah
     * tercetak sebagai QR, jadi harus dicabut, bukan dihapus.
     */
    public function destroy(Ulos $ulos): RedirectResponse
    {
        if ($ulos->status_paspor !== 'draft') {
            return back()->with('gagal', 'Paspor yang sudah terbit tidak bisa dihapus. Cabut paspornya bila tidak berlaku lagi.');
        }

        $daftarFoto = $ulos->fotoProses()->pluck('file_path')->all();
        $ulos->delete();
        Storage::disk('public')->delete($daftarFoto);

        return redirect()->route('admin.ulos.index')
            ->with('sukses', 'Data ulos berhasil dihapus.');
    }

    public function terbitkan(Ulos $ulos): RedirectResponse
    {
        if ($ulos->status_paspor !== 'draft') {
            return back()->with('gagal', 'Hanya paspor berstatus draft yang bisa diterbitkan.');
        }

        $kekurangan = $ulos->kekuranganUntukTerbit();

        if ($kekurangan !== []) {
            return back()->with('gagal', 'Paspor belum bisa diterbitkan: '.implode(' ', $kekurangan));
        }

        $ulos->update(['status_paspor' => 'terverifikasi']);

        return back()->with('sukses', 'Paspor berhasil diterbitkan. QR code sudah bisa diunduh dan dicetak.');
    }

    public function cabut(Ulos $ulos): RedirectResponse
    {
        if ($ulos->status_paspor !== 'terverifikasi') {
            return back()->with('gagal', 'Hanya paspor yang sudah terbit yang bisa dicabut.');
        }

        $ulos->update(['status_paspor' => 'dicabut']);

        return back()->with('sukses', 'Paspor berhasil dicabut.');
    }

    public function unduhQr(Ulos $ulos): Response|RedirectResponse
    {
        if ($ulos->status_paspor !== 'terverifikasi') {
            return $this->tolakQr($ulos);
        }

        return response($this->buatQrSvg($ulos, 600), 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="qr-'.$ulos->kode_paspor.'.svg"',
        ]);
    }

    public function label(Ulos $ulos): View|RedirectResponse
    {
        if ($ulos->status_paspor !== 'terverifikasi') {
            return $this->tolakQr($ulos);
        }

        return view('admin.ulos.label', [
            'ulos' => $ulos->load(['penenun', 'jenisUlos']),
            'qr' => $this->buatQrSvg($ulos, 300),
        ]);
    }

    private function buatQrSvg(Ulos $ulos, int $ukuran): string
    {
        // ?src=qr menandai kunjungan yang berasal dari pindaian label, untuk log_scan.
        return $this->qrCode->svg(route('paspor.show', ['ulos' => $ulos, 'src' => 'qr']), $ukuran);
    }

    private function tolakQr(Ulos $ulos): RedirectResponse
    {
        return redirect()->route('admin.ulos.show', $ulos)
            ->with('gagal', 'QR code hanya tersedia untuk paspor yang sudah terbit dan tidak dicabut.');
    }

    /**
     * Hanya penenun terverifikasi yang ditawarkan. Saat mengubah data, penenun
     * yang sudah terpasang tetap ditampilkan walau statusnya kini berbeda.
     *
     * @return array{ulos: Ulos, pilihanPenenun: Collection<int, string>, pilihanJenis: Collection<int, string>}
     */
    private function dataForm(Ulos $ulos): array
    {
        return [
            'ulos' => $ulos,
            'pilihanPenenun' => Penenun::query()
                ->where(fn (Builder $query) => $query
                    ->where('status_verifikasi', 'terverifikasi')
                    ->when($ulos->penenun_id, fn (Builder $query, int $id) => $query->orWhere('id', $id)))
                ->orderBy('nama')
                ->get(['id', 'nama', 'status_verifikasi'])
                ->mapWithKeys(fn (Penenun $penenun) => [
                    $penenun->id => $penenun->status_verifikasi === 'terverifikasi'
                        ? $penenun->nama
                        : $penenun->nama.' ('.strtolower(Penenun::DAFTAR_STATUS[$penenun->status_verifikasi]).')',
                ]),
            'pilihanJenis' => JenisUlos::orderBy('nama')->pluck('nama', 'id'),
        ];
    }
}
