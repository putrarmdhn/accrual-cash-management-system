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
    .table th, .table td {
        vertical-align: middle !important;
    }
    /* Tabel header lebih hitam */
    .table thead th {
        background: #111 !important;
        color: #fff !important;
        border-color: #222 !important;
        text-align: center;
    }
    .table-bordered {
        border-color: #222 !important;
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
        <div class="container" style="max-width: 950px;"> 
            <h1 class="h3 mb-4">Buku Besar</h1>

            <div class="card mb-5 shadow-sm">
                <div class="card-body">
                    <form method="GET" action="{{ route('buku-besar.index') }}" id="filterForm">
                        <div class="form-row row align-items-end">
                            <div class="form-group col-md-4 mb-3">
                                <label for="account">Pilih Akun</label>
                                <select name="account" id="account" class="form-control">
                                    <option value="">Pilih Akun</option>
                                    @foreach ($coas as $coa)
                                        <option value="{{ $coa->id }}" {{ $coa->id == $selectedAccount ? 'selected' : '' }}>
                                            {{ $coa->kode }} - {{ $coa->nama_akun }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3 mb-3">
                                <label for="month">Bulan</label>
                                <select name="month" id="month" class="form-control">
                                    @foreach ($months as $key => $month)
                                        <option value="{{ $key }}" {{ $selectedMonth == $key ? 'selected' : '' }}>
                                            {{ $month }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3 mb-3">
                                <label for="year">Tahun</label>
                                <input type="number" name="year" id="year" class="form-control" value="{{ $selectedYear }}">
                            </div>
                            <div class="col-md-2 mb-3">
                                <button type="submit" class="btn btn-dark w-100" style="color:#fff !important; background:#222 !important; font-weight:bold;">Tampilkan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if ($selectedAccount && $coaSelected)
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">
                            Akun: <strong>{{ $coaSelected->kode }} - {{ $coaSelected->nama_akun }}</strong><br>
                            Saldo Awal: <strong>{{ number_format($saldoAwal, 2) }}</strong>
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm">
                                <thead>
                                    <tr>
                                        <th class="text-center">Tanggal</th>
                                        <th class="text-center">No. Ref</th>
                                        <th class="text-center">Keterangan</th>
                                        <th class="text-center">Debit</th>
                                        <th class="text-center">Kredit</th>
                                        <th class="text-center">Saldo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $runningBalance = $saldoAwal; @endphp
                                    @foreach ($transactions as $transaction)
                                        @php
                                            $runningBalance += $transaction->debit;
                                            $runningBalance -= $transaction->credit;
                                            $tanggalTransaksi = $transaction->transaction->tanggal_transaksi
                                                ?? $transaction->expenseTransaction->tanggal_transaksi
                                                ?? $transaction->created_at;
                                        @endphp
                                        <tr>
                                            <td class="text-center">{{ \Carbon\Carbon::parse($tanggalTransaksi)->format('d-m-Y') }}</td>
                                            <td class="text-center">{{ $transaction->coa->kode ?? '-' }}</td>
                                            <td>{{ $transaction->description }}</td>
                                            <td class="text-end">{{ number_format($transaction->debit, 2) }}</td>
                                            <td class="text-end">{{ number_format($transaction->credit, 2) }}</td>
                                            <td class="text-end">{{ number_format($runningBalance, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            <h5>Saldo Akhir: <strong>{{ number_format($runningBalance, 2) }}</strong></h5>
                        </div>
                    </div>
                </div>
            @endif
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