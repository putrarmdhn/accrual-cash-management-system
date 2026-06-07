<?php  

 namespace App\Http\Controllers;

 use App\Models\TransaksiPengeluaranKas;
 use Illuminate\Http\Request;
 use App\Models\Coa;  // Import the Coa model
 use Illuminate\Support\Facades\DB;  // Add this line to import DB facade
 
 class TransaksiPengeluaranKasController extends Controller
 {
     public function index(Request $request)
     {
         // Initialize query builder  
         $query = TransaksiPengeluaranKas::query();
 
         // Apply search filter by account ID or description  
         if ($request->has('search') && $request->search != '') {  
             $query->where('id_akun', 'like', '%' . $request->search . '%')  
                   ->orWhere('keterangan', 'like', '%' . $request->search . '%');  
         }
 
         // Fetch paginated results  
         $transaksis = $query->paginate(10);
 
         return view('transaksi_pengeluaran.index', compact('transaksis'));  
     }
 
     public function create()
     {
         // Get all COA records for the dropdown in the create form
         $coas = Coa::all();
 
         return view('transaksi_pengeluaran.create', compact('coas'));  
     }
 
     public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_transaksi' => 'required|date',
            'id_akun' => 'required|string',
            'jumlah_pengeluaran' => 'required|numeric',
            'keterangan' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Buat transaksi pengeluaran kas
            $transaksi = TransaksiPengeluaranKas::create($validated);

            // Ambil akun yang dipilih dan akun kas
            $coa = Coa::find($validated['id_akun']);
            $akunKas = Coa::where('kode', '111')->first();

            // Simpan entri jurnal debit
            DB::table('journal_entries')->insert([
                'description' => $coa->nama_akun,
                'debit' => $validated['jumlah_pengeluaran'],
                'credit' => 0,
                'coa_id' => $validated['id_akun'],
                'transaction_id' => null,
                'expense_transaction_id' => $transaksi->id_transaksi,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Simpan entri jurnal kredit
            DB::table('journal_entries')->insert([
                'description' => 'Kas',
                'debit' => 0,
                'credit' => $validated['jumlah_pengeluaran'],
                'coa_id' => $akunKas->id,
                'transaction_id' => null,
                'expense_transaction_id' => $transaksi->id_transaksi,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('transaksi_pengeluaran.index')->with('success', 'Transaksi pengeluaran kas berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors('Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }
 
     public function edit($id)  
     {  
         $transaksi = TransaksiPengeluaranKas::findOrFail($id);  
         return view('transaksi_pengeluaran.edit', compact('transaksi'));  
     }
 
     public function update(Request $request, $id)  
     {  
         $validated = $request->validate([  
             'tanggal_transaksi' => 'required|date',  
             'id_akun' => 'required|string',  
             'jumlah_pengeluaran' => 'required|numeric',  
             'keterangan' => 'nullable|string',  
         ]);
 
         // Update the existing transaction
         $transaksi = TransaksiPengeluaranKas::findOrFail($id);  
         $transaksi->update($validated);  
 
         return redirect()->route('transaksi_pengeluaran.index')->with('success', 'Transaksi pengeluaran kas berhasil diperbarui!');  
     }
 
     public function show($id)  
     {  
         $transaksi = TransaksiPengeluaranKas::findOrFail($id);  
         return view('transaksi_pengeluaran.show', compact('transaksi'));  
     }
 
     public function destroy($id)  
     {  
         $transaksi = TransaksiPengeluaranKas::findOrFail($id);  
         $transaksi->delete();  
 
         return redirect()->route('transaksi_pengeluaran.index')->with('success', 'Transaksi pengeluaran kas berhasil dihapus!');  
     }
 }
 