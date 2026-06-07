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
        Schema::create('laporan_kas_harians', function (Blueprint $table) {  
            $table->id();  
            $table->date('tanggal'); // Tanggal laporan  
            $table->decimal('total_penerimaan', 15, 2)->default(0); // Total penerimaan kas  
            $table->decimal('total_pengeluaran', 15, 2)->default(0); // Total pengeluaran kas  
            $table->decimal('saldo_akhir', 15, 2)->default(0); // Saldo akhir  
            $table->timestamps(); // Tanggal dibuat dan diperbarui  
        });  
    }  
  
    /**  
     * Reverse the migrations.  
     */  
    public function down(): void  
    {  
        Schema::dropIfExists('laporan_kas_harians');  
    }  
};  
