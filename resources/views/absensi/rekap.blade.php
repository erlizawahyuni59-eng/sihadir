<x-app-layout>

    <div style="padding:30px;">

        <h2 style="font-size:26px; font-weight:bold; margin-bottom:20px;">
            REKAPITULASI KEHADIRAN SISWA
        </h2>

        <p style="margin-bottom:20px; color:#555;">
            Halaman ini menampilkan jumlah kehadiran setiap siswa.
        </p>

        <a href="{{ route('absensi.rekap.pdf') }}"
           style="background:#198754; color:white; padding:10px 18px;
           border-radius:6px; text-decoration:none; display:inline-block;
           margin-bottom:20px;">
            Cetak Rekap PDF
        </a>

        <div style="overflow-x:auto;">

            <table style="width:100%; border-collapse:collapse; background:white;">

                <thead>
                    <tr style="background:#263c8f; color:white;">
                        <th style="padding:12px;">No</th>
                        <th style="padding:12px;">Nama Siswa</th>
                        <th style="padding:12px;">Hadir</th>
                        <th style="padding:12px;">Izin</th>
                        <th style="padding:12px;">Sakit</th>
                        <th style="padding:12px;">Alpa</th>
                        <th style="padding:12px;">Total</th>
                        <th style="padding:12px;">Persentase</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($rekap as $index => $item)

                        <tr style="border-bottom:1px solid #ddd; text-align:center;">

                            <td style="padding:12px;">
                                {{ $index + 1 }}
                            </td>

                            <td style="padding:12px; text-align:left;">
                                {{ $item['nama_siswa'] }}
                            </td>

                            <td style="padding:12px;">
                                {{ $item['hadir'] }}
                            </td>

                            <td style="padding:12px;">
                                {{ $item['izin'] }}
                            </td>

                            <td style="padding:12px;">
                                {{ $item['sakit'] }}
                            </td>

                            <td style="padding:12px;">
                                {{ $item['alpa'] }}
                            </td>

                            <td style="padding:12px;">
                                {{ $item['total'] }}
                            </td>

                            <td style="padding:12px;">
                                {{ $item['persentase'] }}%
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" style="padding:20px; text-align:center;">
                                Belum ada data siswa.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <br>

        <a href="{{ url('/dashboard') }}"
           style="background:#263c8f; color:white; padding:10px 18px;
           border-radius:6px; text-decoration:none;">
            Kembali ke Dashboard
        </a>

    </div>

</x-app-layout>