<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        // Initialize query builder
        $query = Pelanggan::query();

        // Apply search filter by name
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_lengkap', 'like', '%' . $request->search . '%');
        }

        // Apply filter by gender
        if ($request->has('jenis_kelamin') && $request->jenis_kelamin != '') {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // Apply filter by membership type
        if ($request->has('jenis_membership') && $request->jenis_membership != '') {
            $query->where('jenis_membership', $request->jenis_membership);
        }

        // Fetch paginated results
        $pelanggans = $query->paginate(10);

        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        // Validate the incoming data
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'nomor_telepon' => 'required|string|max:20',
            'alamat' => 'nullable|string|max:255',
            'jenis_membership' => 'required|string|max:20',  // New field
            'tanggal_mulai_membership' => 'required|date',   // New field
            'tanggal_berakhir_membership' => 'required|date', // New field
            'status_member' => 'required|string|max:20',      // New field
        ]);

        // Create a new Pelanggan (customer) with the validated data
        Pelanggan::create($validated);

        // Redirect to the index page with success message
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        // Find the customer by id
        $p = Pelanggan::findOrFail($id);

        // Return the edit view with the customer's data
        return view('pelanggan.edit', compact('p'));
    }

    public function update(Request $request, $id)
    {
        // Validate the incoming data
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'nomor_telepon' => 'required|string|max:20',
            'alamat' => 'nullable|string|max:255',
            'jenis_membership' => 'required|string|max:20',  // New field
            'tanggal_mulai_membership' => 'required|date',   // New field
            'tanggal_berakhir_membership' => 'required|date', // New field
            'status_member' => 'required|string|max:20',      // New field
        ]);

        // Find the customer by ID and update their data
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($validated);

        // Redirect to the index page with success message
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diperbarui!');
    }

    public function show($id)
{
    // Find the customer by id
    $p = Pelanggan::findOrFail($id);

    // Return the detail view with the customer's data
    return view('pelanggan.show', compact('p'));
}


    public function destroy($id)
    {
        // Find the customer and delete them
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        // Redirect to the index page with success message
        return redirect()->route('pelanggan.index',)->with('success', 'Pelanggan berhasil dihapus!');
    }
}
