<?php

namespace App\Models;  
  
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;  
  
class TransaksiPengeluaranKas extends Model  
{  
    use HasFactory;  
  
    protected $table = 'transaksi_pengeluaran_kas';  
    protected $primaryKey = 'id_transaksi';
  
    protected $fillable = [  
        'tanggal_transaksi',  
        'id_akun',  
        'jumlah_pengeluaran',  
        'keterangan',  
    ];  
    public function coa()
    {
        return $this->belongsTo(Coa::class, 'id_akun', 'id');
    }
}  
