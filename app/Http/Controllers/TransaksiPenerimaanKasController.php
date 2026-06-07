<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPenerimaanKas;
use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\PersonalTrainer;
use App\Models\TransaksiPengeluaranKas;
use Illuminate\Support\Facades\DB;  // Add this line to import DB facade

class TransaksiPenerimaanKasController extends Controller
{
    public function index(Request $request)
    {
        // Initialize query builder  
        $query = TransaksiPenerimaanKas::query();

        // Apply search filter by customer ID or service type  
        if ($request->has('search') && $request->search != '') {
            $query->where('id_pelanggan', 'like', '%' . $request->search . '%')
                ->orWhere('jenis_layanan', 'like', '%' . $request->search . '%');
        }

        // Fetch paginated results  
        $transaksis = $query->paginate(10);

        return view('transaksi_penerimaan.index', compact('transaksis'));
    }

    public function create()
    {
        // Fetch data for the dropdowns
        $pelanggans = Pelanggan::all();  // Assuming you have a Pelanggan model
        $trainers = PersonalTrainer::all();  // Assuming you have a PersonalTrainer model

        // Pass the data to the view
        return view('transaksi_penerimaan.create', compact('pelanggans', 'trainers'));
    }


    public function store(Request $request)
    {
        // Validate the incoming data  
        $validated = $request->validate([
            'tanggal_transaksi' => 'required|date',
            'id_pelanggan' => 'required|string',
            'id_trainer' => 'nullable|string',
            'jenis_layanan' => 'required|string',
            'jumlah_pembayaran' => 'required|numeric',
            'metode_pembayaran' => 'required|in:Tunai,Kartu Debit,Transfer Bank,QR',
            'keterangan' => 'nullable|string',
        ]);

        // Create a new Transaksi Penerimaan Kas with the validated data  
        $transaksi = TransaksiPenerimaanKas::create($validated);

        // Fetch the Pelanggan model to check the jenis_membership
        $pelanggan = Pelanggan::find($request->id_pelanggan);

        // Prepare data for the Journal Entry
        $debitAmount = $request->jumlah_pembayaran;
        $creditAmount = $request->jumlah_pembayaran;

        // Debit Journal Entry: COA with kode '111'
        DB::table('journal_entries')->insert([  // Use DB facade here
            'description' => 'Kas',  // Fixed description for Kas
            'debit' => $debitAmount,
            'credit' => 0,
            'coa_id' => 1,
            'transaction_id' => $transaksi->id_transaksi,
            'expense_transaction_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Determine the correct COA code for credit based on jenis_membership
        $creditCode = (strtolower($pelanggan->jenis_membership) === 'perbulan') ? 411 : 412;

        // Fetch the COA description (nama_akun) based on the credit code (411 or 412)
        $coa = DB::table('coas')->where('kode', $creditCode)->first();  // Use DB facade here

        // Ensure that we have a valid coa description (nama_akun)
        $coaDescription = $coa ? $coa->nama_akun : 'Unknown Account';

        // Credit Journal Entry: Using dynamic description from COA
        DB::table('journal_entries')->insert([  // Use DB facade here
            'description' => $coaDescription,  // Use the nama_akun from COA table
            'debit' => 0,
            'credit' => $creditAmount,
            'coa_id' => 6,
            'transaction_id' => $transaksi->id_transaksi,
            'expense_transaction_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Redirect to the index page with success message  
        return redirect()->route('transaksi_penerimaan.index')->with('success', 'Transaksi penerimaan kas berhasil ditambahkan!');
    }


    public function edit($id)
    {
        // Find the transaction by id  
        $transaksi = TransaksiPenerimaanKas::findOrFail($id);

        // Return the edit view with the transaction's data  
        return view('transaksi_penerimaan.edit', compact('transaksi'));
    }

    public function update(Request $request, $id)
    {
        // Validate the incoming data  
        $validated = $request->validate([
            'tanggal_transaksi' => 'required|date',
            'id_pelanggan' => 'required|string',
            'id_trainer' => 'nullable|string',
            'jenis_layanan' => 'required|string',
            'jumlah_pembayaran' => 'required|numeric',
            'metode_pembayaran' => 'required|in:Tunai,Kartu Debit,Transfer Bank,QR',
            'keterangan' => 'nullable|string',
        ]);

        // Find the transaction by ID and update its data  
        $transaksi = TransaksiPenerimaanKas::findOrFail($id);
        $transaksi->update($validated);

        // Redirect to the index page with success message  
        return redirect()->route('transaksi_penerimaan.index')->with('success', 'Transaksi penerimaan kas berhasil diperbarui!');
    }

    public function show($id_transaksi)
    {
        // Find the transaction by the id_transaksi field
        $transaksi = TransaksiPenerimaanKas::findOrFail($id_transaksi);

        // Return the detail view with the transaction's data
        return view('transaksi_penerimaan.show', compact('transaksi'));
    }

    public function destroy($id)
    {
        // Find the transaction and delete it  
        $transaksi = TransaksiPenerimaanKas::findOrFail($id);
        $transaksi->delete();

        // Redirect to the index page with success message  
        return redirect()->route('transaksi_penerimaan.index')->with('success', 'Transaksi penerimaan kas berhasil dihapus!');
    }
}
