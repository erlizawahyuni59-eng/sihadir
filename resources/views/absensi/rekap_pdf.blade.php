<!DOCTYPE html>
<html>
<head>
    <title>Rekap Kehadiran Siswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #263c8f;
            color: white;
            padding: 10px;
        }

        td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }
    </style>
</head>

<body>

    <h2>REKAPITULASI KEHADIRAN SISWA</h2>

    <p>Sistem Informasi Kehadiran Siswa</p>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpa</th>
                <th>Total</th>
                <th>Persentase</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($rekap as $index => $item)

                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['nama_siswa'] }}</td>
                    <td>{{ $item['hadir'] }}</td>
                    <td>{{ $item['izin'] }}</td>
                    <td>{{ $item['sakit'] }}</td>
                    <td>{{ $item['alpa'] }}</td>
                    <td>{{ $item['total'] }}</td>
                    <td>{{ $item['persentase'] }}%</td>
                </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>