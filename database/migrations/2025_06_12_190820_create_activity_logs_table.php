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
       Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user'); // Admin/Owner
            $table->string('activity'); // Aktivitas yang dilakukan
            $table->string('related_data')->nullable(); // ID transaksi atau data yang diubah
            $table->timestamp('created_at')->useCurrent(); // Tanggal dan waktu
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
