@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    #loader-bg {
        position: fixed;
        top: 0; left: 0;
        width: 100vw; height: 100vh;
        z-index: 9999;
        background: rgba(0,0,0,0.7);
        display: none; /* default: hidden */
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
    <div id="content">
        <div class="container-fluid">
            <div class="container">
                <h1>Tambah Transaksi Penerimaan Kas</h1>

                <form action="{{ route('transaksi_penerimaan.store') }}" method="POST" id="createForm">
                    @csrf

                    <div class="form-group">
                        <label for="tanggal_transaksi">Tanggal Transaksi</label>
                        <input type="date" name="tanggal_transaksi" id="tanggal_transaksi" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="id_pelanggan">Pelanggan</label>
                        <select name="id_pelanggan" id="id_pelanggan" class="form-control" required>
                            <option value="">Pilih Pelanggan</option>
                            @foreach ($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->id }}">{{ $pelanggan->id }} - {{ $pelanggan->nama_lengkap }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="id_trainer">Trainer (opsional)</label>
                        <select name="id_trainer" id="id_trainer" class="form-control">
                            <option value="">Pilih Trainer</option>
                            @foreach ($trainers as $trainer)
                            <option value="{{ $trainer->id }}">{{ $trainer->id }}- {{ $trainer->nama_lengkap }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jenis_layanan">Jenis Layanan</label>
                        <select name="jenis_layanan" id="jenis_layanan" class="form-control" required>
                            <option value="">Pilih Jenis Layanan</option>
                            <option value="Pendaftaran Member">Pendaftaran Member</option>
                            <option value="Perpanjangan Membership Bulanan">Perpanjangan Membership Bulanan</option>
                            <option value="Kunjungan Harian (Per Visit)">Kunjungan Harian (Per Visit)</option>
                            <option value="Layanan Personal Trainer">Layanan Personal Trainer</option>
                            <option value="Penjualan Suplemen dan Minuman">Penjualan Suplemen dan Minuman</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_pembayaran">Jumlah Pembayaran (IDR)</label>
                        <input type="number" name="jumlah_pembayaran" id="jumlah_pembayaran" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="metode_pembayaran">Metode Pembayaran</label>
                        <select name="metode_pembayaran" id="metode_pembayaran" class="form-control" required>
                            <option value="Tunai">Tunai</option>
                            <option value="Kartu Debit">Kartu Debit</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="QR">QR</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mt-3 d-flex">
                        <a href="{{ route('transaksi_penerimaan.index') }}" class="btn btn-secondary me-2" style="font-weight:bold; color:#fff;">Batal</a>
                        <button type="submit" class="btn btn-dark" style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#id_pelanggan').select2({
            placeholder: "Pilih Pelanggan",
            allowClear: true,
            width: '100%'
        });
        $('#id_trainer').select2({
            placeholder: "Pilih Trainer",
            allowClear: true,
            width: '100%'
        });

        // Tampilkan loader hanya saat submit form
        $('#createForm').on('submit', function() {
            var loader = document.getElementById('loader-bg');
            if (loader) {
                loader.style.display = 'flex';
                loader.style.opacity = 1;
            }
        });
    });
</script>
@endpush