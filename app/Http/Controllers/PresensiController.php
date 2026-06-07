<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\PersonalTrainer;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Presensi::with(['trainer', 'pelanggan']);

        if ($request->has('nama_pelanggan') && $request->nama_pelanggan != '') {
            $query->whereHas('pelanggan', function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->nama_pelanggan . '%');
            });
        }

        if ($request->has('nama_trainer') && $request->nama_trainer != '') {
            $query->whereHas('trainer', function ($q) use ($request) {
                $q->where('nama_personal_trainer', 'like', '%' . $request->nama_trainer . '%');
            });
        }

        if ($request->has('status') && $request->status != '') {
    $query->whereHas('pelanggan', function ($q) use ($request) {
        if (request('status') == 'Aktif') {
            $q->where('status_member', 'Aktif')
              ->whereDate('tanggal_berakhir_membership', '>=', now()->toDateString());
        } elseif (request('status') == 'Tidak Aktif') {
            $q->where(function($sub) {
                $sub->where('status_member', '!=', 'Aktif')
                    ->orWhereNull('status_member')
                    ->orWhereDate('tanggal_berakhir_membership', '<', now()->toDateString());
            });
        }
    });
}

        // Ambil presensi terakhir per pelanggan-trainer
        $presensis = $query
            ->selectRaw('MAX(id) as id')
            ->groupBy('pelanggan_id', 'trainer_id')
            ->get()
            ->map(function ($p) {
                return Presensi::with(['trainer', 'pelanggan'])->find($p->id);
            });

        return view('presensi.index', compact('presensis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $trainers = PersonalTrainer::all();
        $pelanggans = Pelanggan::where('status_member', 'Aktif')
        ->whereDate('tanggal_berakhir_membership', '>=', now()->toDateString())
        ->get();
    return view('presensi.create', compact('trainers', 'pelanggans'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'trainer_id' => 'required|exists:personal_trainers,id',
        'pelanggan_id' => 'required|exists:pelanggans,id',
        'tanggal_sesi' => 'required|date',
        'waktu_mulai' => 'required|date_format:H:i',
        'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
        'latihan' => 'required|string',
    ]);

    // Gabungkan tanggal sesi dengan waktu mulai dan selesai
    $tanggal = $validated['tanggal_sesi'];
    $validated['waktu_mulai'] = $tanggal . ' ' . $validated['waktu_mulai'] . ':00';
    $validated['waktu_selesai'] = $tanggal . ' ' . $validated['waktu_selesai'] . ':00';

    // Sisa sesi sebelumnya
    $lastPresensi = Presensi::where('pelanggan_id', $validated['pelanggan_id'])
                            ->orderByDesc('created_at')
                            ->first();

    $sisaSebelumnya = $lastPresensi ? $lastPresensi->sisa_latihan : 12;

    if ($sisaSebelumnya <= 0) {
        return back()->with('error', 'Sesi latihan sudah habis!')->withInput();
    }

    $validated['sisa_latihan'] = $sisaSebelumnya - 1;
    $validated['status_kehadiran'] = 'Hadir';

    // Simpan latihan (langsung string)
    $validated['latihan'] = $request->latihan;

    Presensi::create($validated);

    return redirect()->route('presensi.index')->with('success', 'Presensi berhasil ditambahkan dan sesi berkurang.');
}

    /**
     * Display the specified resource.
     */
    public function show($pelanggan_id)
    {
        $riwayatLatihan = Presensi::with(['trainer', 'pelanggan'])
                            ->where('pelanggan_id', $pelanggan_id)
                            ->orderByDesc('waktu_mulai')
                            ->get();

        return view('presensi.show', compact('riwayatLatihan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit(Presensi $presensi)
{
    $trainers = PersonalTrainer::all();
    $pelanggans = Pelanggan::all();
    $latihan_options = [
        'Cardio',
        'Strength',
        'Flexibility',
        'Balance',
        'Barbell Squat',
        'Leg Press',
        'Lunges (Dumbbell atau Barbell)',
        'Romanian Deadlift',
        'Leg Curl (Machine)',
        'Leg Extension (Machine)',
        'Standing Calf Raise',
        'Seated Calf Raise',
        'Goblet Squat',
        'Step-Up (dengan Dumbbell atau Barbell)',
        'Sumo Squat',
        'Bulgarian Split Squat',
        'Glute Bridge',
        'Hip Thrust (Barbell atau Machine)',
        'Jump Squat (Plyometric)',
        // Tambahkan opsi lain sesuai kebutuhan
    ];
    return view('presensi.edit', compact('presensi', 'trainers', 'pelanggans', 'latihan_options'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Presensi $presensi)
{
    $validated = $request->validate([
        'trainer_id' => 'required|exists:personal_trainers,id',
        'pelanggan_id' => 'required|exists:pelanggan,id',
        'tanggal_sesi' => 'required|date',
        'waktu_mulai' => 'required|date_format:Y-m-d\TH:i',
        'waktu_selesai' => 'required|date_format:Y-m-d\TH:i|after:waktu_mulai',
        'latihan' => 'required|string',
        'status_kehadiran' => 'required|in:Hadir,Tidak Hadir,Sesi Kadaluarsa,Sudah Digunakan',
    ]);

    $validated['latihan'] = $request->latihan;

    $presensi->update($validated);

    return redirect()->route('presensi.index')->with('success', 'Presensi berhasil diperbarui.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Presensi $presensi)
    {
        $pelangganId = $presensi->pelanggan_id;
        $presensi->delete();

        return redirect()->route('presensi.show', $pelangganId)
                        ->with('success', 'Presensi berhasil dihapus!');
    }
}
