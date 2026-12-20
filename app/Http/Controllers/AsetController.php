<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AsetController extends Controller
{
    private function cekAdmin()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }

    public function index(Request $request)
    {
        $this->cekAdmin();

        $asets = Aset::with(['kategori', 'lokasi'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_aset', 'like', "%{$search}%")
                      ->orWhere('kode_aset', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('asets.index', compact('asets'));
    }

    public function create()
    {
        $this->cekAdmin();

        $aset = null;
        $kategoris = KategoriAset::all();
        $lokasis = Lokasi::all();

        return view('asets.form', compact('aset', 'kategoris', 'lokasis'));
    }

    public function store(Request $request)
    {
        $this->cekAdmin();

        $data = $request->validate([
            'kategori_aset_id' => 'required|exists:kategori_asets,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'kode_aset' => 'required|unique:asets,kode_aset',
            'nama_aset' => 'required|max:255',
            'deskripsi' => 'nullable',
            'kondisi' => 'required|in:baik,rusak',
            'status' => 'required|in:tersedia,dipinjam,rusak',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-aset', 'public');
        }

        Aset::create($data);

        return redirect('/admin/dashboard?halaman=aset')
            ->with('success', 'Data aset berhasil ditambahkan.');
    }

    public function edit(Aset $aset)
    {
        $this->cekAdmin();

        $kategoris = KategoriAset::all();
        $lokasis = Lokasi::all();

        return view('asets.form', compact('aset', 'kategoris', 'lokasis'));
    }

    public function update(Request $request, Aset $aset)
    {
        $this->cekAdmin();

        $data = $request->validate([
            'kategori_aset_id' => 'required|exists:kategori_asets,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'kode_aset' => 'required|unique:asets,kode_aset,' . $aset->id,
            'nama_aset' => 'required|max:255',
            'deskripsi' => 'nullable',
            'kondisi' => 'required|in:baik,rusak',
            'status' => 'required|in:tersedia,dipinjam,rusak',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($aset->foto) {
                Storage::disk('public')->delete($aset->foto);
            }

            $data['foto'] = $request->file('foto')->store('foto-aset', 'public');
        }

        $aset->update($data);

        return redirect('/admin/dashboard?halaman=aset')
            ->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroy(Aset $aset)
    {
        $this->cekAdmin();

        if ($aset->foto) {
            Storage::disk('public')->delete($aset->foto);
        }

        $aset->delete();

        return redirect('/admin/dashboard?halaman=aset')
            ->with('success', 'Data aset berhasil dihapus.');
    }
}
