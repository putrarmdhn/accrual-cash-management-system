<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\JournalEntry;
use App\Models\Coa;

class NeracaSaldo extends Model
{
    use HasFactory;

    protected $table = 'journal_entries';
    protected $guarded = [];

    // Relasi dengan tabel COA
    public function coa()
    {
        return $this->belongsTo(Coa::class);
    }

    // Menghitung saldo untuk bulan dan tahun tertentu
    public static function calculateBalance($month, $year, $coaId)
{
    $entries = JournalEntry::where('coa_id', $coaId)
        ->whereYear('created_at', $year)
        ->whereMonth('created_at', $month)
        ->get();

    if ($entries->isEmpty()) {
        return 0;  // Jika tidak ada transaksi, saldo adalah 0
    }

    $debit = $entries->sum('debit');
    $credit = $entries->sum('credit');
    return $debit - $credit;
}

    // Menyimpan saldo ke dalam tabel neraca_saldos
    public static function saveBalance($month, $year)
    {
        // Validasi input bulan dan tahun
        if (!checkdate($month, 1, $year)) {
            throw new \InvalidArgumentException("Bulan atau tahun tidak valid.");
        }
    
        // Ambil semua akun COA
        $coas = Coa::all();
    
        foreach ($coas as $coa) {
            // Hitung saldo berdasarkan jurnal yang ada untuk bulan dan tahun yang dipilih
            $saldo = self::calculateBalance($month, $year, $coa->id);
    
            // Cek apakah data sudah ada untuk COA dan tanggal tertentu
            $existingRecord = self::where('coa_id', $coa->id)
                ->whereYear('tanggal', $year)
                ->whereMonth('tanggal', $month)
                ->first();
    
            if ($existingRecord) {
                // Update data jika sudah ada
                $existingRecord->update([
                    'debit' => $saldo > 0 ? $saldo : 0,
                    'credit' => $saldo < 0 ? abs($saldo) : 0,
                    'saldo' => $saldo,
                ]);
            } else {
                // Simpan data baru jika belum ada
                self::create([
                    'tanggal' => "$year-$month-01",  // Tanggal pertama bulan
                    'coa_id' => $coa->id,
                    'debit' => $saldo > 0 ? $saldo : 0,  // Debit jika saldo positif
                    'credit' => $saldo < 0 ? abs($saldo) : 0,  // Kredit jika saldo negatif
                    'saldo' => $saldo,  // Saldo akhir
                ]);
            }
        }
    }
}