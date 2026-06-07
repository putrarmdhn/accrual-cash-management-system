<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class InventarisGym extends Model
{
   use HasFactory;

    protected $fillable = [
        'nama_alat',
        'jumlah_unit',
        'status',
        'tgl_pembelian',
        'jadwal_servis_rutin',
        'foto',
    ];

    protected $casts = [
        'tgl_pembelian' => 'date',
        'jadwal_servis_rutin' => 'date',
    ];
}