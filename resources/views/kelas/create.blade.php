<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kelas</title>
</head>

<body>

<h2>Tambah Data Kelas</h2>

<form action="{{ route('kelas.store') }}" method="POST">

    @csrf

    <label>Nama Kelas</label><br>
    <input type="text" name="nama_kelas" required>
    <br><br>

    <label>Jurusan</label><br>
    <input type="text" name="jurusan" required>
    <br><br>

    <label>Wali Kelas</label><br>
    <input type="text" name="wali_kelas">
    <br><br>

    <button type="submit">Simpan</button>

    <a href="{{ route('kelas.index') }}">Kembali</a>

</form>

</body>
</html>