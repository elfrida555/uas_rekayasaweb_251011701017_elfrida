<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\KategoriAsetController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PerawatanController;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Models\Peminjaman;
use App\Models\Perawatan;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Login
Route::get('/login/{role}', [AuthController::class, 'showLogin']);
Route::post('/login/{role}', [AuthController::class, 'login']);

// Registrasi Pengguna
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Dashboard Admin
Route::get('/admin/dashboard', function (Request $request) {
    abort_unless(auth()->user()?->role === 'admin', 403);

    $role = 'admin';
    $halaman = $request->query('halaman');
    $aksi = $request->query('aksi');
    $id = $request->query('id');

    $asets = null;
    $kategoris = null;
    $lokasis = null;
    $peminjamans = null;
    $perawatans = null;

    $aset = null;
    $kategori = null;
    $lokasi = null;

    // Data Aset
    if ($halaman === 'aset') {
        $asets = Aset::with(['kategori', 'lokasi'])
            ->when($request->query('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_aset', 'like', "%{$search}%")
                        ->orWhere('kode_aset', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $kategoris = KategoriAset::all();
        $lokasis = Lokasi::all();

        if (in_array($aksi, ['lihat', 'edit']) && $id) {
            $aset = Aset::with(['kategori', 'lokasi'])->findOrFail($id);
        }
    }

    // Data Kategori
    if ($halaman === 'kategori') {
        $kategoris = KategoriAset::withCount('asets')
            ->when($request->query('search'), function ($query, $search) {
                $query->where('nama_kategori', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($aksi === 'edit' && $id) {
            $kategori = KategoriAset::findOrFail($id);
        }
    }

    // Data Lokasi
    if ($halaman === 'lokasi') {
        $lokasis = Lokasi::withCount('asets')
            ->when($request->query('search'), function ($query, $search) {
                $query->where('nama_lokasi', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($aksi === 'edit' && $id) {
            $lokasi = Lokasi::findOrFail($id);
        }
    }

    // Data Peminjaman
    if ($halaman === 'peminjaman') {
        $peminjamans = Peminjaman::with(['aset', 'user'])
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    // Data Perawatan
    if ($halaman === 'perawatan') {
        $perawatans = Perawatan::with(['aset', 'user'])
            ->latest('tanggal_perawatan')
            ->paginate(10)
            ->withQueryString();

        $asets = Aset::orderBy('nama_aset')->get();
    }

    return view('dashboard', compact(
        'role',
        'halaman',
        'asets',
        'kategoris',
        'lokasis',
        'peminjamans',
        'perawatans',
        'aset',
        'kategori',
        'lokasi'
    ));
});

// Dashboard Pengguna
Route::get('/peminjam/dashboard', function (Request $request) {
    abort_unless(auth()->user()?->role === 'peminjam', 403);

    $role = 'peminjam';
    $halaman = $request->query('halaman');

    $asets = null;
    $peminjamans = null;

    // Daftar aset dan pilihan aset untuk pengajuan
    if (in_array($halaman, ['daftar-aset', 'ajukan-peminjaman'])) {
        $asets = Aset::with(['kategori', 'lokasi'])
            ->when($halaman === 'ajukan-peminjaman', function ($query) {
                $query->where('status', 'tersedia')
                    ->where('kondisi', 'baik');
            })
            ->when($request->query('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_aset', 'like', "%{$search}%")
                        ->orWhere('kode_aset', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    // Riwayat peminjaman pengguna
    if ($halaman === 'riwayat-peminjaman') {
        $peminjamans = Peminjaman::with('aset')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    return view('dashboard', compact(
        'role',
        'halaman',
        'asets',
        'peminjamans'
    ));
});

// Menyimpan pengajuan peminjaman Pengguna
Route::post('/peminjam/peminjaman', [PeminjamanController::class, 'store'])
    ->name('peminjam.peminjaman.store');

// CRUD Data Aset Admin
Route::resource('/admin/aset', AsetController::class)
    ->except(['show']);

// CRUD Kategori Aset
Route::post('/admin/kategori', [KategoriAsetController::class, 'store'])
    ->name('admin.kategori.store');

Route::put('/admin/kategori/{kategoriAset}', [KategoriAsetController::class, 'update'])
    ->name('admin.kategori.update');

Route::delete('/admin/kategori/{kategoriAset}', [KategoriAsetController::class, 'destroy'])
    ->name('admin.kategori.destroy');

// CRUD Lokasi
Route::post('/admin/lokasi', [LokasiController::class, 'store'])
    ->name('admin.lokasi.store');

Route::put('/admin/lokasi/{lokasi}', [LokasiController::class, 'update'])
    ->name('admin.lokasi.update');

Route::delete('/admin/lokasi/{lokasi}', [LokasiController::class, 'destroy'])
    ->name('admin.lokasi.destroy');

// Persetujuan atau penolakan peminjaman oleh Admin
Route::patch('/admin/peminjaman/{peminjaman}/status', [
    PeminjamanController::class,
    'updateStatus'
])->name('admin.peminjaman.status');

// Menambahkan riwayat perawatan
Route::post('/admin/perawatan', [PerawatanController::class, 'store'])
    ->name('admin.perawatan.store');
