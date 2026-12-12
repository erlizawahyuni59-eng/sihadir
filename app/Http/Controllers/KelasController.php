<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    // Menampilkan semua data kelas
    public function index()
    {
        $kelas = Kelas::latest()->paginate(10);

        return view('kelas.index', compact('kelas'));
    }

    // Menampilkan form tambah kelas
    public function create()
    {
        return view('kelas.create');
    }

    // Menyimpan data kelas
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'wali_kelas' => 'nullable|string|max:255',
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'jurusan' => $request->jurusan,
            'wali_kelas' => $request->wali_kelas,
        ]);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan!');
    }

    // Menampilkan form edit kelas
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);

        return view('kelas.edit', compact('kelas'));
    }

    // Memperbarui data kelas
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'wali_kelas' => 'nullable|string|max:255',
        ]);

        $kelas = Kelas::findOrFail($id);

        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'jurusan' => $request->jurusan,
            'wali_kelas' => $request->wali_kelas,
        ]);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui!');
    }

    // Menghapus data kelas
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);

        $kelas->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil dihapus!');
    }
}