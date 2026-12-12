<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Data Kelas - SIHADIR</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f4f9;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        h2 {
            color: #263c8f;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background: #263c8f;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            margin-top: 20px;
            cursor: pointer;
        }

        .kembali {
            color: #263c8f;
            text-decoration: none;
            margin-left: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>EDIT DATA KELAS</h2>

    <form action="{{ url('/kelas/' . $kelas->getKey()) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Nama Kelas</label>

        <input type="text"
               name="nama_kelas"
               value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
               required>

        <label>Jurusan</label>

        <input type="text"
               name="jurusan"
               value="{{ old('jurusan', $kelas->jurusan) }}"
               required>

        <label>Wali Kelas</label>

        <input type="text"
               name="wali_kelas"
               value="{{ old('wali_kelas', $kelas->wali_kelas) }}">

        <button type="submit">
            Simpan Perubahan
        </button>

        <a href="{{ url('/kelas') }}" class="kembali">
            Kembali
        </a>

    </form>

</div>

</body>
</html>