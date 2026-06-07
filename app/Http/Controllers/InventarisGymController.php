<?php

namespace App\Http\Controllers;

use App\Models\InventarisGym;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon; // Pastikan ini ada

class InventarisGymController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inventaris = InventarisGym::orderBy('created_at', 'desc')->paginate(10)->onEachSide(1);
        return view('inventaris_gym.index', compact('inventaris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('inventaris_gym.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'nama_alat' => 'required|string',
        'jumlah_unit' => 'required|integer|min:1',
        'status' => 'required|in:baik,rusak,perlu servis',
        'tgl_pembelian' => 'required|date',
        'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        $path = $request->file('foto')->store('inventaris', 'public');
        $validated['foto'] = $path;
    }

    // Hitung jadwal servis otomatis 3 bulan setelah tgl pembelian
    $jadwalServis = Carbon::parse($validated['tgl_pembelian'])->addMonths(3)->format('Y-m-d');
    $validated['jadwal_servis_rutin'] = $jadwalServis;

    // Cek apakah jadwal servis jatuh pada hari ini
    if ($jadwalServis == Carbon::today()->format('Y-m-d')) {
        $validated['status'] = 'perlu servis'; // Ubah status menjadi 'perlu servis'
    }

    InventarisGym::create($validated);

    return redirect()->route('inventaris-gym.index')->with('success', 'Data inventaris berhasil ditambahkan.');
}

    /**
     * Display the specified resource.
     */
    public function show(InventarisGym $inventarisGym)
    {
        return response()->json($inventarisGym);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InventarisGym $inventarisGym)
    {
        return view('inventaris_gym.edit', compact('inventarisGym'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InventarisGym $inventarisGym)
{
    $validated = $request->validate([
        'nama_alat' => 'required|string',
        'jumlah_unit' => 'required|integer|min:1',
        'status' => 'required|in:baik,rusak,perlu servis',
        'tgl_pembelian' => 'required|date',
        'jadwal_servis_rutin' => 'required|date',
        'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        if ($inventarisGym->foto) {
            Storage::disk('public')->delete($inventarisGym->foto);
        }
        $path = $request->file('foto')->store('inventaris', 'public');
        $validated['foto'] = $path;
    }

    // Jangan overwrite jadwal_servis_rutin, pakai nilai dari form
    // Jika ingin proteksi validasi status otomatis ketika jatuh tempo,
    // lakukan di bagian lain (misal pada event observer atau service)

    $inventarisGym->update($validated);

    return redirect()->route('inventaris-gym.index')->with('success', 'Data berhasil diperbarui.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InventarisGym $inventarisGym)
    {
        // Hapus foto juga jika ada
        if ($inventarisGym->foto) {
            Storage::disk('public')->delete($inventarisGym->foto);
        }

        $inventarisGym->delete();
        return response()->json(['message' => 'Data berhasil dihapus.']);
    }
}
