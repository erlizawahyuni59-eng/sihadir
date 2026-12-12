<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Absensi</title>
</head>

<body style="font-family:Arial; background:#f1f5f9; padding:30px;">

<div style="background:white; padding:25px; border-radius:10px; max-width:600px;">

    <h2>Tambah Data Absensi</h2>

    <form action="{{ route('absensi.store') }}" method="POST">

        @csrf

        <p>Nama Siswa</p>
        <select name="siswa_id" required>
            <option value="">Pilih Siswa</option>

            @foreach($siswa as $item)
                <option value="{{ $item->id }}">
                    {{ $item->nama_siswa }}
                </option>
            @endforeach
        </select>

        <p>Tanggal Absensi</p>
        <input type="date" name="tanggal" required>

        <p>Status Kehadiran</p>
        <select name="status" required>
            <option value="">Pilih Status</option>
            <option value="Hadir">Hadir</option>
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
            <option value="Alpa">Alpa</option>
        </select>

        <p>Keterangan</p>
        <textarea name="keterangan" rows="4"></textarea>

        <br><br>

        <button type="submit">Simpan Absensi</button>

        <a href="{{ route('absensi.index') }}">Kembali</a>

    </form>

</div>

</body>
</html>