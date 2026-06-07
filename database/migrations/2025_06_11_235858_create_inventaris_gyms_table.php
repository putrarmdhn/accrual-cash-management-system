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
        Schema::create('inventaris_gyms', function (Blueprint $table) {
        $table->id();
        $table->string('nama_alat');
        $table->integer('jumlah_unit');
        $table->enum('status', ['baik', 'rusak', 'perlu servis']);
        $table->date('tgl_pembelian');
        $table->date('jadwal_servis_rutin'); // dalam bulan
        $table->string('foto')->nullable(); // path ke file foto
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventaris_gyms');
    }
};
