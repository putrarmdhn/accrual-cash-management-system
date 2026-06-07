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
    /* Custom styles for select dropdown */
    select {
        color: #333 !important;
        background-color: #fff !important;
        border: 1px solid #ddd;
        padding: 10px;
        font-size: 16px;
        appearance: none;
    }
    select option {
        color: #333 !important;
        background-color: #fff !important;
    }
    select:focus {
        border-color: #6a1b9a;
        outline: none;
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

<div id="content-wrapper" class="d-flex flex-column">
    <!-- Main Content -->
    <div id="content">
        <!-- Page Heading -->
        <div class="container-fluid">
            <div class="container">
        <h1>Tambah Transaksi Pengeluaran Kas</h1>

        <form action="{{ route('transaksi_pengeluaran.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="tanggal_transaksi">Tanggal Transaksi</label>
                <input type="date" name="tanggal_transaksi" id="tanggal_transaksi" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="id_akun">ID Akun</label>
                <select name="id_akun" id="id_akun" class="form-control" required>
                    <option value="">Pilih Akun</option>
                    @foreach ($coas as $coa)
                        <option value="{{ $coa->id }}">{{ $coa->id }} - {{ $coa->kode }} - {{ $coa->nama_akun }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="jumlah_pengeluaran">Jumlah Pengeluaran (IDR)</label>
                <input type="number" name="jumlah_pengeluaran" id="jumlah_pengeluaran" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea name="keterangan" id="keterangan" class="form-control" rows="3"></textarea>
            </div>

            <div class="mt-3 d-flex">
                            <a href="{{ route('trainers.index') }}" class="btn btn-secondary me-2" style="font-weight:bold; color:#fff;">Batal</a>
                            <button type="submit" class="btn btn-dark" style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
    Simpan
</button>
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
    });
</script>
@endpush