<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class CoaController extends Controller
{
    public function index(Request $request)
    {
        // Initialize query builder
        $query = Coa::query();

        // Apply search filter by name
        if ($request->has('search')) {  
            $query->where('kode', 'like', '%' . $request->search . '%');  
        }  
  
        // Filter berdasarkan tipe  
        if ($request->has('tipe') && $request->tipe != '') {  
            $query->where('tipe', $request->tipe);  
        }  
  
        $coas = $query->paginate(10); // Menggunakan pagination  
  
        return view('coas.index', compact('coas'));  
    }  
  
    // Menampilkan form untuk menambah COA  
    public function create()  
    {  
        return view('coas.create');  
    }  
  
    // Menyimpan COA baru  
    public function store(Request $request)  
{  
    // Validasi input
    $request->validate([  
        'kode' => 'required|string|max:255|unique:coas,kode',  
        'nama_akun' => 'required|string|max:255',  
        'tipe' => 'required|string|in:Debit,Kredit',  
    ]);  

    // Simpan COA baru
    $coa = Coa::create($request->all());  

    // Pastikan COA berhasil disimpan sebelum mencatat log aktivitas
    if ($coa) {
        // Cek apakah pengguna terautentikasi
        if (auth()->check()) {
            // Menyimpan log aktivitas
            ActivityLog::create([
                'user' => auth()->user()->role, // Pastikan ini sesuai dengan kolom di tabel
                'activity' => 'Input COA',
                'related_data' => $coa->id, // Gunakan ID dari COA yang baru dibuat
            ]);
        } else {
            // Tangani kasus di mana pengguna tidak terautentikasi
            return redirect()->route('coas.index')->with('error', 'Anda harus login untuk melakukan tindakan ini.');
        }
    }

    return redirect()->route('coas.index')->with('success', 'COA berhasil ditambahkan.');  
}

  
    // Menampilkan detail COA  
    public function show($id)  
    {  
        $coa = Coa::findOrFail($id);  
        return view('coas.show', compact('coa'));  
    }  
  
    // Menampilkan form untuk mengedit COA  
    public function edit($id)  
    {  
        $coa = Coa::findOrFail($id);  
        return view('coas.edit', compact('coa'));  
    }  
  
    // Memperbarui COA  
    public function update(Request $request, $id)  
{  
    $request->validate([  
        'kode' => 'required|string|max:255|unique:coas,kode,' . $id, // Pastikan validasi unik memperbolehkan ID yang sama
        'nama_akun' => 'required|string|max:255',  
        'tipe' => 'required|string|in:Debit,Kredit',  
    ]);  

    $coa = Coa::findOrFail($id);  
    $coa->update($request->all()); 

    // Cek apakah pengguna terautentikasi
    if (auth()->check()) {
        // Menyimpan log aktivitas
        ActivityLog::create([
            'user' => auth()->user()->role,
            'activity' => 'Edit COA',
            'related_data' => $id,
        ]);
    }

    return redirect()->route('coas.index')->with('success', 'COA berhasil diperbarui.');  
}

public function destroy($id)  
{  
    $coa = Coa::findOrFail($id);  
    $coa->delete();  

    // Cek apakah pengguna terautentikasi
    if (auth()->check()) {
        // Menyimpan log aktivitas
        ActivityLog::create([
            'user' => auth()->user()->role,
            'activity' => 'Hapus COA',
            'related_data' => $id,
        ]);
    }

    return redirect()->route('coas.index')->with('success', 'COA berhasil dihapus.');  
}
}  