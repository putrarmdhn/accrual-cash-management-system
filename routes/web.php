<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PersonalTrainerController;
use App\Http\Controllers\CoaController;
use App\Http\Controllers\PresensiController; 
use App\Http\Controllers\TransaksiPenerimaanKasController;
use App\Http\Controllers\TransaksiPengeluaranKasController;
use App\Http\Controllers\JournalEntryController;  
use App\Http\Controllers\BukuBesarController; 
use App\Http\Controllers\NeracaSaldoController;
use App\Http\Controllers\LaporanKasHarianController;  
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarisGymController;
use App\Http\Controllers\ActivityLogController;


Route::get('/', function () {
    return view('welcome');
});



Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('pelanggan', PelangganController::class);
    Route::get('/pelanggan/{id}', [PelangganController::class, 'show'])->name('pelanggan.show');

    Route::resource('trainers', PersonalTrainerController::class);
    Route::get('/trainers/{id}', [PersonalTrainerController::class, 'show'])->name('trainers.show');

    Route::resource('coas', CoaController::class);
    Route::get('/coas/{id}', [CoaController::class, 'show'])->name('coas.show');
    
    Route::get('/presensi/member/{pelanggan_id}', [PresensiController::class, 'show'])->name('presensi.show');
    Route::resource('presensi', PresensiController::class);

    // Rute untuk menampilkan daftar inventaris
Route::get('/inventaris-gym', [InventarisGymController::class, 'index'])->name('inventaris-gym.index');
// Rute untuk menampilkan form tambah inventaris
Route::get('/inventaris-gym/create', [InventarisGymController::class, 'create'])->name('inventaris-gym.create');
// Rute untuk menyimpan inventaris baru
Route::post('/inventaris-gym', [InventarisGymController::class, 'store'])->name('inventaris-gym.store');
// Rute untuk menampilkan form edit inventaris
Route::get('/inventaris-gym/{inventarisGym}/edit', [InventarisGymController::class, 'edit'])->name('inventaris-gym.edit');
// Rute untuk memperbarui inventaris
Route::put('/inventaris-gym/{inventarisGym}', [InventarisGymController::class, 'update'])->name('inventaris-gym.update');
// Rute untuk menghapus inventaris
Route::delete('/inventaris-gym/{inventarisGym}', [InventarisGymController::class, 'destroy'])->name('inventaris-gym.destroy');

    Route::resource('transaksi_penerimaan', TransaksiPenerimaanKasController::class);
    Route::get('/transaksi_penerimaan/{id_transaksi}', [TransaksiPenerimaanKasController::class, 'show'])->name('transaksi_penerimaan.show');

    Route::resource('transaksi_pengeluaran', TransaksiPengeluaranKasController::class);
    Route::get('/transaksi_pengeluaran/{id}', [TransaksiPengeluaranKasController::class, 'show'])->name('transaksi_pengeluaran.show');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    Route::resource('journal-entries', JournalEntryController::class); 
    Route::get('/journal-entries/{id}', [JournalEntryController::class, 'show'])->name('journal-entries.show');

    Route::get('/buku-besar', [BukuBesarController::class, 'bukuBesar'])->name('buku-besar.index');
    
    Route::get('/neraca-saldo', [NeracaSaldoController::class, 'index'])->name('neraca-saldo.index');

    Route::get('/laporan-kas-harian', [LaporanKasHarianController::class, 'index'])->name('laporan-kas-harian.index');
});








require __DIR__.'/auth.php';
