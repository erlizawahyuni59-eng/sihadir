<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;

class AbsensiController extends Controller
{
    // Menampilkan data absensi
    public function index(Request $request)
    {
        $query = Absensi::with('siswa');

        if ($request->filled('search')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('nama_siswa', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $absensi = $query->orderBy('tanggal', 'desc')
                         ->paginate(10)
                         ->withQueryString();

        return view('absensi.index', compact('absensi'));
    }

    // Form tambah absensi
    public function create()
    {
        $siswa = Siswa::all();

        return view('absensi.create', compact('siswa'));
    }

    // Menyimpan absensi
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan' => 'nullable|string'
        ]);

        Absensi::create($request->only([
            'siswa_id',
            'tanggal',
            'status',
            'keterangan'
        ]));

        return redirect('/absensi')
            ->with('success', 'Data absensi berhasil ditambahkan!');
    }

    // Form edit absensi
    public function edit($id)
    {
        $absensi = Absensi::findOrFail($id);
        $siswa = Siswa::all();

        return view('absensi.edit', compact('absensi', 'siswa'));
    }

    // Memperbarui absensi
    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan' => 'nullable|string'
        ]);

        $absensi = Absensi::findOrFail($id);

        $absensi->update($request->only([
            'siswa_id',
            'tanggal',
            'status',
            'keterangan'
        ]));

        return redirect('/absensi')
            ->with('success', 'Data absensi berhasil diperbarui!');
    }

    // Menghapus absensi
    public function destroy($id)
    {
        $absensi = Absensi::findOrFail($id);

        $absensi->delete();

        return redirect('/absensi')
            ->with('success', 'Data absensi berhasil dihapus!');
    }

    // Laporan absensi PDF
    public function laporan()
    {
        $absensi = Absensi::with('siswa')
            ->orderBy('tanggal', 'desc')
            ->get();

        $pdf = Pdf::loadView('absensi.laporan', compact('absensi'));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-absensi-siswa.pdf');
    }

    // Menampilkan rekapitulasi kehadiran
    public function rekap()
    {
        $siswa = Siswa::with('absensis')->get();

        $rekap = $siswa->map(function ($item) {

            $hadir = $item->absensis->where('status', 'Hadir')->count();
            $izin = $item->absensis->where('status', 'Izin')->count();
            $sakit = $item->absensis->where('status', 'Sakit')->count();
            $alpa = $item->absensis->where('status', 'Alpa')->count();

            $total = $hadir + $izin + $sakit + $alpa;

            $persentase = $total > 0
                ? round(($hadir / $total) * 100, 2)
                : 0;

            return [
                'nama_siswa' => $item->nama_siswa,
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'alpa' => $alpa,
                'total' => $total,
                'persentase' => $persentase
            ];
        });

        return view('absensi.rekap', compact('rekap'));
    }

    // Mencetak rekapitulasi PDF
    public function cetakRekap()
    {
        $siswa = Siswa::with('absensis')->get();

        $rekap = $siswa->map(function ($item) {

            $hadir = $item->absensis->where('status', 'Hadir')->count();
            $izin = $item->absensis->where('status', 'Izin')->count();
            $sakit = $item->absensis->where('status', 'Sakit')->count();
            $alpa = $item->absensis->where('status', 'Alpa')->count();

            $total = $hadir + $izin + $sakit + $alpa;

            $persentase = $total > 0
                ? round(($hadir / $total) * 100, 2)
                : 0;

            return [
                'nama_siswa' => $item->nama_siswa,
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'alpa' => $alpa,
                'total' => $total,
                'persentase' => $persentase
            ];
        });

        $pdf = Pdf::loadView('absensi.rekap_pdf', compact('rekap'));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('rekap-kehadiran-siswa.pdf');
    }
}