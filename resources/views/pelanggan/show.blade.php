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
    <h1>Detail Pelanggan</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $p->nama_lengkap }}</h5>
            <p><strong>Jenis Kelamin:</strong> {{ $p->jenis_kelamin }}</p>
            <p><strong>Tanggal Lahir:</strong> {{ \Carbon\Carbon::parse($p->tanggal_lahir)->format('d-m-Y') }}</p>
            <p><strong>Nomor Telepon:</strong> {{ $p->nomor_telepon }}</p>
            <p><strong>Alamat:</strong> {{ $p->alamat }}</p>
            <p><strong>Jenis Membership:</strong> {{ $p->jenis_membership }}</p>
            <p><strong>Tanggal Mulai Membership:</strong> {{ \Carbon\Carbon::parse($p->tanggal_mulai_membership)->format('d-m-Y') }}</p>
            <p><strong>Tanggal Berakhir Membership:</strong> {{ \Carbon\Carbon::parse($p->tanggal_berakhir_membership)->format('d-m-Y') }}</p>
            <p><strong>Status Member:</strong> {{ $p->status_member }}</p>

            <a href="/pelanggan" class="btn btn-dark btn-sm shadow-sm"
   style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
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