<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pelanggan;
use App\Models\PersonalTrainer;

class Presensi extends Model
{
    protected $table = 'presensi';

    protected $fillable = [
        'trainer_id',
        'pelanggan_id',
        'tanggal_sesi',
        'waktu_mulai',
        'waktu_selesai',
        'sisa_latihan',
        'status_kehadiran',
        'keterangan_latihan',
        'latihan'
    ];

    public function trainer()
    {
        return $this->belongsTo(PersonalTrainer::class, 'trainer_id');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function getDurasiAttribute()
    {
        return now()->parse($this->waktu_mulai)->diffInMinutes($this->waktu_selesai);
    }
}
