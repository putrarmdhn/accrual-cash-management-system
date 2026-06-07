<?php  
  
namespace App\Models;  
  
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;  
  
class BukuBesar extends Model  
{  
    use HasFactory;  
  
    protected $fillable = [  
        'description',  
        'debit',  
        'credit',  
        'journal_entry_id',  
    ];  
  
    // Relasi dengan tabel journal_entries  
    public function journalEntry()  
    {  
        return $this->belongsTo(JournalEntry::class);  
    }  
}  
