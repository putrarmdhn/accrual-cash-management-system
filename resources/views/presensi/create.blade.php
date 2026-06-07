@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Loader background */
    #loader-bg {
        position: fixed;
        top: 0; left: 0;
        width: 100vw; height: 100vh;
        z-index: 9999;
        background: rgba(0,0,0,0.7);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: opacity 0.5s;
    }
    .gold-loader {
        border: 8px solid #fff3;
        border-top: 8px solid rgba(0,0,0,0.7);
        border-radius: 50%;
        width: 70px;
        height: 70px;
        animation: spin 1s linear infinite;
        margin-bottom: 18px;
    }
    @keyframes spin {
        0% { transform: rotate(0deg);}
        100% { transform: rotate(360deg);}
    }
    .loader-text {
        color: rgba(0,0,0,0.7);
        font-family: 'Segoe UI', Arial, sans-serif;
        font-size: 1.5rem;
        font-weight: bold;
        letter-spacing: 2px;
        text-shadow: 1px 1px 8px rgba(0,0,0,0.5);
        margin-top: 8px;
        text-align: center;
    }
</style>
@endpush

@section('content')
<!-- Loader Spinner -->
<div id="loader-bg">
    <div class="gold-loader"></div>
    <div class="loader-text">
        <i class="fas fa-dumbbell"></i> Laqisya Gym<br>
        Memuat data...
    </div>
</div>

<div class="container">
    <h1 class="h3 mb-4 text-gray-800">Tambah Presensi</h1>

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    
    <form action="{{ route('presensi.store') }}" method="POST">
        @csrf
        <div class="form-group">
    <label for="trainer_id">Trainer</label>
    <select name="trainer_id" id="trainer_id" class="form-control select2-trainer" required>
        <option value="">-- Pilih Trainer --</option>
        @foreach ($trainers as $trainer)
            <option value="{{ $trainer->id }}">{{ $trainer->nama_lengkap }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="pelanggan_id">Member</label>
    <select name="pelanggan_id" id="pelanggan_id" class="form-control select2-member" required>
        <option value="">-- Pilih Member --</option>
        @foreach ($pelanggans as $pelanggan)
            <option value="{{ $pelanggan->id }}">{{ $pelanggan->nama_lengkap }}</option>
        @endforeach
    </select>
</div>
        <div class="form-group">
            <label for="tanggal_sesi">Tanggal Sesi</label>
            <input type="date" name="tanggal_sesi" id="tanggal_sesi" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="waktu_mulai">Waktu Mulai</label>
            <input type="time" name="waktu_mulai" id="waktu_mulai" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="waktu_selesai">Waktu Selesai</label>
            <input type="time" name="waktu_selesai" id="waktu_selesai" class="form-control" required>
        </div>


        <div class="form-group">
    <label for="latihan">Latihan</label>
    <select name="latihan" id="latihan" class="form-control" required>
        <option value="">-- Pilih Latihan --</option>
        <option value="Barbell Squat">Barbell Squat</option>
        <option value="Leg Press">Leg Press</option>
        <option value="Lunges (Dumbbell atau Barbell)">Lunges (Dumbbell atau Barbell)</option>
        <option value="Romanian Deadlift">Romanian Deadlift</option>
        <option value="Leg Curl (Machine)">Leg Curl (Machine)</option>
        <option value="Leg Extension (Machine)">Leg Extension (Machine)</option>
        <option value="Standing Calf Raise">Standing Calf Raise</option>
        <option value="Seated Calf Raise">Seated Calf Raise</option>
        <option value="Goblet Squat">Goblet Squat</option>
        <option value="Step-Up (dengan Dumbbell atau Barbell)">Step-Up (dengan Dumbbell atau Barbell)</option>
        <option value="Sumo Squat">Sumo Squat</option>
        <option value="Bulgarian Split Squat">Bulgarian Split Squat</option>
        <option value="Glute Bridge">Glute Bridge</option>
        <option value="Hip Thrust (Barbell atau Machine)">Hip Thrust (Barbell atau Machine)</option>
        <option value="Jump Squat (Plyometric)">Jump Squat (Plyometric)</option>
    </select>
</div>

        <div class="mt-3 d-flex">
            <a href="{{ route('presensi.index') }}" class="btn btn-secondary me-2" style="font-weight:bold; color:#fff;">Kembali</a>
            <button type="submit" class="btn btn-dark" style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
    Simpan
</button>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    // Loader hilang setelah halaman selesai dimuat (fade out, tampil minimal 1.2 detik)
    window.addEventListener('load', function() {
        setTimeout(function() {
            var loader = document.getElementById('loader-bg');
            loader.style.opacity = 0;
            setTimeout(function() {
                loader.style.display = 'none';
            }, 500);
        }, 1200);
    });

    // Tampilkan loader saat submit form create
    document.addEventListener('DOMContentLoaded', function() {
        var createForm = document.getElementById('createForm');
        if (createForm) {
            createForm.addEventListener('submit', function() {
                var loader = document.getElementById('loader-bg');
                loader.style.display = 'flex';
                loader.style.opacity = 1;
            });
        }
        // Aktifkan select2 pada select trainer dan member
        $('#trainer_id').select2({ width: '100%', placeholder: 'Cari Trainer' });
        $('#pelanggan_id').select2({ width: '100%', placeholder: 'Cari Member' });
    });
</script>
@endpush