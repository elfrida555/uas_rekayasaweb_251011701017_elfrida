
<div>
    <style>
        .tabel-aset {
            width: 100%;
            border-collapse: collapse;
            background: #FFFDF7;
            color: #493B2A;
            min-width: 850px;
        }

        .tabel-aset th,
        .tabel-aset td {
            padding: 12px;
            border-bottom: 1px solid #E9D8B5;
            text-align: left;
            vertical-align: middle;
        }

        .tabel-aset th {
            background: #F3E8D1;
        }

        .foto-tabel {
            width: 65px;
            height: 55px;
            object-fit: cover;
            border-radius: 7px;
        }

        .aksi-aset a,
        .aksi-aset button {
            display: inline-block;
            border: 0;
            border-radius: 6px;
            padding: 7px 10px;
            margin: 2px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-lihat {
            background: #E9D8B5;
            color: #493B2A;
        }

        .btn-edit {
            background: #B89562;
            color: white;
        }

        .btn-hapus {
            background: #A85D4B;
            color: white;
        }

        .btn-tambah {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 8px;
            background: #B89562;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .aset-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 20px 0;
        }

        .aset-search {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin: 0;
        }

        .aset-search input {
            padding: 10px;
            border: 1px solid #DCCBAA;
            border-radius: 8px;
            background: #FFFDF7;
            color: #493B2A;
            min-width: 230px;
        }

        .tabel-scroll {
            overflow-x: auto;
            border-radius: 10px;
        }

        .pagination-aset {
            margin-top: 18px;
        }

        @media(max-width: 600px) {
            .aset-toolbar {
                align-items: stretch;
            }

            .aset-search {
                width: 100%;
            }

            .aset-search input {
                flex: 1;
                min-width: 0;
            }

            .aset-toolbar > a {
                text-align: center;
            }
        }
    </style>

    {{-- Judul --}}
    <div>
        <h2 style="margin-bottom:5px;">Daftar Aset</h2>
        <p style="color:#78664E;">
            Kelola seluruh data inventaris kampus.
        </p>
    </div>

    {{-- Pencarian dan Tambah Aset --}}
    <div class="aset-toolbar">

        <form class="aset-search"
            action="{{ url('/admin/dashboard') }}"
            method="GET">

            <input type="hidden" name="halaman" value="aset">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode atau nama aset..."
            >

            <button class="btn-tambah" type="submit">
                Cari
            </button>

            <a href="{{ url('/admin/dashboard?halaman=aset') }}"
                style="padding:10px;color:#78664E;text-decoration:none;">
                Reset
            </a>
        </form>

        <a class="btn-tambah"
            href="{{ url('/admin/dashboard?halaman=aset&aksi=tambah') }}">
            + Tambah Aset
        </a>

    </div>

    {{-- Tabel Aset --}}
    <div class="tabel-scroll">
        <table class="tabel-aset">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Kode</th>
                    <th>Nama Aset</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($asets as $item)
                    <tr>
                        <td>
                            @if($item->foto)
                                <img
                                    class="foto-tabel"
                                    src="{{ asset('storage/'.$item->foto) }}"
                                    alt="Foto {{ $item->nama_aset }}"
                                >
                            @else
                                <span style="color:#8B795F;">
                                    Belum ada foto
                                </span>
                            @endif
                        </td>

                        <td>{{ $item->kode_aset }}</td>
                        <td>{{ $item->nama_aset }}</td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $item->lokasi->nama_lokasi ?? '-' }}</td>
                        <td>{{ ucfirst($item->kondisi) }}</td>
                        <td>{{ ucfirst($item->status) }}</td>

                        <td class="aksi-aset">
                            <a class="btn-lihat"
                                href="{{ url('/admin/dashboard?halaman=aset&aksi=lihat&id='.$item->id) }}">
                                Lihat
                            </a>

                            <a class="btn-edit"
                                href="{{ url('/admin/dashboard?halaman=aset&aksi=edit&id='.$item->id) }}">
                                Edit
                            </a>

                            <form
                                action="{{ url('/admin/aset/'.$item->id) }}"
                                method="POST"
                                style="display:inline;"
                                class="form-hapus-aset">

                                @csrf
                                @method('DELETE')

                                <button class="btn-hapus" type="submit">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8"
                            style="text-align:center;padding:25px;">
                            Belum ada data aset.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="pagination-aset">
        {{ $asets->links() }}
    </div>

</div>
