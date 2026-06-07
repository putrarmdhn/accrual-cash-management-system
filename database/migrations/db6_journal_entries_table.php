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
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id(); // ID unik untuk setiap entri jurnal
            $table->string('description'); // Deskripsi entri jurnal
            $table->decimal('debit', 15, 2)->default(0); // Jumlah debit
            $table->decimal('credit', 15, 2)->default(0); // Jumlah kredit

            // Relasi ke transaksi penerimaan kas
            $table->foreignId('transaction_id')
                ->nullable()
                ->constrained('transaksi_penerimaan_kas', 'id_transaksi')
                ->onDelete('cascade');

            // Relasi ke transaksi pengeluaran kas
            $table->foreignId('expense_transaction_id')
                ->nullable()
                ->constrained('transaksi_pengeluaran_kas', 'id_transaksi')
                ->onDelete('cascade');

            // Relasi ke tabel COA (akun)
            $table->foreignId('coa_id')
                ->nullable()
                ->constrained('coas')
                ->onDelete('set null');

            $table->timestamps(); // created_at dan updated_at
        });
    }  
  
    /**  
     * Reverse the migrations.  
     */  
    public function down(): void  
    {  
        Schema::dropIfExists('journal_entries');  
    }  
};  
