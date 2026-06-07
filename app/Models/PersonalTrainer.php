<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalTrainer extends Model
{
    use HasFactory;
    protected $table = 'personal_trainers';
    protected $fillable = [
        'nama_lengkap',
        'jenis_kelamin',
        'tanggal_lahir',
        'nomor_telepon',
        'status_aktif',
        // 'jadwal_tersedia',
    ];
/**
     * Relasi dengan model Pelanggan
     * Satu Personal Trainer memiliki banyak Pelanggan
     */
    public function pelanggan()
    {
        return $this->hasMany(Pelanggan::class, 'trainer_id'); // 'trainer_id' adalah foreign key di tabel Pelanggan
    }

public function presensis()
    {
        return $this->hasMany(Presensi::class, 'trainer_id');
    }
}

