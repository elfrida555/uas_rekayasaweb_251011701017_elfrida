<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    // Memastikan hanya Admin yang bisa mengelola lokasi
    private function cekAdmin()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }

    // Menampilkan data lokasi
    public function index(Request $request)
    {
        $this->cekAdmin();

        $lokasis = Lokasi::withCount('asets')
            ->when($request->search, function ($query, $search) {
                $query->where('nama_lokasi', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('lokasis.index', compact('lokasis'));
    }

    // Menampilkan form tambah lokasi
    public function create()
    {
        $this->cekAdmin();

        return view('lokasis.form');
    }

    // Menyimpan lokasi baru
    public function store(Request $request)
    {
        $this->cekAdmin();

        $data = $request->validate([
            'nama_lokasi' => 'required|string|max:255|unique:lokasis,nama_lokasi',
            'keterangan' => 'nullable|string',
        ]);

        Lokasi::create($data);

        return redirect('/admin/dashboard?halaman=lokasi')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    // Menampilkan detail lokasi
    public function show(Lokasi $lokasi)
    {
        $this->cekAdmin();

        return view('lokasis.detail', compact('lokasi'));
    }

    // Menampilkan form edit lokasi
    public function edit(Lokasi $lokasi)
    {
        $this->cekAdmin();

        return view('lokasis.form', compact('lokasi'));
    }

    // Memperbarui lokasi
    public function update(Request $request, Lokasi $lokasi)
    {
        $this->cekAdmin();

        $data = $request->validate([
            'nama_lokasi' => 'required|string|max:255|unique:lokasis,nama_lokasi,' . $lokasi->id,
            'keterangan' => 'nullable|string',
        ]);

        $lokasi->update($data);

        return redirect('/admin/dashboard?halaman=lokasi')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    // Menghapus lokasi
    public function destroy(Lokasi $lokasi)
    {
        $this->cekAdmin();

        if ($lokasi->asets()->exists()) {
            return redirect('/admin/dashboard?halaman=lokasi')
                ->with('error', 'Lokasi tidak dapat dihapus karena masih digunakan oleh data aset.');
        }

        $lokasi->delete();

        return redirect('/admin/dashboard?halaman=lokasi')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}
