<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kehadiran Siswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 30px;
        }

        h2, h3, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #dce6f7;
        }

        .judul {
            margin-bottom: 5px;
        }

        .ttd {
            text-align: right;
            margin-top: 40px;
        }
    </style>
</head>

<body>

    <h2 class="judul">LAPORAN KEHADIRAN SISWA</h2>
    <h3>SISTEM INFORMASI KEHADIRAN SISWA (SIHADIR)</h3>

    <p>Tahun Pelajaran {{ date('Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Tanggal</th>
                <th>Status Kehadiran</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($absensi as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $item->siswa->nama_siswa ?? '-' }}
                    </td>

                    <td>
                        {{ $item->tanggal }}
                    </td>

                    <td>
                        {{ $item->status }}
                    </td>

                    <td>
                        {{ $item->keterangan ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        Belum ada data absensi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd">
        <p>
            Bukittinggi, {{ date('d-m-Y') }}<br><br><br><br>
            Admin SIHADIR
        </p>
    </div>

</body>
</html>