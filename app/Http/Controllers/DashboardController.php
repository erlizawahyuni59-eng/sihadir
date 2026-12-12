<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Absensi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();

        $totalKelas = Kelas::count();

        $totalAbsensi = Absensi::count();

        $totalHadir = Absensi::where('status', 'Hadir')->count();

        $totalIzin = Absensi::where('status', 'Izin')->count();

        $totalSakit = Absensi::where('status', 'Sakit')->count();

        $totalAlpa = Absensi::where('status', 'Alpa')->count();

        return view('dashboard', compact(
            'totalSiswa',
            'totalKelas',
            'totalAbsensi',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpa'
        ));
    }
}