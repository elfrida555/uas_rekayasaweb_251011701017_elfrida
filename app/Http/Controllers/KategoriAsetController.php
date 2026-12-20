<?php

namespace App\Http\Controllers;

use App\Models\KategoriAset;
use Illuminate\Http\Request;

class KategoriAsetController extends Controller
{
    private function cekAdmin()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }

    // Menampilkan daftar kategori
    public function index(Request $request)
    {
        $this->cekAdmin();

        $kategoris = KategoriAset::when($request->search, function ($query, $search) {
            $query->where('nama_kategori', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('kategoris.index', compact('kategoris'));
    }

    // Menampilkan form tambah
    public function create()
    {
        $this->cekAdmin();

        return view('kategoris.form');
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $this->cekAdmin();

        $data = $request->validate([
            'nama_kategori' => 'required|max:255|unique:kategori_asets,nama_kategori',
            'deskripsi' => 'nullable|string',
        ]);

        KategoriAset::create($data);

        return redirect('/admin/dashboard?halaman=kategori')
            ->with('success', 'Kategori aset berhasil ditambahkan.');
    }

    // Menampilkan detail kategori
    public function show(KategoriAset $kategori)
    {
        $this->cekAdmin();

        return view('kategoris.detail', compact('kategori'));
    }

    // Menampilkan form edit
    public function edit(KategoriAset $kategori)
    {
        $this->cekAdmin();

        return view('kategoris.form', compact('kategori'));
    }

    // Memperbarui kategori
    public function update(Request $request, KategoriAset $kategori)
    {
        $this->cekAdmin();

        $data = $request->validate([
            'nama_kategori' => 'required|max:255|unique:kategori_asets,nama_kategori,' . $kategori->id,
            'deskripsi' => 'nullable|string',
        ]);

        $kategori->update($data);

        return redirect('/admin/dashboard?halaman=kategori')
            ->with('success', 'Kategori aset berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy(KategoriAset $kategori)
    {
        $this->cekAdmin();

        if ($kategori->asets()->exists()) {
            return redirect('/admin/dashboard?halaman=kategori')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data aset.');
        }

        $kategori->delete();

        return redirect('/admin/dashboard?halaman=kategori')
            ->with('success', 'Kategori aset berhasil dihapus.');
    }
}
