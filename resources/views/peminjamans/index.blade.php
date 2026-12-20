
<div style="background:#FFFDF7;padding:25px;border-radius:14px;border:1px solid #E9D8B5;">

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
        <div>
            <h2 style="color:#493B2A;margin-bottom:6px;">Data Peminjaman</h2>
            <p style="color:#8B795F;font-size:13px;">Kelola pengajuan peminjaman aset kampus.</p>
        </div>
    </div>

    <form action="{{ url('/admin/dashboard') }}" method="GET"
          style="display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap;">
        <input type="hidden" name="halaman" value="peminjaman">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama peminjam atau aset..."
               style="flex:1;min-width:200px;padding:11px;border:1px solid #D8C6A5;border-radius:8px;">

        <button type="submit"
                style="background:#B89562;color:white;border:0;padding:11px 20px;border-radius:8px;cursor:pointer;">
            Cari
        </button>
    </form>

    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;min-width:950px;color:#493B2A;">
            <thead>
                <tr style="background:#F1E5CC;">
                    <th style="padding:13px;text-align:left;">No</th>
                    <th style="padding:13px;text-align:left;">Peminjam</th>
                    <th style="padding:13px;text-align:left;">Nama Aset</th>
                    <th style="padding:13px;text-align:left;">Tanggal Pinjam</th>
                    <th style="padding:13px;text-align:left;">Tanggal Kembali</th>
                    <th style="padding:13px;text-align:left;">Keperluan</th>
                    <th style="padding:13px;text-align:left;">Status</th>
                    <th style="padding:13px;text-align:left;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($peminjamans as $index => $peminjaman)
                    <tr style="border-bottom:1px solid #E9D8B5;">
                        <td style="padding:13px;">
                            {{ $peminjamans->firstItem() + $index }}
                        </td>

                        <td style="padding:13px;">
                            {{ $peminjaman->user->name ?? '-' }}
                        </td>

                        <td style="padding:13px;">
                            {{ $peminjaman->aset->nama_aset ?? '-' }}
                        </td>

                        <td style="padding:13px;">
                            {{ $peminjaman->tanggal_pinjam
                                ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td style="padding:13px;">
                            {{ $peminjaman->tanggal_kembali
                                ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td style="padding:13px;">
                            {{ $peminjaman->keperluan }}
                        </td>

                        <td style="padding:13px;">
                            @if($peminjaman->status === 'menunggu')
                                <span style="background:#FFF0C2;color:#8A641F;padding:6px 10px;border-radius:20px;font-size:12px;">
                                    Menunggu
                                </span>
                            @elseif($peminjaman->status === 'disetujui')
                                <span style="background:#E1F1DF;color:#367343;padding:6px 10px;border-radius:20px;font-size:12px;">
                                    Disetujui
                                </span>
                            @elseif($peminjaman->status === 'ditolak')
                                <span style="background:#F8E1DC;color:#A6533C;padding:6px 10px;border-radius:20px;font-size:12px;">
                                    Ditolak
                                </span>
                            @else
                                {{ ucfirst($peminjaman->status) }}
                            @endif
                        </td>

                        <td style="padding:13px;">
                            @if($peminjaman->status === 'menunggu')

                                <div style="display:flex;gap:7px;flex-wrap:wrap;">

                                    <form action="{{ route('admin.peminjaman.status', $peminjaman->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="disetujui">

                                        <button type="submit"
                                                style="background:#63845B;color:white;border:0;padding:8px 11px;border-radius:7px;cursor:pointer;">
                                            Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.peminjaman.status', $peminjaman->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="ditolak">

                                        <button type="submit"
                                                style="background:#A6533C;color:white;border:0;padding:8px 11px;border-radius:7px;cursor:pointer;">
                                            Tolak
                                        </button>
                                    </form>

                                </div>

                            @else
                                <span style="color:#8B795F;font-size:12px;">Sudah diproses</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="padding:25px;text-align:center;color:#8B795F;">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $peminjamans->links() }}
    </div>

</div>