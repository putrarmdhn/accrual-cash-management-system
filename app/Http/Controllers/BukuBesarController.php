<?php

namespace App\Http\Controllers;

use App\Models\BukuBesar;
use App\Models\Coa;
use App\Models\JournalEntry;
use Carbon\Carbon;
use Illuminate\Http\Request;


class BukuBesarController extends Controller
{
    // Menampilkan semua buku besar  
    public function index()
    {
        $bukuBesar = BukuBesar::with('journalEntry.coa')->get(); // Mengambil semua data buku besar beserta relasinya  
        return view('buku-besar.index', compact('bukuBesar'));
    }

    // Menampilkan form untuk menambah buku besar  
    public function create()
    {
        $journalEntries = JournalEntry::all(); // Mengambil semua entri jurnal untuk dropdown  
        return view('buku-besar.create', compact('journalEntries'));
    }

    // Menyimpan buku besar baru  
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required',
            'debit' => 'required|numeric',
            'credit' => 'required|numeric',
            'journal_entry_id' => 'required|exists:journal_entries,id',
        ]);

        BukuBesar::create($request->all()); // Menyimpan buku besar baru  
        return redirect()->route('buku-besar.index')->with('success', 'Buku besar berhasil dibuat.');
    }

    // Menampilkan form untuk mengedit buku besar  
    public function edit(BukuBesar $bukuBesar)
    {
        $journalEntries = JournalEntry::all(); // Mengambil semua entri jurnal untuk dropdown  
        return view('buku-besar.edit', compact('bukuBesar', 'journalEntries'));
    }

    // Memperbarui buku besar  
    public function update(Request $request, BukuBesar $bukuBesar)
    {
        $request->validate([
            'description' => 'required',
            'debit' => 'required|numeric',
            'credit' => 'required|numeric',
            'journal_entry_id' => 'required|exists:journal_entries,id',
        ]);

        $bukuBesar->update($request->all()); // Memperbarui buku besar  
        return redirect()->route('buku-besar.index')->with('success', 'Buku besar berhasil diperbarui.');
    }

    // Menghapus buku besar  
    public function destroy(BukuBesar $bukuBesar)
    {
        $bukuBesar->delete(); // Menghapus buku besar  
        return redirect()->route('buku-besar.index')->with('success', 'Buku besar berhasil dihapus.');
    }

    public function bukuBesar(Request $request)
    {
        $selectedMonth = $request->input('month', Carbon::now()->month);
        $selectedYear = $request->input('year', Carbon::now()->year);
        $selectedAccount = $request->input('account');

        $coas = Coa::all();

        $months = [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];

        $transactions = [];
        $saldoAwal = 0;
        $currentBalance = 0;
        $coaSelected = null; // <-- Tambahin ini

        if ($selectedAccount) {
            $coaSelected = Coa::find($selectedAccount);

            if ($coaSelected) {
                $saldoAwal = $coaSelected->saldo_awal;

                // Langsung query dengan eager loading
                $transactions = JournalEntry::with(['coa', 'transaction', 'expenseTransaction'])
                    ->where('description', $coaSelected->nama_akun)
                    ->whereYear('created_at', $selectedYear)
                    ->whereMonth('created_at', $selectedMonth)
                    ->orderBy('created_at', 'asc')
                    ->get();
            }
        }


        $grandTotalDebit = JournalEntry::whereYear('created_at', $selectedYear)
            ->whereMonth('created_at', $selectedMonth)
            ->sum('debit');

        $grandTotalCredit = JournalEntry::whereYear('created_at', $selectedYear)
            ->whereMonth('created_at', $selectedMonth)
            ->sum('credit');

        return view('buku-besar.index', compact(
            'coas',
            'selectedAccount',
            'transactions',
            'saldoAwal',
            'currentBalance',
            'grandTotalDebit',
            'grandTotalCredit',
            'selectedMonth',
            'selectedYear',
            'months',
            'coaSelected' // <-- Penting
        ));
    }
}