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
        Schema::create('transaksi_pengeluaran_kas', function (Blueprint $table) {  
            $table->id('id_transaksi');  
            $table->date('tanggal_transaksi');  
            $table->string('id_akun');  
            $table->decimal('jumlah_pengeluaran', 15, 2);  
            $table->text('keterangan')->nullable();  
            $table->timestamps();  
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_pengeluaran_kas');
    }
};
