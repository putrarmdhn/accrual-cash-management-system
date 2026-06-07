<?php

namespace App\Http\Controllers;

use App\Models\NeracaSaldo;
use Illuminate\Http\Request;
use App\Models\JournalEntry;
use Carbon\Carbon;  

class NeracaSaldoController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        // Ambil semua akun dari COA
        $allAccounts = \App\Models\Coa::orderBy('kode')->get();

        // Ambil jurnal sesuai bulan dan tahun
        $journalEntries = \App\Models\JournalEntry::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->get();

        // Map akun + jurnal ke neraca
        $neracaSaldo = $allAccounts->map(function ($coa) use ($journalEntries) {
            $debit = $journalEntries->where('coa_id', $coa->id)->sum('debit');
            $credit = $journalEntries->where('coa_id', $coa->id)->sum('credit');

            return (object)[
                'kode' => $coa->kode,
                'nama_akun' => $coa->nama_akun,
                'debit' => $debit,
                'credit' => $credit,
            ];
        });

        // Total keseluruhan
        $totalDebit = $neracaSaldo->sum('debit');
        $totalCredit = $neracaSaldo->sum('credit');

        return view('neraca-saldo.index', compact('neracaSaldo', 'month', 'year', 'totalDebit', 'totalCredit'));
    }
}  
