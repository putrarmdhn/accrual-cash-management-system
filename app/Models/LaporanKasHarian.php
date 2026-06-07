<?php  
  
namespace App\Models;  
  
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;  
  
class LaporanKasHarian extends Model  
{  
    use HasFactory;  
  
    protected $fillable = [  
        'tanggal',  
        'total_penerimaan',  
        'total_pengeluaran',  
        'saldo_akhir',  
    ];  

   
}  
