<x-app-layout>

    <div style="background:#f1f4f9; min-height:100vh; padding:30px;">

        <h1 style="font-size:28px; font-weight:bold; color:#263c8f;">
            DASHBOARD SIHADIR
        </h1>

        <p style="color:#666; margin-bottom:25px;">
            Sistem Informasi Kehadiran Siswa Berbasis Web
        </p>

        <div style="background:#263c8f; color:white;
                    padding:25px; border-radius:12px;
                    margin-bottom:25px;">

            <h2 style="font-size:23px; font-weight:bold;">
                Selamat Datang di SIHADIR!
            </h2>

            <p style="margin-top:10px;">
                Kelola data siswa, kelas, absensi, dan laporan
                kehadiran dengan mudah melalui sistem ini.
            </p>

        </div>

        <h2 style="font-size:20px; font-weight:bold;
                   color:#263c8f; margin-bottom:15px;">
            Ringkasan Data
        </h2>

        <div style="display:grid;
                    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
                    gap:18px;">

            <div style="background:white; padding:22px;
                        border-radius:10px; border-left:6px solid #263c8f;">

                <h3>Total Siswa</h3>

                <p style="font-size:30px; font-weight:bold;">
                    {{ $totalSiswa }}
                </p>

            </div>

            <div style="background:white; padding:22px;
                        border-radius:10px; border-left:6px solid #17a2b8;">

                <h3>Total Kelas</h3>

                <p style="font-size:30px; font-weight:bold;">
                    {{ $totalKelas }}
                </p>

            </div>

            <div style="background:white; padding:22px;
                        border-radius:10px; border-left:6px solid #28a745;">

                <h3>Total Absensi</h3>

                <p style="font-size:30px; font-weight:bold;">
                    {{ $totalAbsensi }}
                </p>

            </div>

            <div style="background:white; padding:22px;
                        border-radius:10px; border-left:6px solid #198754;">

                <h3>Hadir</h3>

                <p style="font-size:30px; font-weight:bold;">
                    {{ $totalHadir }}
                </p>

            </div>

            <div style="background:white; padding:22px;
                        border-radius:10px; border-left:6px solid #ffc107;">

                <h3>Izin</h3>

                <p style="font-size:30px; font-weight:bold;">
                    {{ $totalIzin }}
                </p>

            </div>

            <div style="background:white; padding:22px;
                        border-radius:10px; border-left:6px solid #17a2b8;">

                <h3>Sakit</h3>

                <p style="font-size:30px; font-weight:bold;">
                    {{ $totalSakit }}
                </p>

            </div>

            <div style="background:white; padding:22px;
                        border-radius:10px; border-left:6px solid #dc3545;">

                <h3>Alpa</h3>

                <p style="font-size:30px; font-weight:bold;">
                    {{ $totalAlpa }}
                </p>

            </div>

        </div>

        <h2 style="font-size:20px; font-weight:bold;
                   color:#263c8f; margin-top:30px; margin-bottom:15px;">
            Menu Utama
        </h2>

        <div style="display:flex; flex-wrap:wrap; gap:15px;">

            <a href="{{ url('/siswa') }}"
               style="background:#263c8f; color:white;
                      padding:15px 22px; border-radius:8px;
                      text-decoration:none;">
                Data Siswa
            </a>

            <a href="{{ url('/kelas') }}"
               style="background:#198754; color:white;
                      padding:15px 22px; border-radius:8px;
                      text-decoration:none;">
                Data Kelas
            </a>

            <a href="{{ url('/absensi') }}"
               style="background:#0d6efd; color:white;
                      padding:15px 22px; border-radius:8px;
                      text-decoration:none;">
                Data Absensi
            </a>

            <a href="{{ url('/laporan-absensi') }}"
               style="background:#dc3545; color:white;
                      padding:15px 22px; border-radius:8px;
                      text-decoration:none;">
                Laporan Absensi PDF

            </a>
          <a href="{{ route('absensi.rekap') }}"
             style="background:#6f42c1; color:white;
                     padding:15px 22px; border-radius:8px;
                     text-decoration:none; display:inline-block;">
                 Rekap Kehadiran
</a>

        </div>

    </div>

</x-app-layout>