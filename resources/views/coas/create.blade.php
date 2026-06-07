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
    <h1>Tambah COA</h1>  

    <form action="{{ route('coas.store') }}" method="POST" id="createForm">  
        @csrf  
        <div class="form-group">  
            <label for="kode">Kode</label>  
            <input type="text" name="kode" id="kode" class="form-control" required>  
        </div>  
        <div class="form-group">  
            <label for="nama_akun">Nama Akun</label>  
            <input type="text" name="nama_akun" id="nama_akun" class="form-control" required>  
        </div>  
        <div class="form-group">  
            <label for="tipe">Tipe</label>  
            <select name="tipe" id="tipe" class="form-control" required>  
                <option value="Debit">Debit</option>  
                <option value="Kredit">Kredit</option>  
            </select>  
        </div>  

        <div class="mt-3 d-flex">
            <a href="{{ route('coas.index') }}" class="btn btn-secondary me-2" style="font-weight:bold; color:#fff;">Batal</a>
<button type="submit" class="btn btn-dark" style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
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