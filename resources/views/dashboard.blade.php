
@php
    // Nilai awal agar variabel tidak undefined
    $aset = $aset ?? null;
    $kategori = $kategori ?? null;
    $lokasi = $lokasi ?? null;
    $kategoris = $kategoris ?? collect();
    $lokasis = $lokasis ?? collect();
    $perawatans = $perawatans ?? collect();

    // Perbaikan pagination Data Aset Admin
    if (
        isset($role, $asets) &&
        $role === 'admin' &&
        request('halaman') === 'aset' &&
        $asets instanceof \Illuminate\Database\Eloquent\Collection
    ) {
        $perPage = 10;
        $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
        $total = $asets->count();

        $asets = new \Illuminate\Pagination\LengthAwarePaginator(
            $asets->forPage($currentPage, $perPage)->values(),
            $total,
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'query' => request()->query()
            ]
        );
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard AsetKampus</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F8F1DF;
            color: #493B2A;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            background: #493B2A;
            color: #FFFDF7;
            padding: 28px 20px;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            z-index: 10;
        }

        .sidebar h2 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .sidebar .subtitle {
            color: #D8C6A5;
            font-size: 12px;
            margin-bottom: 35px;
        }

        .menu-label {
            color: #BDA987;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 22px 0 12px 10px;
        }

        .sidebar a {
            display: block;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #F8F1DF;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #B89562;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 30px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 26px;
            color: #493B2A;
        }

        .topbar p {
            color: #8B795F;
            margin-top: 7px;
            font-size: 14px;
        }

        .logout {
            border: none;
            background: #B89562;
            color: white;
            padding: 11px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .logout:hover {
            background: #967347;
        }

        .welcome {
            background: linear-gradient(120deg, #E9D8B5, #F1E5CC);
            padding: 32px;
            border-radius: 15px;
            margin-bottom: 25px;
            border: 1px solid #E1CFAD;
        }

        .welcome h2 {
            margin-bottom: 12px;
            font-size: 23px;
        }

        .welcome p {
            color: #78664E;
            line-height: 1.7;
            max-width: 650px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .card {
            background: #FFFDF7;
            border: 1px solid #E9D8B5;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 3px 10px rgba(73, 59, 42, 0.04);
        }

        .card h3 {
            margin-bottom: 14px;
            font-size: 16px;
        }

        .card p {
            color: #8B795F;
            font-size: 13px;
            line-height: 1.6;
            margin-top: 8px;
        }

        .number {
            font-size: 32px;
            font-weight: bold;
            color: #B89562;
        }

        .detail-aset {
            background: #FFFDF7;
            padding: 28px;
            border: 1px solid #E9D8B5;
            border-radius: 15px;
        }

        .detail-aset h2 {
            margin-bottom: 20px;
        }

        .detail-foto {
            width: 230px;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 1px solid #E9D8B5;
        }

        .detail-aset p {
            padding: 12px 0;
            border-bottom: 1px solid #E9D8B5;
            line-height: 1.5;
        }

        .btn-kembali {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 18px;
            background: #B89562;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .btn-kembali:hover {
            background: #967347;
        }

        /* DAFTAR ASET PENGGUNA */
        .daftar-aset {
            background: #FFFDF7;
            padding: 25px;
            border: 1px solid #E9D8B5;
            border-radius: 15px;
        }

        .daftar-aset-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .pencarian-aset {
            display: flex;
            gap: 8px;
        }

        .pencarian-aset input {
            padding: 10px 12px;
            border: 1px solid #D8C6A5;
            border-radius: 8px;
            outline: none;
        }

        .pencarian-aset button {
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            background: #B89562;
            color: white;
            cursor: pointer;
        }

        .area-tabel-aset {
            overflow-x: auto;
        }

        .tabel-daftar-aset {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .tabel-daftar-aset th,
        .tabel-daftar-aset td {
            padding: 13px;
            border-bottom: 1px solid #E9D8B5;
            text-align: left;
            font-size: 13px;
        }

        .tabel-daftar-aset th {
            background: #F1E5CC;
        }

        .foto-daftar-aset {
            width: 65px;
            height: 55px;
            object-fit: cover;
            border-radius: 7px;
        }

        .status-aset {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #F1E5CC;
            color: #78664E;
            font-size: 12px;
        }

        .status-aset.tersedia {
            background: #E4F2E3;
            color: #367343;
        }

        .api-info {
            margin: 12px 0;
            font-size: 13px;
            color: #8B795F;
        }

        .api-info.error {
            color: #A6533C;
            background: #F8E3DF;
            border: 1px solid #E8C5BC;
            border-radius: 8px;
            padding: 10px 12px;
        }

        .api-pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 18px;
        }

        .api-pagination button {
            border: 1px solid #D8C6A5;
            background: #FFFDF7;
            color: #493B2A;
            padding: 7px 11px;
            border-radius: 7px;
            cursor: pointer;
        }

        .api-pagination button.active {
            background: #B89562;
            color: #fff;
            border-color: #B89562;
        }

        .api-pagination button:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        /* FORM PENGAJUAN DAN RIWAYAT PEMINJAMAN */
        .form-peminjaman,
        .riwayat-peminjaman {
            background: #FFFDF7;
            padding: 25px;
            border: 1px solid #E9D8B5;
            border-radius: 15px;
        }

        .form-peminjaman .field {
            margin-bottom: 17px;
        }

        .form-peminjaman label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: bold;
        }

        .form-peminjaman input,
        .form-peminjaman select,
        .form-peminjaman textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #D8C6A5;
            border-radius: 8px;
            background: #fff;
            color: #493B2A;
            outline: none;
        }

        .form-peminjaman textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn-kirim-peminjaman {
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            background: #B89562;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-kirim-peminjaman:hover {
            background: #967347;
        }

        .tabel-riwayat-peminjaman {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
            margin-top: 18px;
        }

        .tabel-riwayat-peminjaman th,
        .tabel-riwayat-peminjaman td {
            padding: 13px;
            border-bottom: 1px solid #E9D8B5;
            text-align: left;
            font-size: 13px;
        }

        .tabel-riwayat-peminjaman th {
            background: #F1E5CC;
        }

        .badge-peminjaman {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #F1E5CC;
            color: #78664E;
            font-size: 12px;
            white-space: nowrap;
        }

        .badge-peminjaman.disetujui {
            background: #E4F2E3;
            color: #367343;
        }

        .badge-peminjaman.ditolak {
            background: #F8E3DF;
            color: #A6533C;
        }

        @media(max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 750px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 20px;
            }

            .sidebar .subtitle {
                margin-bottom: 15px;
            }

            .menu-label {
                margin-top: 15px;
            }

            .sidebar a {
                display: inline-block;
                margin: 4px 2px;
                padding: 10px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
            }

            .topbar h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <h2>🎓 AsetKampus</h2>
    <p class="subtitle">Sistem Informasi Inventaris Kampus</p>

    @if($role === 'admin')

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ url('/admin/dashboard') }}"
           class="{{ request('halaman', 'beranda') === 'beranda' ? 'active' : '' }}">
            🏠 Beranda
        </a>

        <a href="{{ url('/admin/dashboard?halaman=aset') }}"
           class="{{ request('halaman') === 'aset' ? 'active' : '' }}">
            📦 Data Aset
        </a>

        <a href="{{ url('/admin/dashboard?halaman=kategori') }}"
           class="{{ request('halaman') === 'kategori' ? 'active' : '' }}">
            🗂️ Kategori Aset
        </a>

        <a href="{{ url('/admin/dashboard?halaman=lokasi') }}"
           class="{{ request('halaman') === 'lokasi' ? 'active' : '' }}">
            📍 Lokasi
        </a>

        <div class="menu-label">PENGELOLAAN</div>

        <a href="{{ url('/admin/dashboard?halaman=peminjaman') }}"
           class="{{ request('halaman') === 'peminjaman' ? 'active' : '' }}">
            📋 Data Peminjaman
        </a>

        <a href="{{ url('/admin/dashboard?halaman=perawatan') }}"
           class="{{ request('halaman') === 'perawatan' ? 'active' : '' }}">
            🛠️ Riwayat Perawatan
        </a>

    @else

        <div class="menu-label">MENU PENGGUNA</div>

        <a href="{{ url('/peminjam/dashboard') }}"
           class="{{ !request('halaman') ? 'active' : '' }}">
            🏠 Beranda
        </a>

        <a href="{{ url('/peminjam/dashboard?halaman=daftar-aset') }}"
           class="{{ request('halaman') === 'daftar-aset' ? 'active' : '' }}">
            📦 Daftar Aset
        </a>

        <a href="{{ url('/peminjam/dashboard?halaman=ajukan-peminjaman') }}"
           class="{{ request('halaman') === 'ajukan-peminjaman' ? 'active' : '' }}">
            📝 Ajukan Peminjaman
        </a>

        <a href="{{ url('/peminjam/dashboard?halaman=riwayat-peminjaman') }}"
           class="{{ request('halaman') === 'riwayat-peminjaman' ? 'active' : '' }}">
            📋 Riwayat Peminjaman
        </a>

    @endif
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>
                @if(request('halaman') === 'aset')

                    @if(request('aksi') === 'tambah')
                        Tambah Aset
                    @elseif(request('aksi') === 'edit')
                        Edit Aset
                    @elseif(request('aksi') === 'lihat')
                        Detail Aset
                    @else
                        Data Aset
                    @endif

                @elseif(request('halaman') === 'kategori')

                    @if(request('aksi') === 'tambah')
                        Tambah Kategori Aset
                    @elseif(request('aksi') === 'edit')
                        Edit Kategori Aset
                    @else
                        Kategori Aset
                    @endif

                @elseif(request('halaman') === 'lokasi')

                    @if(request('aksi') === 'tambah')
                        Tambah Lokasi
                    @elseif(request('aksi') === 'edit')
                        Edit Lokasi
                    @else
                        Data Lokasi
                    @endif

                @elseif(request('halaman') === 'peminjaman')
                    Data Peminjaman

                @elseif(request('halaman') === 'perawatan')
                    Riwayat Perawatan

                @elseif($role === 'peminjam' && request('halaman') === 'daftar-aset')
                    Daftar Aset

                @elseif($role === 'peminjam' && request('halaman') === 'ajukan-peminjaman')
                    Ajukan Peminjaman

                @elseif($role === 'peminjam' && request('halaman') === 'riwayat-peminjaman')
                    Riwayat Peminjaman

                @else
                    Dashboard {{ ucfirst($role) }}
                @endif
            </h1>

            <p>Selamat datang, {{ auth()->user()->name }}!</p>
        </div>

        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button class="logout" type="submit">Logout</button>
        </form>
    </div>

    {{-- HALAMAN DATA ASET ADMIN --}}
    @if($role === 'admin' && request('halaman') === 'aset')

        @if(request('aksi') === 'lihat')

            @if($aset)
                <section class="detail-aset">
                    <h2>Informasi Detail Aset</h2>

                    @if($aset->foto)
                        <img
                            class="detail-foto"
                            src="{{ asset('storage/'.$aset->foto) }}"
                            alt="Foto {{ $aset->nama_aset }}"
                        >
                    @else
                        <p>Foto aset belum tersedia.</p>
                    @endif

                    <p><strong>Kode Aset:</strong> {{ $aset->kode_aset }}</p>
                    <p><strong>Nama Aset:</strong> {{ $aset->nama_aset }}</p>
                    <p><strong>Kategori:</strong> {{ $aset->kategori->nama_kategori ?? '-' }}</p>
                    <p><strong>Lokasi:</strong> {{ $aset->lokasi->nama_lokasi ?? '-' }}</p>
                    <p><strong>Kondisi:</strong> {{ ucfirst($aset->kondisi) }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($aset->status) }}</p>
                    <p><strong>Deskripsi:</strong> {{ $aset->deskripsi ?: '-' }}</p>

                    <a class="btn-kembali"
                       href="{{ url('/admin/dashboard?halaman=aset') }}">
                        ← Kembali ke Data Aset
                    </a>
                </section>
            @else
                <p>Data aset tidak ditemukan.</p>
            @endif

        @elseif(in_array(request('aksi'), ['tambah', 'edit']))

            @include('asets.form', [
                'aset' => $aset,
                'kategoris' => $kategoris,
                'lokasis' => $lokasis
            ])

        @else

            @include('asets.index', [
                'asets' => $asets
            ])

        @endif

    {{-- HALAMAN KATEGORI --}}
    @elseif($role === 'admin' && request('halaman') === 'kategori')

        @include('kategoris.index', [
            'kategoris' => $kategoris,
            'kategori' => $kategori
        ])

    {{-- HALAMAN LOKASI --}}
    @elseif($role === 'admin' && request('halaman') === 'lokasi')

        @include('lokasis.index', [
            'lokasis' => $lokasis,
            'lokasi' => $lokasi
        ])

    {{-- HALAMAN DATA PEMINJAMAN ADMIN --}}
    @elseif($role === 'admin' && request('halaman') === 'peminjaman')

        @include('peminjamans.index', [
            'peminjamans' => $peminjamans
        ])

    {{-- HALAMAN RIWAYAT PERAWATAN --}}
    @elseif($role === 'admin' && request('halaman') === 'perawatan')

        @include('perawatans.index', [
            'perawatans' => $perawatans,
            'asets' => $asets
        ])

    {{-- HALAMAN DAFTAR ASET PEMINJAM --}}
    @elseif($role === 'peminjam' && request('halaman') === 'daftar-aset')

        <section class="daftar-aset">
            <div class="daftar-aset-header">
                <div>
                    <h2>Daftar Aset Kampus</h2>
                    <p style="color:#8B795F;margin-top:7px;font-size:13px;">
                        Lihat aset kampus beserta kondisi dan ketersediaannya.
                    </p>
                </div>

                <form action="{{ url('/peminjam/dashboard') }}"
                      method="GET"
                      class="pencarian-aset"
                      id="api-search-form">
                    <input type="hidden" name="halaman" value="daftar-aset">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama atau kode aset...">
                    <button type="submit">Cari</button>
                </form>
            </div>

            <p id="api-loading" class="api-info" hidden>Memuat daftar aset dari API...</p>
            <p id="api-error" class="api-info error" role="alert" hidden></p>

            <div class="area-tabel-aset">
                <table class="tabel-daftar-aset">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody id="api-aset-body">
                        @forelse($asets as $index => $item)
                            <tr>
                                <td>{{ $asets->firstItem() + $index }}</td>

                                <td>
                                    @if($item->foto)
                                        <img
                                            src="{{ asset('storage/'.$item->foto) }}"
                                            alt="Foto {{ $item->nama_aset }}"
                                            class="foto-daftar-aset"
                                        >
                                    @else
                                        <span style="color:#8B795F;">Tidak ada foto</span>
                                    @endif
                                </td>

                                <td>{{ $item->kode_aset }}</td>
                                <td>{{ $item->nama_aset }}</td>
                                <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $item->lokasi->nama_lokasi ?? '-' }}</td>
                                <td>{{ ucfirst($item->kondisi) }}</td>

                                <td>
                                    <span class="status-aset {{ $item->status === 'tersedia' && $item->kondisi === 'baik' ? 'tersedia' : '' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align:center;padding:25px;">
                                    Belum ada data aset yang dapat ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div id="api-pagination" class="api-pagination" hidden></div>
            <div id="server-pagination" style="margin-top:20px;">
                {{ $asets->links() }}
            </div>
        </section>

    {{-- FORM AJUKAN PEMINJAMAN PENGGUNA --}}
    @elseif($role === 'peminjam' && request('halaman') === 'ajukan-peminjaman')

        <section class="form-peminjaman">
            <h2 style="margin-bottom:8px;">Form Pengajuan Peminjaman</h2>
            <p style="color:#8B795F;font-size:13px;margin-bottom:22px;">
                Pilih aset yang tersedia dan isi data pengajuan dengan benar.
            </p>

            <form action="{{ route('peminjam.peminjaman.store') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="aset_id">Pilih Aset</label>
                    <select name="aset_id" id="aset_id" required>
                        <option value="">-- Pilih Aset --</option>
                        @foreach($asets as $item)
                            @if($item->status === 'tersedia' && $item->kondisi === 'baik')
                                <option value="{{ $item->id }}" {{ old('aset_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->kode_aset }} - {{ $item->nama_aset }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="tanggal_pinjam">Tanggal Pinjam</label>
                    <input
                        type="date"
                        name="tanggal_pinjam"
                        id="tanggal_pinjam"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('tanggal_pinjam') }}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="tanggal_kembali">Tanggal Kembali</label>
                    <input
                        type="date"
                        name="tanggal_kembali"
                        id="tanggal_kembali"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('tanggal_kembali') }}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="keperluan">Keperluan Peminjaman</label>
                    <textarea
                        name="keperluan"
                        id="keperluan"
                        placeholder="Jelaskan keperluan peminjaman aset..."
                        required
                    >{{ old('keperluan') }}</textarea>
                </div>

                <button type="submit" class="btn-kirim-peminjaman">
                    Kirim Pengajuan
                </button>
            </form>
        </section>

    {{-- RIWAYAT PEMINJAMAN PENGGUNA --}}
    @elseif($role === 'peminjam' && request('halaman') === 'riwayat-peminjaman')

        <section class="riwayat-peminjaman">
            <h2>Riwayat Peminjaman Saya</h2>
            <p style="color:#8B795F;font-size:13px;margin-top:7px;">
                Pantau status semua pengajuan peminjaman yang pernah kamu kirim.
            </p>

            <div style="overflow-x:auto;">
                <table class="tabel-riwayat-peminjaman">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Aset</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                            <th>Catatan Admin</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($peminjamans as $index => $peminjaman)
                            <tr>
                                <td>{{ $peminjamans->firstItem() + $index }}</td>
                                <td>{{ $peminjaman->aset->nama_aset ?? '-' }}</td>
                                <td>
                                    {{ $peminjaman->tanggal_pinjam ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y') : '-' }}
                                </td>
                                <td>
                                    {{ $peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d-m-Y') : '-' }}
                                </td>
                                <td>{{ $peminjaman->keperluan }}</td>
                                <td>
                                    <span class="badge-peminjaman {{ $peminjaman->status }}">
                                        {{ ucfirst($peminjaman->status) }}
                                    </span>
                                </td>
                                <td>{{ $peminjaman->catatan_admin ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center;padding:25px;">
                                    Kamu belum memiliki riwayat peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:20px;">
                {{ $peminjamans->links() }}
            </div>
        </section>

    {{-- DASHBOARD ADMIN DAN PEMINJAM --}}
    @else

        <section class="welcome">
            <h2>Selamat Datang di AsetKampus 🤎</h2>

            <p>
                @if($role === 'admin')
                    Kelola inventaris dan peminjaman aset kampus
                    dengan lebih mudah, teratur, dan terorganisir.
                @else
                    Temukan aset kampus dan pantau peminjaman
                    kamu melalui sistem AsetKampus.
                @endif
            </p>
        </section>

        <section class="cards">

            @if($role === 'admin')

                <div class="card">
                    <h3>📦 Total Aset</h3>
                    <div class="number">
                        {{ \App\Models\Aset::count() }}
                    </div>
                    <p>Jumlah seluruh aset kampus.</p>
                </div>

                <div class="card">
                    <h3>📋 Peminjaman</h3>
                    <div class="number">
                        {{ \App\Models\Peminjaman::count() }}
                    </div>
                    <p>Total data peminjaman.</p>
                </div>

                <div class="card">
                    <h3>👥 Pengguna</h3>
                    <div class="number">
                        {{ \App\Models\User::count() }}
                    </div>
                    <p>Total akun pengguna.</p>
                </div>

            @else

                <div class="card">
                    <h3>📦 Aset Tersedia</h3>
                    <div class="number">
                        {{ \App\Models\Aset::where('status', 'tersedia')->where('kondisi', 'baik')->count() }}
                    </div>
                    <p>Aset yang bisa diajukan untuk dipinjam.</p>
                </div>

                <div class="card">
                    <h3>📋 Peminjaman Saya</h3>
                    <div class="number">
                        {{ \App\Models\Peminjaman::where('user_id', auth()->id())->count() }}
                    </div>
                    <p>Total pengajuan peminjaman kamu.</p>
                </div>

                <div class="card">
                    <h3>⏳ Menunggu</h3>
                    <div class="number">
                        {{ \App\Models\Peminjaman::where('user_id', auth()->id())->where('status', 'menunggu')->count() }}
                    </div>
                    <p>Pengajuan yang belum disetujui.</p>
                </div>

            @endif

        </section>

    @endif

</main>

{{-- NOTIFIKASI SWEETALERT2 --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            confirmButtonColor: '#B89562'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: @json(session('error')),
            confirmButtonColor: '#B89562'
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'warning',
            title: 'Periksa Kembali!',
            text: @json(implode("\n", $errors->all())),
            confirmButtonColor: '#B89562'
        });
    @endif

    // Konfirmasi sebelum menghapus data
    document.querySelectorAll('form').forEach(function(form) {
        const method = form.querySelector('input[name="_method"]');

        if (method && method.value.toUpperCase() === 'DELETE') {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: 'Data ini tidak dapat dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#A6533C',
                    cancelButtonColor: '#8B795F',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        }
    });

    // Integrasi Fetch API untuk menampilkan daftar aset dari endpoint REST API.
    const apiSearchForm = document.getElementById('api-search-form');
    const apiAsetBody = document.getElementById('api-aset-body');
    const apiLoading = document.getElementById('api-loading');
    const apiError = document.getElementById('api-error');
    const apiPagination = document.getElementById('api-pagination');
    const serverPagination = document.getElementById('server-pagination');

    if (apiSearchForm && apiAsetBody) {
        const searchInput = apiSearchForm.querySelector('input[name="search"]');

        function buatSel(text) {
            const td = document.createElement('td');
            td.textContent = text ?? '-';
            return td;
        }

        function tampilkanAset(asets, meta) {
            apiAsetBody.replaceChildren();

            if (!asets.length) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 8;
                cell.style.textAlign = 'center';
                cell.style.padding = '25px';
                cell.textContent = 'Belum ada data aset yang dapat ditampilkan.';
                row.appendChild(cell);
                apiAsetBody.appendChild(row);
                return;
            }

            const currentPage = Number(meta?.current_page || 1);
            const perPage = Number(meta?.per_page || asets.length);
            const firstItem = Number(meta?.from || ((currentPage - 1) * perPage + 1));

            asets.forEach((item, index) => {
                const row = document.createElement('tr');
                row.appendChild(buatSel(firstItem + index));

                const fotoCell = document.createElement('td');
                if (item.foto) {
                    const img = document.createElement('img');
                    img.src = item.foto;
                    img.alt = 'Foto ' + (item.nama_aset || 'aset');
                    img.className = 'foto-daftar-aset';
                    fotoCell.appendChild(img);
                } else {
                    const noFoto = document.createElement('span');
                    noFoto.style.color = '#8B795F';
                    noFoto.textContent = 'Tidak ada foto';
                    fotoCell.appendChild(noFoto);
                }
                row.appendChild(fotoCell);

                row.appendChild(buatSel(item.kode_aset));
                row.appendChild(buatSel(item.nama_aset));
                row.appendChild(buatSel(item.kategori));
                row.appendChild(buatSel(item.lokasi));
                row.appendChild(buatSel(item.kondisi ? item.kondisi.charAt(0).toUpperCase() + item.kondisi.slice(1) : '-'));

                const statusCell = document.createElement('td');
                const status = document.createElement('span');
                status.className = 'status-aset' + (item.status === 'tersedia' && item.kondisi === 'baik' ? ' tersedia' : '');
                status.textContent = item.status ? item.status.charAt(0).toUpperCase() + item.status.slice(1) : '-';
                statusCell.appendChild(status);
                row.appendChild(statusCell);

                apiAsetBody.appendChild(row);
            });
        }

        function tampilkanPagination(meta) {
            apiPagination.replaceChildren();
            const links = Array.isArray(meta?.links) ? meta.links : [];

            links.forEach((link) => {
                const button = document.createElement('button');
                // Label berasal dari metadata pagination Laravel.
                button.textContent = String(link.label || '').replace(/&laquo;/g, '«').replace(/&raquo;/g, '»').replace(/<[^>]*>/g, '');
                button.type = 'button';
                button.disabled = !link.url || Boolean(link.active);
                if (link.active) button.classList.add('active');
                if (link.url && !link.active) {
                    button.addEventListener('click', () => ambilDaftarAset(link.url));
                }
                apiPagination.appendChild(button);
            });

            apiPagination.hidden = links.length === 0;
            if (serverPagination && links.length > 0) serverPagination.hidden = true;
        }

        async function ambilDaftarAset(url = null) {
            if (apiLoading) apiLoading.hidden = false;
            if (apiError) {
                apiError.hidden = true;
                apiError.textContent = '';
            }

            try {
                let alamatApi = url;
                if (!alamatApi) {
                    const parameter = new URLSearchParams();
                    const kataKunci = searchInput ? searchInput.value.trim() : '';
                    if (kataKunci) parameter.set('search', kataKunci);
                    alamatApi = '/api/v1/asets' + (parameter.toString() ? '?' + parameter.toString() : '');
                }

                const response = await fetch(alamatApi, {
                    method: 'GET',
                    headers: { 'Accept': 'application/json' }
                });
                const hasil = await response.json();

                if (!response.ok) {
                    throw new Error(hasil.message || 'Permintaan data aset gagal.');
                }

                // Mendukung format Resource Laravel dan pembungkus JSON success/data.
                let daftar = [];
                if (Array.isArray(hasil.data)) {
                    daftar = hasil.data;
                } else if (Array.isArray(hasil.data?.data)) {
                    daftar = hasil.data.data;
                } else if (Array.isArray(hasil)) {
                    daftar = hasil;
                }

                const meta = hasil.meta || hasil.data?.meta || null;
                tampilkanAset(daftar, meta);
                tampilkanPagination(meta);
            } catch (error) {
                if (apiError) {
                    apiError.textContent = 'Daftar aset dari API belum bisa dimuat. ' + (error.message || 'Periksa koneksi atau endpoint API.');
                    apiError.hidden = false;
                }
                // Baris dan pagination Blade tetap dipertahankan sebagai cadangan.
            } finally {
                if (apiLoading) apiLoading.hidden = true;
            }
        }

        apiSearchForm.addEventListener('submit', function(event) {
            event.preventDefault();
            ambilDaftarAset();
        });

        // Memuat data awal dari API saat halaman Daftar Aset dibuka.
        ambilDaftarAset();
    }

});
</script>

</body>
</html>
