@extends('layouts.app')  
  
@push('styles')
<style>
      /* ...existing code... */
    .table thead th, .table thead {
        background: #000 !important;
        color: #fff !important;
        border-color: #222 !important;
        text-align: center;
    }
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
    /* Custom pagination warna hitam */
    .pagination .page-link {
        background: #181818;
        color: #bbb;
        border: 1px solid #222;
    }
    .pagination .page-item.active .page-link {
        background: #fff;
        color: #181818;
        border-color: #222;
        font-weight: bold;
    }
    .pagination .page-link:hover, .pagination .page-link:focus {
        background: #222;
        color: #fff;
        border-color: #222;
    }
    .credit-entry td {
        padding-left: 30px;
    }
    .table th, .table td {
        vertical-align: middle !important;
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
        <div class="container">
    <h1 class="mb-4">Laporan Kas Harian</h1>

    <!-- Date Filter Form -->
    <form action="{{ route('laporan-kas-harian.index') }}" method="GET" class="mb-4">
        <div class="form-group row">
            <label for="filter_date" class="col-sm-2 col-form-label">Pilih Tanggal</label>
            <div class="col-sm-4">
                <input type="date" name="filter_date" id="filter_date" class="form-control"
                    value="{{ $date }}">
            </div>
            <div class="col-sm-2">
                <button type="submit" class="btn btn-dark" style="color:#fff !important; background:#222 !important; font-weight:bold;">Filter</button>
            </div>
        </div>
    </form>

    <div class="row">
        <!-- Card for Penerimaan Kas -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    Penerimaan Kas ({{ $date }})
                </div>
                <div class="card-body">
                    @if($penerimaanKas->isEmpty())
                        <p class="text-center mb-0">Tidak ada data penerimaan kas untuk tanggal ini.</p>
                    @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-striped align-middle mb-0">
                            <thead class="text-center">
                                <tr>
                                    <th style="width: 20%;">Tanggal</th>
                                    <th style="width: 25%;">Pelanggan</th>
                                    <th style="width: 25%;">Trainer</th>
                                    <th style="width: 15%;">Jumlah</th>
                                    <th style="width: 15%;">Metode</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($penerimaanKas as $item)
                                <tr>
                                    <td class="text-center">{{ $item->tanggal_transaksi }}</td>
                                    <td>{{ optional($item->pelanggan)->nama_lengkap ?? '-' }}</td>
                                    <td>{{ optional($item->trainer)->nama_lengkap ?? '-' }}</td>
                                    <td class="text-end">Rp {{ number_format($item->jumlah_pembayaran, 2, ',', '.') }}</td>
                                    <td class="text-center">{{ $item->metode_pembayaran }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-center">Total Penerimaan Kas</th>
                                    <th colspan="2" class="text-end">Rp {{ number_format($totalPenerimaan, 2, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Card for Pengeluaran Kas -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    Pengeluaran Kas ({{ $date }})
                </div>
                <div class="card-body">
                    @if($pengeluaranKas->isEmpty())
                        <p class="text-center mb-0">Tidak ada data pengeluaran kas untuk tanggal ini.</p>
                    @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-striped align-middle mb-0">
                            <thead class="text-center">
                                <tr>
                                    <th style="width: 30%;">Tanggal</th>
                                    <th style="width: 45%;">Akun</th>
                                    <th style="width: 25%;">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pengeluaranKas as $item)
                                <tr>
                                    <td class="text-center">{{ $item->tanggal_transaksi }}</td>
                                    <td>{{ $item->coa->nama_akun ?? 'Akun Tidak Ditemukan' }}</td>
                                    <td class="text-end">Rp {{ number_format($item->jumlah_pengeluaran, 2, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-center">Total Pengeluaran Kas</th>
                                    <th class="text-end">Rp {{ number_format($totalPengeluaran, 2, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Final Balance Card -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    Saldo Akhir
                </div>
                <div class="card-body">
                    <h3 class="text-center mb-0">Rp {{ number_format($saldoAkhir, 2, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Loader hilang setelah halaman selesai dimuat (fade out, tampil minimal 1.5 detik)
    window.addEventListener('load', function() {
        setTimeout(function() {
            var loader = document.getElementById('loader-bg');
            loader.style.opacity = 0;
            setTimeout(function() {
                loader.style.display = 'none';
            }, 500); // waktu fade out
        }, 1500); // tampil minimal 1.5 detik
    });

    // Tampilkan loader saat submit filter atau klik pagination
    document.addEventListener('DOMContentLoaded', function() {
        // Saat submit filter
        var filterForm = document.getElementById('filterForm');
        if (filterForm) {
            filterForm.addEventListener('submit', function() {
                var loader = document.getElementById('loader-bg');
                loader.style.display = 'flex';
                loader.style.opacity = 1;
            });
        }
        // Saat klik pagination
        document.querySelectorAll('.pagination a').forEach(function(link) {
            link.addEventListener('click', function() {
                var loader = document.getElementById('loader-bg');
                loader.style.display = 'flex';
                loader.style.opacity = 1;
            });
        });
    });
</script>
@endpush