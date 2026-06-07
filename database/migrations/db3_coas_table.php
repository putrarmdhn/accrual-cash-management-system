<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('coas', function (Blueprint $table) {
            $table->id();  
            $table->string('kode')->unique();  
            $table->string('nama_akun');  
            $table->enum('tipe', ['Debit', 'Kredit']);  
            $table->timestamps();  
        });

        // Insert the predefined data into the 'coas' table
        DB::table('coas')->insert([
            ['kode' => '111', 'nama_akun' => 'Kas', 'tipe' => 'Debit'],
            ['kode' => '112', 'nama_akun' => 'Alat gym/per alat', 'tipe' => 'Debit'],
            ['kode' => '211', 'nama_akun' => 'Utang', 'tipe' => 'Kredit'],
            ['kode' => '212', 'nama_akun' => 'Pendapatan diterima dimuka', 'tipe' => 'Kredit'],
            ['kode' => '311', 'nama_akun' => 'Modal', 'tipe' => 'Kredit'],
            ['kode' => '411', 'nama_akun' => 'Pendapatan Member Bulanan', 'tipe' => 'Kredit'],
            ['kode' => '412', 'nama_akun' => 'Pendapatan Per Visit', 'tipe' => 'Kredit'],
            ['kode' => '413', 'nama_akun' => 'Pendapatan Gym (40%)', 'tipe' => 'Kredit'],
            ['kode' => '511', 'nama_akun' => 'Beban Peralatan', 'tipe' => 'Debit'],
            ['kode' => '512', 'nama_akun' => 'Beban honor trainer 60%', 'tipe' => 'Debit'],
            ['kode' => '513', 'nama_akun' => 'Beban tenaga administrasi', 'tipe' => 'Debit'],
            ['kode' => '514', 'nama_akun' => 'Beban listrik', 'tipe' => 'Debit'],
            ['kode' => '515', 'nama_akun' => 'Beban maintenance peralatan', 'tipe' => 'Debit'],
            ['kode' => '516', 'nama_akun' => 'Beban Air', 'tipe' => 'Debit'],
            ['kode' => '517', 'nama_akun' => 'Beban upah pagawai tidak tetap', 'tipe' => 'Debit'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coas');
    }
};
