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
    <h1>Detail Transaksi Penerimaan Kas</h1>  

    <div class="card">  
        <div class="card-body">  
            <h5 class="card-title">ID Transaksi: {{ $transaksi->id_transaksi }}</h5>  
            <p><strong>Tanggal Transaksi:</strong> {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d-m-Y') }}</p>  
            <p><strong>ID Pelanggan:</strong> {{ $transaksi->id_pelanggan }}</p>  
            <p><strong>ID Trainer:</strong> {{ $transaksi->id_trainer ?? 'Tidak ada' }}</p>  
            <p><strong>Jenis Layanan:</strong> {{ $transaksi->jenis_layanan }}</p>  
            <p><strong>Jumlah Pembayaran:</strong> {{ number_format($transaksi->jumlah_pembayaran, 2) }} IDR</p>  
            <p><strong>Metode Pembayaran:</strong> {{ $transaksi->metode_pembayaran }}</p>  
            <p><strong>Keterangan:</strong> {{ $transaksi->keterangan }}</p>  

           <a href="/transaksi_penerimaan" class="btn btn-dark btn-sm shadow-sm"
   style="background:#111; color:#fff; font-weight:bold; border:none;">
    <i class="fas fa-arrow-left fa-sm me-1"></i> Kembali
</a>
        </div>  
    </div>  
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
</script>
@endpush