<?php

namespace App\Http\Controllers;

use App\Models\LaporanKasHarian;
use Illuminate\Http\Request;
use App\Models\TransaksiPenerimaanKas;
use App\Models\TransaksiPengeluaranKas;

class LaporanKasHarianController extends Controller
{
    // Menampilkan semua laporan kas harian  
    public function index(Request $request)
{
    $date = $request->input('filter_date') ?? date('Y-m-d');

    // Eager load relasi pelanggan dan trainer agar bisa ambil nama di view
    $penerimaanKas = TransaksiPenerimaanKas::with(['pelanggan', 'trainer'])
        ->whereDate('tanggal_transaksi', $date)
        ->get();

    $pengeluaranKas = TransaksiPengeluaranKas::with('coa')->whereDate('tanggal_transaksi', $date)->get();

    $totalPenerimaan = $penerimaanKas->sum('jumlah_pembayaran');
    $totalPengeluaran = $pengeluaranKas->sum('jumlah_pengeluaran');

    $saldoAkhir = $totalPenerimaan - $totalPengeluaran;

    return view('laporan-kas-harian.index', compact(
        'penerimaanKas',
        'pengeluaranKas',
        'date',
        'totalPenerimaan',
        'totalPengeluaran',
        'saldoAkhir'
    ));
}

    // Menampilkan form untuk menambah laporan kas harian  
    public function create()
    {
        return view('laporan-kas-harian.create');
    }

    // Menyimpan laporan kas harian baru  
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'total_penerimaan' => 'required|numeric',
            'total_pengeluaran' => 'required|numeric',
            'saldo_akhir' => 'required|numeric',
        ]);

        LaporanKasHarian::create($request->all()); // Menyimpan laporan kas harian baru  
        return redirect()->route('laporan-kas-harian.index')->with('success', 'Laporan kas harian berhasil dibuat.');
    }

    // Menampilkan form untuk mengedit laporan kas harian  
    public function edit(LaporanKasHarian $laporanKas)
    {
        return view('laporan-kas-harian.edit', compact('laporanKas'));
    }

    // Memperbarui laporan kas harian  
    public function update(Request $request, LaporanKasHarian $laporanKas)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'total_penerimaan' => 'required|numeric',
            'total_pengeluaran' => 'required|numeric',
            'saldo_akhir' => 'required|numeric',
        ]);

        $laporanKas->update($request->all()); // Memperbarui laporan kas harian  
        return redirect()->route('laporan-kas-harian.index')->with('success', 'Laporan kas harian berhasil diperbarui.');
    }

    // Menampilkan detail laporan kas harian  
    public function show(LaporanKasHarian $laporanKas)
    {
        return view('laporan-kas-harian.show', compact('laporanKas'));
    }

    // Menghapus laporan kas harian  
    public function destroy(LaporanKasHarian $laporanKas)
    {
        $laporanKas->delete(); // Menghapus laporan kas harian  
        return redirect()->route('laporan-kas-harian.index')->with('success', 'Laporan kas harian berhasil dihapus.');
    }
}
