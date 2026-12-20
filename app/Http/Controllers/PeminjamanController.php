<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Aset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // Memastikan hanya Admin yang bisa mengelola peminjaman
    private function cekAdmin()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }

    // Memastikan hanya Pengguna yang bisa mengajukan peminjaman
    private function cekPeminjam()
    {
        abort_unless(auth()->user()?->role === 'peminjam', 403);
    }

    // Menyimpan pengajuan peminjaman dari Pengguna
    public function store(Request $request)
    {
        $this->cekPeminjam();

        $data = $request->validate([
            'aset_id' => 'required|exists:asets,id',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan' => 'required|string|max:1000',
        ]);

        try {
            $berhasil = DB::transaction(function () use ($data) {

                // Mengunci data aset agar tidak diajukan bersamaan
                $aset = Aset::whereKey($data['aset_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                // Memastikan aset tersedia dan kondisinya baik
                if (
                    $aset->status !== 'tersedia' ||
                    $aset->kondisi !== 'baik'
                ) {
                    return false;
                }

                // Membuat pengajuan dengan status menunggu
                Peminjaman::create([
                    'aset_id' => $aset->id,
                    'user_id' => auth()->id(),
                    'tanggal_pinjam' => $data['tanggal_pinjam'],
                    'tanggal_kembali' => $data['tanggal_kembali'],
                    'keperluan' => $data['keperluan'],
                    'status' => 'menunggu',
                ]);

                return true;
            });

            if (!$berhasil) {
                return redirect('/peminjam/dashboard?halaman=daftar-aset')
                    ->with('error', 'Aset tidak tersedia atau kondisinya tidak baik.');
            }

            return redirect('/peminjam/dashboard?halaman=riwayat-peminjaman')
                ->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan Admin.');

        } catch (\Throwable $e) {

            return redirect('/peminjam/dashboard?halaman=daftar-aset')
                ->with('error', 'Terjadi kesalahan saat mengajukan peminjaman.');
        }
    }

    // Menyetujui atau menolak pengajuan peminjaman oleh Admin
    public function updateStatus(Request $request, Peminjaman $peminjaman)
    {
        $this->cekAdmin();

        $data = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        try {
            $berhasil = DB::transaction(function () use ($peminjaman, $data) {

                // Mengunci data peminjaman selama proses berlangsung
                $peminjaman = Peminjaman::whereKey($peminjaman->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Pengajuan hanya bisa diproses jika masih menunggu
                if ($peminjaman->status !== 'menunggu') {
                    return false;
                }

                // Mengunci data aset
                $aset = Aset::whereKey($peminjaman->aset_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Jika Admin menyetujui
                if ($data['status'] === 'disetujui') {

                    // Pastikan aset tidak rusak dan belum dipinjam
                    if (
                        $aset->kondisi !== 'baik' ||
                        $aset->status !== 'tersedia'
                    ) {
                        return false;
                    }

                    // Ubah status aset menjadi dipinjam
                    $aset->update([
                        'status' => 'dipinjam'
                    ]);
                }

                // Simpan status pengajuan
                $peminjaman->update([
                    'status' => $data['status'],
                    'catatan_admin' => $data['catatan_admin'] ?? null,
                ]);

                return true;
            });

            if (!$berhasil) {
                return redirect('/admin/dashboard?halaman=peminjaman')
                    ->with('error', 'Pengajuan tidak dapat diproses. Periksa status pengajuan dan ketersediaan aset.');
            }

            $pesan = $data['status'] === 'disetujui'
                ? 'Pengajuan peminjaman berhasil disetujui.'
                : 'Pengajuan peminjaman berhasil ditolak.';

            return redirect('/admin/dashboard?halaman=peminjaman')
                ->with('success', $pesan);

        } catch (\Throwable $e) {

            return redirect('/admin/dashboard?halaman=peminjaman')
                ->with('error', 'Terjadi kesalahan saat memproses peminjaman.');
        }
    }
}
