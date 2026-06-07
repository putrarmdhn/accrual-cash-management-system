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
        Schema::create('presensi', function (Blueprint $table) {
            $table->id();  // Auto-increment ID (ID Presensi)
            $table->foreignId('trainer_id')->constrained('personal_trainers')->onDelete('cascade');
            $table->foreignId('pelanggan_id')->constrained('pelanggans')->onDelete('cascade');
            $table->date('tanggal_sesi');
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');
            $table->integer('sisa_latihan')->default(12);
            $table->enum('status_kehadiran', ['Hadir', 'Tidak Hadir', 'Sesi Kadaluarsa', 'Sesi Habis'])->default('Hadir');
            $table->string('keterangan_latihan')->nullable();
            $table->string('latihan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensis');
    }
};
