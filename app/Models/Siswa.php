<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Absensi;
use App\Models\Kelas;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';

    protected $fillable = [
        'nis',
        'nama_siswa',
        'jenis_kelamin',
        'alamat',
        'kelas_id',
        'foto'
    ];

    // Relasi siswa dengan absensi
    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }

    // Relasi siswa dengan kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}