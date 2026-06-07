<?php

namespace App\Models;  
  
use Illuminate\Database\Eloquent\Factories\HasFactory; // Pastikan ini ada  
use Illuminate\Database\Eloquent\Model;  
  
class TransaksiPenerimaanKas extends Model  
{  
    use HasFactory; // Pastikan ini ada  
  
    protected $table = 'transaksi_penerimaan_kas';  
    protected $primaryKey = 'id_transaksi';
  
    protected $fillable = [  
        'tanggal_transaksi',  
        'id_pelanggan',  
        'id_trainer',  
        'jenis_layanan',  
        'jumlah_pembayaran',  
        'metode_pembayaran',  
        'keterangan',  
    ];  

    public function pelanggan()
{
    return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id');
}

    public function trainer()
{
    return $this->belongsTo(\App\Models\PersonalTrainer::class, 'id_trainer', 'id');
}

}  

