<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PersonalTrainer;
use App\Models\Presensi;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans';

    protected $fillable = [
        'nama_lengkap',
        'jenis_kelamin',
        'tanggal_lahir',
        'nomor_telepon',
        'alamat',
        'jenis_membership',
        'tanggal_mulai_membership',
        'tanggal_berakhir_membership',
        'status_member',
    ];

    // Pelanggan Model
    public function trainer()
    {
        return $this->belongsTo(PersonalTrainer::class, 'trainer_id');  // Pastikan 'trainer_id' adalah kolom yang menghubungkan
    }

    // relasi ke presensi (jika perlu)
    public function presensi()
    {
        return $this->hasMany(Presensi::class);
    }
}
