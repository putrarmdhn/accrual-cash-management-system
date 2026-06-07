<?php  
  
use Illuminate\Database\Migrations\Migration;  
use Illuminate\Database\Schema\Blueprint;  
use Illuminate\Support\Facades\Schema;  
  
return new class extends Migration  
{  
    /**  
     * Run the migrations.  
     */  
    public function up(): void  
    {  
        Schema::create('buku_besars', function (Blueprint $table) {  
            $table->id();  
            $table->string('description'); // Deskripsi transaksi  
            $table->decimal('debit', 15, 2)->default(0); // Jumlah debit  
            $table->decimal('credit', 15, 2)->default(0); // Jumlah kredit  
            $table->foreignId('journal_entry_id')->constrained('journal_entries')->onDelete('cascade'); // Kunci asing ke tabel journal_entries  
            $table->timestamps(); // Tanggal dibuat dan diperbarui  
        });  
    }  
  
    /**  
     * Reverse the migrations.  
     */  
    public function down(): void  
    {  
        Schema::dropIfExists('buku_besars');  
    }  
};  
