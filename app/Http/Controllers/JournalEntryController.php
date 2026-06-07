<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use Illuminate\Http\Request;

class JournalEntryController extends Controller
{
    // Menampilkan semua entri jurnal  
    // Menampilkan entri jurnal dengan No Akun
    public function index(Request $request)
{
    $selectedMonth = $request->input('filter_month', date('m')); // Default to current month

    // Tambahkan eager loading relasi pelanggan pada transaction
    $entries = JournalEntry::with([
        'transaction.pelanggan', // tambahkan ini
        'expenseTransaction',
        'coa'
    ])
    ->whereHas('transaction', function ($query) use ($selectedMonth) {
        $query->whereMonth('tanggal_transaksi', $selectedMonth);
    })
    ->orWhereHas('expenseTransaction', function ($query) use ($selectedMonth) {
        $query->whereMonth('tanggal_transaksi', $selectedMonth);
    })
    ->get();

    return view('journal-entries.index', compact('entries', 'selectedMonth'));
}

    // Menampilkan form untuk menambah entri jurnal  
    public function create()
    {
        // Ambil semua data COA untuk ditampilkan pada dropdown
        $coas = Coa::all();
    
        // Kirim data COA ke view
        return view('journal-entries.create', compact('coas'));
    }    

    // Menyimpan entri jurnal baru  
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required',
            'debit' => 'required|numeric',
            'credit' => 'required|numeric',
            'coa_id' => 'required|exists:coas,id',  // Pastikan COA ID dikirim
            'transaction_id' => 'nullable|exists:transaksi_penerimaan_kas,id_transaksi',
            'expense_transaction_id' => 'nullable|exists:transaksi_pengeluaran_kas,id_transaksi',
        ]);

        // Simpan entri jurnal dengan COA ID
        JournalEntry::create($request->all()); 
        return redirect()->route('journal-entries.index')->with('success', 'Entri jurnal berhasil dibuat.');
    }

    // Menampilkan form untuk mengedit entri jurnal  
    public function edit(JournalEntry $journalEntry)
    {
        return view('journal-entries.edit', compact('journalEntry'));
    }

    // Memperbarui entri jurnal  
    public function update(Request $request, JournalEntry $journalEntry)
    {
        $request->validate([
            'description' => 'required',
            'debit' => 'required|numeric',
            'credit' => 'required|numeric',
            'transaction_id' => 'nullable|exists:transaksi_penerimaan_kas,id_transaksi',
            'expense_transaction_id' => 'nullable|exists:transaksi_pengeluaran_kas,id_transaksi',
        ]);

        $journalEntry->update($request->all()); // Memperbarui entri jurnal  
        return redirect()->route('journal-entries.index')->with('success', 'Entri jurnal berhasil diperbarui.');
    }

    // Menghapus entri jurnal  
    public function destroy(JournalEntry $journalEntry)
    {
        $journalEntry->delete(); // Menghapus entri jurnal  
        return redirect()->route('journal-entries.index')->with('success', 'Entri jurnal berhasil dihapus.');
    }
}
