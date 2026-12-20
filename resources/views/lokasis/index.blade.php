
<div>
    <style>
        .lokasi-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .lokasi-search {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .lokasi-search input,
        .form-lokasi input,
        .form-lokasi textarea {
            padding: 11px 13px;
            border: 1px solid #D8C5A3;
            border-radius: 8px;
            background: #FFFDF7;
            color: #493B2A;
            width: 100%;
        }

        .lokasi-search input {
            width: 230px;
        }

        .btn-lokasi {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            background: #B89562;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-lokasi:hover {
            background: #9D7848;
        }

        .btn-edit-lokasi,
        .btn-hapus-lokasi {
            display: inline-block;
            padding: 7px 11px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-edit-lokasi {
            background: #E9D8B5;
            color: #493B2A;
        }

        .btn-hapus-lokasi {
            background: #F2D9D2;
            color: #963F30;
        }

        .tabel-lokasi {
            width: 100%;
            border-collapse: collapse;
            background: #FFFDF7;
            color: #493B2A;
        }

        .tabel-lokasi th,
        .tabel-lokasi td {
            padding: 13px;
            border-bottom: 1px solid #E9DFC9;
            text-align: left;
        }

        .tabel-lokasi th {
            background: #F0E4CC;
        }

        .lokasi-scroll {
            width: 100%;
            overflow-x: auto;
            border-radius: 10px;
        }

        .form-lokasi {
            background: #FFFDF7;
            padding: 22px;
            border-radius: 12px;
            max-width: 650px;
        }

        .form-lokasi label {
            display: block;
            margin-bottom: 7px;
            color: #493B2A;
        }

        .form-lokasi .form-group {
            margin-bottom: 18px;
        }
    </style>

    {{-- FORM TAMBAH DAN EDIT --}}
    @if(in_array(request('aksi'), ['tambah', 'edit']))

        <h3 style="color:#493B2A;margin-bottom:20px;">
            {{ request('aksi') === 'edit' ? 'Edit Lokasi' : 'Tambah Lokasi' }}
        </h3>

        <form
            action="{{ request('aksi') === 'edit' ? url('/admin/lokasi/'.$lokasi->id) : url('/admin/lokasi') }}"
            method="POST"
            class="form-lokasi"
        >
            @csrf

            @if(request('aksi') === 'edit')
                @method('PUT')
            @endif

            <div class="form-group">
                <label>Nama Lokasi</label>
                <input
                    type="text"
                    name="nama_lokasi"
                    value="{{ old('nama_lokasi', $lokasi->nama_lokasi ?? '') }}"
                    placeholder="Contoh: Laboratorium Komputer"
                    required
                >
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea
                    name="keterangan"
                    rows="4"
                    placeholder="Masukkan keterangan lokasi"
                >{{ old('keterangan', $lokasi->keterangan ?? '') }}</textarea>
            </div>

            <button type="submit" class="btn-lokasi">
                Simpan
            </button>

            <a
                href="{{ url('/admin/dashboard?halaman=lokasi') }}"
                class="btn-lokasi"
                style="background:#8B795F;"
            >
                Batal
            </a>
        </form>

    {{-- TABEL DATA LOKASI --}}
    @else

        <div class="lokasi-toolbar">

            <form
                action="{{ url('/admin/dashboard') }}"
                method="GET"
                class="lokasi-search"
            >
                <input type="hidden" name="halaman" value="lokasi">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama lokasi..."
                >

                <button type="submit" class="btn-lokasi">
                    Cari
                </button>

                <a
                    href="{{ url('/admin/dashboard?halaman=lokasi') }}"
                    class="btn-lokasi"
                    style="background:#8B795F;"
                >
                    Reset
                </a>
            </form>

            <a
                href="{{ url('/admin/dashboard?halaman=lokasi&aksi=tambah') }}"
                class="btn-lokasi"
            >
                + Tambah Lokasi
            </a>

        </div>

        <div class="lokasi-scroll">
            <table class="tabel-lokasi">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lokasi</th>
                        <th>Keterangan</th>
                        <th>Jumlah Aset</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($lokasis as $item)
                        <tr>
                            <td>{{ $lokasis->firstItem() + $loop->index }}</td>

                            <td>{{ $item->nama_lokasi }}</td>

                            <td>{{ $item->keterangan ?: '-' }}</td>

                            <td>{{ $item->asets_count }}</td>

                            <td>
                                <a
                                    href="{{ url('/admin/dashboard?halaman=lokasi&aksi=edit&id='.$item->id) }}"
                                    class="btn-edit-lokasi"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ url('/admin/lokasi/'.$item->id) }}"
                                    method="POST"
                                    style="display:inline;"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-hapus-lokasi"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:25px;">
                                Belum ada data lokasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $lokasis->links() }}
        </div>

    @endif
</div>
