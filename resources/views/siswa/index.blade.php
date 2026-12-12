<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SIHADIR</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f1f5fb;
            color: #26344a;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            background: #263c8f;
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0 0 8px;
        }

        .header p {
            margin: 0;
            color: #e0e7ff;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            overflow-x: auto;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-dashboard {
            background: white;
            color: #263c8f;
        }

        .btn-tambah {
            background: #263c8f;
            color: white;
        }

        .btn-edit {
            background: #f0ad4e;
            color: white;
        }

        .btn-hapus {
            background: #dc3545;
            color: white;
        }

        .alert {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #263c8f;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #e5eaf2;
        }

        tr:hover {
            background: #f5f8ff;
        }

        .foto {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 8px;
        }

        .aksi {
            display: flex;
            gap: 6px;
        }

        .aksi form {
            margin: 0;
        }

        .pagination {
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Data Siswa</h2>
        <p>Sistem Informasi Kehadiran Siswa (SIHADIR)</p>
        <br>
        <a href="{{ url('/dashboard') }}" class="btn btn-dashboard">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="card">

        <div class="toolbar">
            <h3>Daftar Siswa</h3>

            <a href="{{ url('/siswa/create') }}" class="btn btn-tambah">
                + Tambah Siswa
            </a>
        </div>

        @if (session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($siswa as $item)
                    <tr>
                        <td>{{ $siswa->firstItem() + $loop->index }}</td>

                        <td>
                            @if ($item->foto)
                                <img
                                    src="{{ asset('storage/' . $item->foto) }}"
                                    class="foto"
                                    alt="Foto siswa">
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $item->nis }}</td>
                        <td>{{ $item->nama_siswa }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>

                        <td>
                            <div class="aksi">
                                <a href="{{ url('/siswa/' . $item->id . '/edit') }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ url('/siswa/' . $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-hapus">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;">
                            Belum ada data siswa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $siswa->links() }}
        </div>

    </div>
</div>

</body>
</html>