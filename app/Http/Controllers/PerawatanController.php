<?php

namespace App\Http\Controllers;

use App\Models\Perawatan;
use App\Models\Aset;
use Illuminate\Http\Request;

class PerawatanController extends Controller
{
    // Memastikan hanya Admin yang bisa mengelola perawatan
    private function cekAdmin()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }

    // Menampilkan riwayat perawatan
    public function index(Request $request)
    {
        $this->cekAdmin();

        $perawatans = Perawatan::with(['aset', 'user'])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('aset', function ($q) use ($search) {
                    $q->where('nama_aset', 'like', "%{$search}%")
                        ->orWhere('kode_aset', 'like', "%{$search}%");
                })->orWhere('deskripsi', 'like', "%{$search}%");
            })
            ->latest('tanggal_perawatan')
            ->paginate(10)
            ->withQueryString();

        return view('perawatans.index', compact('perawatans'));
    }

    // Menyimpan catatan perawatan baru
    public function store(Request $request)
    {
        $this->cekAdmin();

        $data = $request->validate([
            'aset_id' => 'required|exists:asets,id',
            'tanggal_perawatan' => 'required|date',
            'deskripsi' => 'required|string|max:1000',
            'kondisi_sebelum' => 'required|in:baik,rusak',
            'kondisi_sesudah' => 'required|in:baik,rusak',
            'biaya' => 'required|numeric|min:0',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $aset = Aset::findOrFail($data['aset_id']);

        Perawatan::create([
            'aset_id' => $aset->id,
            'user_id' => auth()->id(),
            'tanggal_perawatan' => $data['tanggal_perawatan'],
            'deskripsi' => $data['deskripsi'],
            'kondisi_sebelum' => $data['kondisi_sebelum'],
            'kondisi_sesudah' => $data['kondisi_sesudah'],
            'biaya' => $data['biaya'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        // Memperbarui kondisi aset sesuai hasil perawatan
        $aset->update([
            'kondisi' => $data['kondisi_sesudah'],
            'status' => $data['kondisi_sesudah'] === 'rusak'
                ? 'rusak'
                : 'tersedia',
        ]);

        return redirect('/admin/dashboard?halaman=perawatan')
            ->with('success', 'Riwayat perawatan berhasil ditambahkan.');
    }
}
