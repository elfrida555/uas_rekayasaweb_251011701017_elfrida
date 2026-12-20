
<div class="form-aset">
    <style>
        .form-aset {
            background: #FFFDF7;
            padding: 25px;
            border-radius: 15px;
            color: #493B2A;
        }
        .form-aset h2 { margin-top: 0; }
        .form-aset .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }
        .form-aset .field { margin-bottom: 16px; }
        .form-aset label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }
        .form-aset input, .form-aset select, .form-aset textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            border: 1px solid #DCCBAA;
            border-radius: 8px;
            background: #FFFEFA;
            color: #493B2A;
        }
        .form-aset .btn-simpan {
            background: #B89562;
            color: white;
            border: 0;
            padding: 11px 20px;
            border-radius: 8px;
            cursor: pointer;
        }
        .form-aset .btn-kembali {
            display: inline-block;
            margin-left: 8px;
            color: #78664E;
            text-decoration: none;
        }
        .form-aset .foto-lama {
            width: 130px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 8px;
        }
        @media(max-width:650px) {
            .form-aset .form-grid { grid-template-columns: 1fr; }
        }
    </style>

    <h2>{{ isset($aset) && $aset ? 'Edit Data Aset' : 'Tambah Aset Baru' }}</h2>
    <p>Lengkapi informasi aset kampus di bawah ini.</p>

    @if($errors->any())
        <div style="color:#A33;margin-bottom:15px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form
        action="{{ isset($aset) && $aset ? url('/admin/aset/'.$aset->id) : url('/admin/aset') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @if(isset($aset) && $aset)
            @method('PUT')
        @endif

        <div class="form-grid">
            <div class="field">
                <label>Kode Aset</label>
                <input type="text" name="kode_aset"
                    value="{{ old('kode_aset', $aset->kode_aset ?? '') }}"
                    placeholder="Contoh: AST001" required>
            </div>

            <div class="field">
                <label>Nama Aset</label>
                <input type="text" name="nama_aset"
                    value="{{ old('nama_aset', $aset->nama_aset ?? '') }}"
                    placeholder="Nama barang" required>
            </div>

            <div class="field">
                <label>Kategori</label>
                <select name="kategori_aset_id" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}"
                            @selected(old('kategori_aset_id', $aset->kategori_aset_id ?? '') == $kategori->id)>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Lokasi</label>
                <select name="lokasi_id" required>
                    <option value="">Pilih Lokasi</option>
                    @foreach($lokasis as $lokasi)
                        <option value="{{ $lokasi->id }}"
                            @selected(old('lokasi_id', $aset->lokasi_id ?? '') == $lokasi->id)>
                            {{ $lokasi->nama_lokasi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Kondisi</label>
                <select name="kondisi" required>
                    <option value="baik" @selected(old('kondisi', $aset->kondisi ?? 'baik') == 'baik')>Baik</option>
                    <option value="rusak" @selected(old('kondisi', $aset->kondisi ?? '') == 'rusak')>Rusak</option>
                </select>
            </div>

            <div class="field">
                <label>Status</label>
                <select name="status" required>
                    <option value="tersedia" @selected(old('status', $aset->status ?? 'tersedia') == 'tersedia')>Tersedia</option>
                    <option value="dipinjam" @selected(old('status', $aset->status ?? '') == 'dipinjam')>Dipinjam</option>
                    <option value="rusak" @selected(old('status', $aset->status ?? '') == 'rusak')>Rusak</option>
                </select>
            </div>
        </div>

        <div class="field">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                placeholder="Keterangan aset">{{ old('deskripsi', $aset->deskripsi ?? '') }}</textarea>
        </div>

        <div class="field">
            <label>Foto Aset</label>

            @if(isset($aset) && $aset && $aset->foto)
                <div>
                    <img class="foto-lama"
                        src="{{ asset('storage/'.$aset->foto) }}"
                        alt="Foto aset saat ini">
                </div>
                <small>Foto saat ini. Pilih foto baru jika ingin menggantinya.</small>
            @endif

            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
            <small>Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
        </div>

        <button type="submit" class="btn-simpan">Simpan Data</button>
        <a href="{{ url('/admin/dashboard?halaman=aset') }}" class="btn-kembali">Kembali</a>
    </form>
</div>
