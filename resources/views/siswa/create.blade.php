<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Siswa</title>
</head>
<body>

    <h2>Tambah Data Siswa</h2>

    <form action="{{ url('/siswa') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <p>NIS</p>
        <input type="text" name="nis" required>

        <p>Nama Siswa</p>
        <input type="text" name="nama_siswa" required>

        <p>Jenis Kelamin</p>
        <select name="jenis_kelamin" required>
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <p>Alamat</p>
        <textarea name="alamat" required></textarea>

        <p>Kelas</p>
        <select name="kelas_id" required>
            <option value="">-- Pilih Kelas --</option>
            @foreach ($kelas as $k)
                <option value="{{ $k->id }}">
                    {{ $k->nama_kelas }}
                </option>
            @endforeach
        </select>

        <p>Foto Siswa</p>
        <input type="file" name="foto" accept="image/*">

        <br><br>

        <button type="submit">Simpan</button>
        <a href="{{ url('/siswa') }}">Kembali</a>
    </form>

</body>
</html>