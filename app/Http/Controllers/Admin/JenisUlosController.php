<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJenisUlosRequest;
use App\Http\Requests\UpdateJenisUlosRequest;
use App\Models\JenisUlos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class JenisUlosController extends Controller
{
    public function index(): View
    {
        return view('admin.jenis-ulos.index', [
            'daftarJenis' => JenisUlos::withCount('ulos')->orderBy('nama')->orderBy('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.jenis-ulos.create', ['jenisUlos' => new JenisUlos]);
    }

    public function store(StoreJenisUlosRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('jenis-ulos', 'public');
        }

        $jenisUlos = JenisUlos::create($data);

        return redirect()->route('admin.jenis-ulos.show', $jenisUlos)
            ->with('sukses', 'Jenis ulos berhasil ditambahkan.');
    }

    public function show(JenisUlos $jenisUlos): View
    {
        return view('admin.jenis-ulos.show', ['jenisUlos' => $jenisUlos->loadCount('ulos')]);
    }

    public function edit(JenisUlos $jenisUlos): View
    {
        return view('admin.jenis-ulos.edit', ['jenisUlos' => $jenisUlos]);
    }

    public function update(UpdateJenisUlosRequest $request, JenisUlos $jenisUlos): RedirectResponse
    {
        $data = $request->safe()->except('foto');
        $fotoLama = $jenisUlos->foto;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('jenis-ulos', 'public');
        }

        $jenisUlos->update($data);

        if (isset($data['foto']) && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('admin.jenis-ulos.show', $jenisUlos)
            ->with('sukses', 'Jenis ulos berhasil diperbarui.');
    }

    public function destroy(JenisUlos $jenisUlos): RedirectResponse
    {
        if ($jenisUlos->ulos()->exists()) {
            return back()->with('gagal', 'Jenis ulos tidak bisa dihapus karena masih dipakai data ulos.');
        }

        $foto = $jenisUlos->foto;
        $jenisUlos->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->route('admin.jenis-ulos.index')
            ->with('sukses', 'Jenis ulos berhasil dihapus.');
    }
}
