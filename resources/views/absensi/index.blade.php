<x-app-layout>

<div style="padding:30px; background:#f1f4f9; min-height:100vh;">

    <h2 style="font-size:26px; font-weight:bold; color:#263c8f;">
        DATA ABSENSI SISWA
    </h2>

    <p style="margin-bottom:20px;">
        Sistem Informasi Kehadiran Siswa
    </p>

    @if(session('success'))
        <div style="background:#d4edda; padding:12px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('absensi.create') }}"
       style="background:#263c8f; color:white; padding:10px 15px;
              border-radius:5px; text-decoration:none;">
        + Tambah Absensi
    </a>

    <a href="{{ url('/laporan-absensi') }}"
       style="background:#198754; color:white; padding:10px 15px;
              border-radius:5px; text-decoration:none; margin-left:5px;">
        Cetak PDF
    </a>

    <div style="background:white; padding:20px; margin-top:25px;
                border-radius:10px;">

        <h3 style="font-size:18px; font-weight:bold; margin-bottom:15px;">
            Pencarian dan Filter Absensi
        </h3>

        <form action="{{ url('/absensi') }}" method="GET"
              style="display:flex; flex-wrap:wrap; gap:12px;">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama siswa..."
                   style="padding:10px; border:1px solid #ccc; border-radius:5px;">

            <input type="date"
                   name="tanggal"
                   value="{{ request('tanggal') }}"
                   style="padding:10px; border:1px solid #ccc; border-radius:5px;">

            <select name="status"
                    style="padding:10px; border:1px solid #ccc; border-radius:5px;">

                <option value="">Semua Status</option>
                <option value="Hadir" {{ request('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                <option value="Izin" {{ request('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
                <option value="Sakit" {{ request('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                <option value="Alpa" {{ request('status') == 'Alpa' ? 'selected' : '' }}>Alpa</option>

            </select>

            <button type="submit"
                    style="background:#263c8f; color:white; padding:10px 18px;
                           border:none; border-radius:5px;">
                Cari
            </button>

            <a href="{{ url('/absensi') }}"
               style="background:#6c757d; color:white; padding:10px 18px;
                      border-radius:5px; text-decoration:none;">
                Reset
            </a>

        </form>

    </div>

    <div style="background:white; padding:20px; margin-top:20px;
                border-radius:10px; overflow-x:auto;">

        <table style="width:100%; border-collapse:collapse;">

            <thead>
                <tr style="background:#263c8f; color:white;">
                    <th style="padding:12px;">No</th>
                    <th style="padding:12px;">Nama Siswa</th>
                    <th style="padding:12px;">Tanggal</th>
                    <th style="padding:12px;">Status</th>
                    <th style="padding:12px;">Keterangan</th>
                    <th style="padding:12px;">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($absensi as $item)

                    <tr style="border-bottom:1px solid #ddd;">

                        <td style="padding:12px;">
                            {{ $absensi->firstItem() + $loop->index }}
                        </td>

                        <td style="padding:12px;">
                            {{ $item->siswa->nama_siswa ?? 'Siswa tidak ditemukan' }}
                        </td>

                        <td style="padding:12px;">
                            {{ $item->tanggal }}
                        </td>

                        <td style="padding:12px;">
                            {{ $item->status }}
                        </td>

                        <td style="padding:12px;">
                            {{ $item->keterangan }}
                        </td>

                        <td style="padding:12px;">

                            <a href="{{ route('absensi.edit', $item->id) }}"
                               style="background:orange; color:white; padding:7px;
                                      text-decoration:none; border-radius:4px;">
                                Edit
                            </a>

                            <form action="{{ route('absensi.destroy', $item->id) }}"
                                  method="POST" style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus absensi ini?')"
                                        style="background:red; color:white; padding:7px;
                                               border:none; border-radius:4px;">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" style="padding:20px; text-align:center;">
                            Data absensi belum tersedia.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div style="margin-top:20px;">
            {{ $absensi->links() }}
        </div>

    </div>

    <a href="{{ url('/dashboard') }}"
       style="display:inline-block; margin-top:20px; color:#263c8f;">
        ← Kembali ke Dashboard
    </a>

</div>

</x-app-layout>