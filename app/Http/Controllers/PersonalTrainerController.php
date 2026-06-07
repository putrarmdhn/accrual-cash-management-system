<?php

namespace App\Http\Controllers;

use App\Models\PersonalTrainer;
use Illuminate\Http\Request;

class PersonalTrainerController extends Controller
{
    // Display a listing of the trainers with pagination
    public function index(Request $request)
    {
        $query = PersonalTrainer::query();

        // Search by name
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_lengkap', 'like', '%' . $request->search . '%');
        }

        // Filter by status (Active / Inactive)
        if ($request->has('status_aktif') && $request->status_aktif != '') {
            $query->where('status_aktif', $request->status_aktif);
        }

        // Filter by gender
        if ($request->has('jenis_kelamin') && $request->jenis_kelamin != '') {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // Paginate results
        $trainers = $query->paginate(10);

        return view('trainers.index', compact('trainers'));
    }

    // Show the form for creating a new trainer
    public function create()
    {
        return view('trainers.create');
    }

    // Store a newly created trainer in the database
    public function store(Request $request)
    {
        // Validate the form inputs
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nomor_telepon' => 'required|string|max:20',
            'status_aktif' => 'required|string|max:20',
            // 'jadwal_tersedia' => 'nullable|string',
        ]);

        // Create a new trainer
        PersonalTrainer::create($validated);

        // Redirect to the index page with pagination
        return redirect()->route('trainers.index');  // The paginated list will be shown after the redirect
    }

    // Show the form for editing the specified trainer
    public function edit($id)
    {
        // Find the trainer by ID
        $trainer = PersonalTrainer::findOrFail($id);

        // Return the view with the trainer data
        return view('trainers.edit', compact('trainer'));
    }

    // Update the specified trainer in the database
    public function update(Request $request, $id)
    {
        // Find the trainer by ID
        $trainer = PersonalTrainer::findOrFail($id);

        // Validate the form inputs
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nomor_telepon' => 'required|string|max:20',
            'status_aktif' => 'required|string|max:20',
            // 'jadwal_tersedia' => 'nullable|string',
        ]);

        // Update the trainer's data
        $trainer->update($validated);

        // Redirect back to the index page with a success message
        return redirect()->route('trainers.index');
    }

    // Remove the specified trainer from the database
    public function destroy($id)
    {
        // Find the trainer by ID
        $trainer = PersonalTrainer::findOrFail($id);

        // Delete the trainer
        $trainer->delete();

        // Redirect back to the index page with a success message
        return redirect()->route('trainers.index');
    }
}
