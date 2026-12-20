<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AsetResource;
use App\Models\Aset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AsetApiController extends Controller
{
    private function adminOnly(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403, 'Hanya Admin yang boleh mengelola aset.');
    }

    public function index(Request $request)
    {
        $asets = Aset::with(['kategori', 'lokasi'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_aset', 'like', "%{$search}%")
                      ->orWhere('kode_aset', 'like', "%{$search}%");
                });
            })
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar aset berhasil diambil.',
            'data' => AsetResource::collection($asets),
            'pagination' => [
                'current_page' => $asets->currentPage(),
                'last_page' => $asets->lastPage(),
                'total' => $asets->total(),
            ],
        ], 200);
    }

    public function show(Aset $aset)
    {
        $aset->load(['kategori', 'lokasi']);

        return response()->json([
            'success' => true,
            'message' => 'Detail aset berhasil diambil.',
            'data' => new AsetResource($aset),
        ], 200);
    }

    public function store(Request $request)
    {
        $this->adminOnly();

        $validator = Validator::make($request->all(), [
            'kategori_aset_id' => 'required|exists:kategori_asets,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'kode_aset' => 'required|unique:asets,kode_aset',
            'nama_aset' => 'required|max:255',
            'deskripsi' => 'nullable|string',
            'kondisi' => 'required|in:baik,rusak',
            'status' => 'required|in:tersedia,dipinjam,rusak',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'data' => $validator->errors(),
            ], 422);
        }

        $aset = Aset::create($validator->validated());
        $aset->load(['kategori', 'lokasi']);

        return response()->json([
            'success' => true,
            'message' => 'Aset berhasil ditambahkan.',
            'data' => new AsetResource($aset),
        ], 201);
    }

    public function update(Request $request, Aset $aset)
    {
        $this->adminOnly();

        $validator = Validator::make($request->all(), [
            'kategori_aset_id' => 'required|exists:kategori_asets,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'kode_aset' => 'required|unique:asets,kode_aset,' . $aset->id,
            'nama_aset' => 'required|max:255',
            'deskripsi' => 'nullable|string',
            'kondisi' => 'required|in:baik,rusak',
            'status' => 'required|in:tersedia,dipinjam,rusak',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'data' => $validator->errors(),
            ], 422);
        }

        $aset->update($validator->validated());
        $aset->load(['kategori', 'lokasi']);

        return response()->json([
            'success' => true,
            'message' => 'Aset berhasil diperbarui.',
            'data' => new AsetResource($aset),
        ], 200);
    }

    public function destroy(Aset $aset)
    {
        $this->adminOnly();

        $aset->delete();

        return response()->json([
            'success' => true,
            'message' => 'Aset berhasil dihapus.',
            'data' => null,
        ], 200);
    }

    public function cekPeminjaman(Aset $aset)
    {
        abort_unless(auth()->user()?->role === 'peminjam', 403, 'Hanya Peminjam yang boleh mengajukan peminjaman.');

        $tersedia = $aset->status === 'tersedia' && $aset->kondisi === 'baik';

        return response()->json([
            'success' => true,
            'message' => $tersedia
                ? 'Aset dapat diajukan untuk peminjaman.'
                : 'Aset tidak dapat dipinjam karena sedang dipinjam atau kondisinya rusak.',
            'data' => [
                'aset_id' => $aset->id,
                'boleh_dipinjam' => $tersedia,
            ],
        ], 200);
    }
}
