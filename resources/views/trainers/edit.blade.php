@extends('layouts.app')

@push('styles')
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
    <h1>Edit Trainer</h1>

    <form action="{{ route('trainers.update', $trainer->id) }}" method="POST" id="editForm">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $trainer->nama_lengkap) }}" required>
        </div>
        <div class="form-group">
            <label for="jenis_kelamin">Jenis Kelamin</label>
            <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                <option value="Laki-laki" {{ old('jenis_kelamin', $trainer->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin', $trainer->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $trainer->tanggal_lahir) }}" required>
        </div>
        <div class="form-group">
            <label for="nomor_telepon">Nomor Telepon</label>
            <input type="text" name="nomor_telepon" id="nomor_telepon" class="form-control" value="{{ old('nomor_telepon', $trainer->nomor_telepon) }}" required>
        </div>
        <div class="form-group">
            <label for="status_aktif">Status Aktif</label>
            <select name="status_aktif" id="status_aktif" class="form-control" required>
                <option value="Aktif" {{ old('status_aktif', $trainer->status_aktif) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ old('status_aktif', $trainer->status_aktif) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>
        {{-- <div class="form-group">
            <label for="jadwal_tersedia">Jadwal Tersedia</label>
            <input type="text" name="jadwal_tersedia" id="jadwal_tersedia" class="form-control" value="{{ old('jadwal_tersedia', $trainer->jadwal_tersedia) }}" required>
        </div> --}}

        <div class="mt-3 d-flex">
            <a href="{{ route('trainers.index') }}" class="btn btn-secondary me-2" style="font-weight:bold; color:#fff;">Kembali</a>
            <button type="submit" class="btn btn-dark"
    style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
    Simpan
</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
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

    // Tampilkan loader saat submit form edit
    document.addEventListener('DOMContentLoaded', function() {
        var editForm = document.getElementById('editForm');
        if (editForm) {
            editForm.addEventListener('submit', function() {
                var loader = document.getElementById('loader-bg');
                loader.style.display = 'flex';
                loader.style.opacity = 1;
            });
        }
    });
</script>
@endpush