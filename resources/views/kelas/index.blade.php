<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Kelas - SIHADIR</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f4f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            max-width: 1100px;
            margin: auto;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        h2 {
            color: #263c8f;
            margin-bottom: 25px;
        }

        .tambah {
            display: inline-block;
            background: #263c8f;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #263c8f;
            color: white;
            padding: 13px;
        }

        td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #f5f6fa;
        }

        .edit {
            background: orange;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
        }

        .hapus {
            background: red;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .pesan {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-top: 15px;
        }

        .kembali {
            display: inline-block;
            margin-top: 20px;
            color: #263c8f;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>DATA KELAS</h2>

    <a href="{{ url('/kelas/create') }}" class="tambah">
        + Tambah Data Kelas
    </a>

    @if(session('success'))
        <div class="pesan">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="pesan">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Jurusan</th>
                <th>Wali Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($kelas as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->nama_kelas }}</td>

                    <td>{{ $item->jurusan }}</td>

                    <td>{{ $item->wali_kelas }}</td>

                    <td>

                        <a href="{{ url('/kelas/' . $item->id . '/edit') }}"
                           class="edit">
                            Edit
                        </a>

                        <form action="{{ url('/kelas/' . $item->id) }}"
                              method="POST"
                              style="display:inline;">

                            @csrf

                            @method('DELETE')

                            <button type="submit"
                                    class="hapus"
                                    onclick="return confirm('Apakah kamu yakin ingin menghapus data ini?')">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" style="text-align:center;">
                        Belum ada data kelas.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <a href="{{ url('/dashboard') }}" class="kembali">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>