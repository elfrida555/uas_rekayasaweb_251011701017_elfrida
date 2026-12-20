
<div>
    <style>
        .perawatan-container {
            background: #FFFDF7;
            padding: 25px;
            border: 1px solid #E9D8B5;
            border-radius: 15px;
            color: #493B2A;
        }

        .perawatan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .perawatan-header h2 {
            font-size: 20px;
        }

        .btn-tambah-perawatan {
            background: #B89562;
            color: white;
            border: none;
            padding: 11px 17px;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-tambah-perawatan:hover {
            background: #967347;
        }

        .form-perawatan {
            background: #F8F1DF;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: 1px solid #E9D8B5;
        }

        .form-perawatan h3 {
            margin-bottom: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .form-perawatan label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .form-perawatan input,
        .form-perawatan select,
        .form-perawatan textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #D8C6A5;
            border-radius: 7px;
            background: #FFFDF7;
            color: #493B2A;
            outline: none;
        }

        .form-perawatan textarea {
            min-height: 85px;
            resize: vertical;
        }

        .form-full {
            grid-column: 1 / -1;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 18px;
        }

        .btn-simpan-perawatan {
            background: #493B2A;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        .btn-batal-perawatan {
            background: #D8C6A5;
            color: #493B2A;
            padding: 11px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
        }

        .perawatan-search {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .perawatan-search input {
            flex: 1;
            min-width: 0;
            padding: 11px;
            border: 1px solid #D8C6A5;
            border-radius: 8px;
            background: #FFFDF7;
        }

        .perawatan-search button {
            background: #B89562;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .table-perawatan-wrapper {
            overflow-x: auto;
        }

        .table-perawatan {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
            font-size: 13px;
        }

        .table-perawatan th {
            background: #493B2A;
            color: white;
            padding: 13px 11px;
            text-align: left;
        }

        .table-perawatan td {
            padding: 13px 11px;
            border-bottom: 1px solid #E9D8B5;
            vertical-align: top;
        }

        .table-perawatan tr:hover td {
            background: #FBF6EA;
        }

        .kondisi-baik {
            color: #47764A;
            font-weight: bold;
        }

        .kondisi-rusak {
            color: #A6533C;
            font-weight: bold;
        }

        .kosong-perawatan {
            text-align: center;
            padding: 30px !important;
            color: #8B795F;
        }

        .pagination-perawatan {
            margin-top: 20px;
        }

        @media(max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-full {
                grid-column: auto;
            }
        }
    </style>

    @php
        $tambah = request('aksi') === 'tambah';
    @endphp

    <div class="perawatan-container">

        <div class="perawatan-header">
            <div>
                <h2>🛠️ Riwayat Perawatan Aset</h2>
                <p style="color:#8B795F;font-size:13px;margin-top:7px;">
                    Catatan pemeliharaan dan perubahan kondisi aset kampus.
                </p>
            </div>

            <a class="btn-tambah-perawatan"
               href="{{ url('/admin/dashboard?halaman=perawatan&aksi=tambah') }}">
                + Tambah Perawatan
            </a>
        </div>

        {{-- FORM TAMBAH PERAWATAN --}}
        @if($tambah)

            <form class="form-perawatan"
                  action="{{ route('admin.perawatan.store') }}"
                  method="POST">

                @csrf

                <h3>Form Tambah Perawatan</h3>

                <div class="form-grid">

                    <div>
                        <label>Pilih Aset</label>
                        <select name="aset_id" required>
                            <option value="">-- Pilih Aset --</option>

                            @foreach($asets as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('aset_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->kode_aset }} - {{ $item->nama_aset }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Tanggal Perawatan</label>
                        <input type="date"
                               name="tanggal_perawatan"
                               value="{{ old('tanggal_perawatan', date('Y-m-d')) }}"
                               required>
                    </div>

                    <div>
                        <label>Kondisi Sebelum</label>
                        <select name="kondisi_sebelum" required>
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="baik" {{ old('kondisi_sebelum') === 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="rusak" {{ old('kondisi_sebelum') === 'rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                    </div>

                    <div>
                        <label>Kondisi Sesudah</label>
                        <select name="kondisi_sesudah" required>
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="baik" {{ old('kondisi_sesudah') === 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="rusak" {{ old('kondisi_sesudah') === 'rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                    </div>

                    <div>
                        <label>Biaya Perawatan (Rp)</label>
                        <input type="number"
                               name="biaya"
                               min="0"
                               step="0.01"
                               value="{{ old('biaya', 0) }}"
                               required>
                    </div>

                    <div class="form-full">
                        <label>Deskripsi Perawatan</label>
                        <textarea name="deskripsi"
                                  placeholder="Contoh: Perbaikan komputer dan penggantian keyboard..."
                                  required>{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="form-full">
                        <label>Catatan Tambahan</label>
                        <textarea name="catatan"
                                  placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-simpan-perawatan">
                        Simpan Perawatan
                    </button>

                    <a href="{{ url('/admin/dashboard?halaman=perawatan') }}"
                       class="btn-batal-perawatan">
                        Batal
                    </a>
                </div>
            </form>

        @endif

        {{-- PENCARIAN --}}
        <form action="{{ url('/admin/dashboard') }}"
              method="GET"
              class="perawatan-search">

            <input type="hidden" name="halaman" value="perawatan">

            <input type="text"
                   name="search"
                   placeholder="Cari nama aset, kode aset, atau deskripsi..."
                   value="{{ request('search') }}">

            <button type="submit">Cari</button>
        </form>

        {{-- TABEL RIWAYAT PERAWATAN --}}
        <div class="table-perawatan-wrapper">
            <table class="table-perawatan">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Aset</th>
                        <th>Tanggal</th>
                        <th>Deskripsi Perawatan</th>
                        <th>Kondisi Sebelum</th>
                        <th>Kondisi Sesudah</th>
                        <th>Biaya</th>
                        <th>Petugas</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($perawatans as $index => $perawatan)
                        <tr>
                            <td>{{ $perawatans->firstItem() + $index }}</td>

                            <td>
                                <strong>{{ $perawatan->aset->nama_aset ?? '-' }}</strong>
                                <br>
                                <small style="color:#8B795F;">
                                    {{ $perawatan->aset->kode_aset ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($perawatan->tanggal_perawatan)->format('d-m-Y') }}
                            </td>

                            <td>{{ $perawatan->deskripsi }}</td>

                            <td>
                                <span class="{{ $perawatan->kondisi_sebelum === 'baik' ? 'kondisi-baik' : 'kondisi-rusak' }}">
                                    {{ ucfirst($perawatan->kondisi_sebelum) }}
                                </span>
                            </td>

                            <td>
                                <span class="{{ $perawatan->kondisi_sesudah === 'baik' ? 'kondisi-baik' : 'kondisi-rusak' }}">
                                    {{ ucfirst($perawatan->kondisi_sesudah) }}
                                </span>
                            </td>

                            <td>
                                Rp {{ number_format($perawatan->biaya, 0, ',', '.') }}
                            </td>

                            <td>{{ $perawatan->user->name ?? 'Admin' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="kosong-perawatan">
                                Belum ada riwayat perawatan aset.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-perawatan">
            {{ $perawatans->links() }}
        </div>

    </div>
</div>
