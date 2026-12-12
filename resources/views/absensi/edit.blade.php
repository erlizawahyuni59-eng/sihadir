<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Absensi</title>
</head>

<body style="font-family:Arial; background:#f1f5f9; padding:30px;">

<div style="background:white; padding:25px; border-radius:10px; max-width:600px;">

    <h2>Edit Data Absensi</h2>

    <form action="{{ route('absensi.update', $absensi->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <p>Nama Siswa</p>
        <select name="siswa_id" required>
            @foreach($siswa as $item)
                <option value="{{ $item->id }}"
                    {{ $absensi->siswa_id == $item->id ? 'selected' : '' }}>
                    {{ $item->nama_siswa }}
                </option>
            @endforeach
        </select>

        <p>Tanggal Absensi</p>
        <input type="date" name="tanggal"
               value="{{ $absensi->tanggal }}" required>

        <p>Status Kehadiran</p>
        <select name="status" required>
            @foreach(['Hadir', 'Izin', 'Sakit', 'Alpa'] as $status)
                <option value="{{ $status }}"
                    {{ $absensi->status == $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>

        <p>Keterangan</p>
        <textarea name="keterangan" rows="4">{{ $absensi->keterangan }}</textarea>

        <br><br>

        <button type="submit">Update Absensi</button>

        <a href="{{ route('absensi.index') }}">Kembali</a>

    </form>

</div>

</body>
</html>