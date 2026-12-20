
<div>
    <style>
        .kategori-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .kategori-search {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .kategori-search input {
            padding: 10px 13px;
            border: 1px solid #D8C5A3;
            border-radius: 8px;
            background: #FFFDF7;
            color: #493B2A;
        }

        .btn-kategori {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            background: #B89562;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-kategori:hover {
            background: #9D7848;
        }

        .btn-edit-kategori,
        .btn-hapus-kategori {
            display: inline-block;
            padding: 7px 11px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-edit-kategori {
            background: #E9D8B5;
            color: #493B2A;
        }

        .btn-hapus-kategori {
            background: #F2D9D2;
            color: #963F30;
        }

        .tabel-kategori {
            width: 100%;
            border-collapse: collapse;
            background: #FFFDF7;
            color: #493B2A;
        }

        .tabel-kategori th,
        .tabel-kategori td {
            padding: 13px;
            border-bottom: 1px solid #E9DFC9;
            text-align: left;
        }

        .tabel-kategori th {
            background: #F0E4CC;
        }

        .tabel-kategori-scroll {
            width: 100%;
            overflow-x: auto;
            border-radius: 10px;
        }

        .kategori-deskripsi {
            color: #78664E;
        }
    </style>

    @if(request('aksi') === 'tambah' || request('aksi') === 'edit')

        <h3 style="color:#493B2A;margin-bottom:20px;">
            {{ request('aksi') === 'edit' ? 'Edit Kategori Aset' : 'Tambah Kategori Aset' }}
        </h3>

        <form
            action="{{ request('aksi') === 'edit' ? url('/admin/kategori/'.$kategori->id) : url('/admin/kategori') }}"
            method="POST"
            style="background:#FFFDF7;padding:22px;border-radius:12px;max-width:650px;"
        >
            @csrf

            @if(request('aksi') === 'edit')
                @method('PUT')
            @endif

            <div style="margin-bottom:18px;">
                <label style="display:block;margin-bottom:7px;color:#493B2A;">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}"
                    placeholder="Masukkan nama kategori"
                    required
                    style="width:100%;padding:11px;border:1px solid #D8C5A3;border-radius:8px;background:#FFFDF7;"
                >
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block;margin-bottom:7px;color:#493B2A;">
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    rows="4"
                    placeholder="Masukkan deskripsi kategori"
                    style="width:100%;padding:11px;border:1px solid #D8C5A3;border-radius:8px;background:#FFFDF7;"
                >{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
            </div>

            <button type="submit" class="btn-kategori">
                Simpan
            </button>

            <a href="{{ url('/admin/dashboard?halaman=kategori') }}"
               class="btn-kategori"
               style="background:#8B795F;">
                Batal
            </a>
        </form>

    @else

        <div class="kategori-toolbar">
            <form action="{{ url('/admin/dashboard') }}" method="GET"
                  class="kategori-search">
                <input type="hidden" name="halaman" value="kategori">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama kategori..."
                >

                <button type="submit" class="btn-kategori">
                    Cari
                </button>

                <a href="{{ url('/admin/dashboard?halaman=kategori') }}"
                   class="btn-kategori"
                   style="background:#8B795F;">
                    Reset
                </a>
            </form>

            <a href="{{ url('/admin/dashboard?halaman=kategori&aksi=tambah') }}"
               class="btn-kategori">
                + Tambah Kategori
            </a>
        </div>

        <div class="tabel-kategori-scroll">
            <table class="tabel-kategori">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Aset</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kategoris as $item)
                        <tr>
                            <td>{{ $kategoris->firstItem() + $loop->index }}</td>
                            <td>{{ $item->nama_kategori }}</td>
                            <td class="kategori-deskripsi">
                                {{ $item->deskripsi ?: '-' }}
                            </td>
                            <td>{{ $item->asets_count }}</td>
                            <td>
                                <a
                                    href="{{ url('/admin/dashboard?halaman=kategori&aksi=edit&id='.$item->id) }}"
                                    class="btn-edit-kategori"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ url('/admin/kategori/'.$item->id) }}"
                                    method="POST"
                                    style="display:inline;"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-hapus-kategori">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:25px;">
                                Belum ada data kategori aset.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $kategoris->links() }}
        </div>

    @endif
</div>
