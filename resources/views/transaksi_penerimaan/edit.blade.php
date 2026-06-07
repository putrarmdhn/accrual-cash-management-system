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
    <h1>Edit Transaksi Penerimaan Kas</h1>  

    <form action="{{ route('transaksi_penerimaan.update', $transaksi->id_transaksi) }}" method="POST" id="editForm">  
        @csrf  
        @method('PUT')  
        <div class="form-group">  
            <label for="tanggal_transaksi">Tanggal Transaksi</label>  
            <input type="date" name="tanggal_transaksi" id="tanggal_transaksi" class="form-control" value="{{ $transaksi->tanggal_transaksi }}" required>  
        </div>  
        <div class="form-group">  
            <label for="id_pelanggan">ID Pelanggan</label>  
            <input type="text" name="id_pelanggan" id="id_pelanggan" class="form-control" value="{{ $transaksi->id_pelanggan }}" required>  
        </div>  
        <div class="form-group">  
            <label for="id_trainer">ID Trainer (opsional)</label>  
            <input type="text" name="id_trainer" id="id_trainer" class="form-control" value="{{ $transaksi->id_trainer }}">  
        </div>  
        <div class="form-group">  
            <label for="jenis_layanan">Jenis Layanan</label>  
            <input type="text" name="jenis_layanan" id="jenis_layanan" class="form-control" value="{{ $transaksi->jenis_layanan }}" required>  
        </div>  
        <div class="form-group">  
            <label for="jumlah_pembayaran">Jumlah Pembayaran (IDR)</label>  
            <input type="number" name="jumlah_pembayaran" id="jumlah_pembayaran" class="form-control" value="{{ $transaksi->jumlah_pembayaran }}" required>  
        </div>  
        <div class="form-group">  
            <label for="metode_pembayaran">Metode Pembayaran</label>  
            <select name="metode_pembayaran" id="metode_pembayaran" class="form-control" required>  
                <option value="Tunai" {{ $transaksi->metode_pembayaran == 'Tunai' ? 'selected' : '' }}>Tunai</option>  
                <option value="Kartu Debit" {{ $transaksi->metode_pembayaran == 'Kartu Debit' ? 'selected' : '' }}>Kartu Debit</option>  
                <option value="Transfer Bank" {{ $transaksi->metode_pembayaran == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>  
                <option value="QR" {{ $transaksi->metode_pembayaran == 'QR' ? 'selected' : '' }}>QR</option>  
            </select>  
        </div>  
        <div class="form-group">  
            <label for="keterangan">Keterangan</label>  
            <textarea name="keterangan" id="keterangan" class="form-control" rows="3">{{ $transaksi->keterangan }}</textarea>  
        </div>  

        <div class="mt-3 d-flex">
            <a href="{{ route('transaksi_penerimaan.index') }}" class="btn btn-secondary me-2" style="font-weight:bold; color:#fff;">Kembali</a>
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