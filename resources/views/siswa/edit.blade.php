<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>
</head>
<body>

    <h2>Edit Data Siswa</h2>

    <form action="{{ url('/siswa/' . $siswa->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p>NIS</p>
        <input type="text" name="nis" value="{{ $siswa->nis }}" required>

        <p>Nama Siswa</p>
        <input type="text" name="nama_siswa" value="{{ $siswa->nama_siswa }}" required>

        <p>Jenis Kelamin</p>
        <select name="jenis_kelamin" required>
            <option value="Laki-laki" {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <p>Alamat</p>
        <textarea name="alamat" required>{{ $siswa->alamat }}</textarea>

        <p>Kelas</p>
        <select name="kelas_id" required>
            @foreach ($kelas as $k)
                <option value="{{ $k->id }}" {{ $siswa->kelas_id == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kelas }}
                </option>
            @endforeach
        </select>

        <p>Foto Siswa Saat Ini</p>

        @if ($siswa->foto)
            <img src="{{ asset('storage/' . $siswa->foto) }}" width="120" alt="Foto siswa">
        @else
            <p>Belum ada foto.</p>
        @endif

        <p>Ganti Foto Siswa</p>
        <input type="file" name="foto" accept="image/*">

        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ url('/siswa') }}">Kembali</a>
    </form>

</body>
</html>