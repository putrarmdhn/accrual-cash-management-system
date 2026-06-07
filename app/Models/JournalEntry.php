<?php  
  
namespace App\Models;  
  
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;  
  
class JournalEntry extends Model  
{  
    use HasFactory;  
  
    // Tentukan nama tabel jika tidak sesuai dengan konvensi Laravel  
    protected $table = 'journal_entries';  
  
    // Tentukan kolom yang dapat diisi (mass assignable)  
    protected $fillable = [  
        'description',  
        'debit',  
        'credit',  
        'transaction_id',  
        'expense_transaction_id',  
        'coa_id'
    ];  
  
    // Relasi dengan tabel transaksi penerimaan kas  
    public function transaction()  
    {  
        return $this->belongsTo(TransaksiPenerimaanKas::class, 'transaction_id');  
    }  
  
    // Relasi dengan tabel transaksi pengeluaran kas  
    public function expenseTransaction()  
    {  
        return $this->belongsTo(TransaksiPengeluaranKas::class, 'expense_transaction_id');
    }  

    // Relasi dengan COA
    public function coa()
    {
        return $this->belongsTo(Coa::class, 'coa_id');
    }
}  
