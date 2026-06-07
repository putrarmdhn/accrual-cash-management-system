@extends('layouts.app')

@push('styles')
<style>
    #loader-bg {
        position: fixed;
        top: 0; left: 0;
        width: 100vw; height: 100vh;
        z-index: 9999;
        background: rgba(0,0,0,0.7);
        display: none; /* Ubah display menjadi none */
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
<div id="loader-bg">
    <div class="gold-loader"></div>
    <div class="loader-text">
        <i class="fas fa-dumbbell"></i> Laqisya Gym<br>
        Memuat data...
    </div>
</div>

<div class="container">
    <h1 class="mb-4">Tambah Inventaris Gym</h1>

    <form action="{{ route('inventaris-gym.store') }}" method="POST" enctype="multipart/form-data" id="createForm">
        @csrf

        <div class="form-group mb-3">
            <label for="nama_alat">Nama Alat</label>
            <input type="text" name="nama_alat" id="nama_alat" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label for="jumlah_unit">Jumlah Unit</label>
            <input type="number" name="jumlah_unit" id="jumlah_unit" class="form-control" min="1" required>
        </div>

        <div class="form-group mb-3">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control" required>
                <option value="baik">Baik</option>
                <option value="rusak">Rusak</option>
                <option value="perlu servis">Perlu Servis</option>
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="tgl_pembelian">Tanggal Pembelian</label>
            <input type="date" name="tgl_pembelian" id="tgl_pembelian" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label for="jadwal_servis_rutin">Jadwal Servis Rutin</label>
            <input type="date" name="jadwal_servis_rutin" id="jadwal_servis_rutin" class="form-control" required readonly>
        </div>

        <div class="form-group mb-3">
            <label for="foto">Upload Foto (opsional)</label>
            <input type="file" name="foto" id="foto" class="form-control" accept="image/jpeg,image/png">
        </div>

        <div class="mt-4 d-flex">
            <a href="{{ route('inventaris-gym.index') }}" class="btn btn-secondary me-2" style="font-weight:bold; color:#fff;">Kembali</a>
            <button type="submit" class="btn btn-dark" style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sembunyikan loader setelah halaman dimuat
        var loader = document.getElementById('loader-bg');
        loader.style.display = 'none';

        var createForm = document.getElementById('createForm');
        if (createForm) {
            createForm.addEventListener('submit', function() {
                loader.style.display = 'flex'; // Tampilkan loader saat form disubmit
                loader.style.opacity = 1;
            });
        }

        // Event listener untuk mengupdate jadwal servis otomatis
        document.getElementById('tgl_pembelian').addEventListener('change', function() {
            var tglPembelian = new Date(this.value);
            tglPembelian.setMonth(tglPembelian.getMonth() + 3); // Tambah 3 bulan
            var jadwalServis = document.getElementById('jadwal_servis_rutin');
            jadwalServis.value = tglPembelian.toISOString().split('T')[0]; // Format YYYY-MM-DD
        });
    });
</script>
@endpush