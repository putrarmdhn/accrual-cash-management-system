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
            <h1>Jurnal Umum</h1>

            <!-- Filter Form -->
            <form method="GET" action="{{ route('journal-entries.index') }}" class="mb-4" id="filterForm">
                <div class="form-group row">
                    <label for="filter_month" class="col-sm-2 col-form-label">Pilih Bulan</label>
                    <div class="col-sm-4">
                        <select name="filter_month" id="filter_month" class="form-control">
                            @foreach (range(1, 12) as $month)
                                <option value="{{ $month }}" {{ request('filter_month', date('m')) == $month ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <button type="submit" class="btn btn-dark" style="color:#fff !important; background:#222 !important; font-weight:bold;">Filter</button>
                    </div>
                </div>
            </form>

            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr class="text-center">
                        <th>Tanggal</th>
                        <th>No Akun / Ref</th>
                        <th>Nama Akun</th>
                        <th>Debit</th>
                        <th>Kredit</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $lastDate = null; 
                        $totalDebit = 0;
                        $totalCredit = 0;
                    @endphp
                
                    @foreach ($entries as $entry)
                        @php
                            // Tentukan tanggal transaksi
                            $transactionDate = $entry->transaction ? $entry->transaction->tanggal_transaksi :
                                                ($entry->expenseTransaction ? $entry->expenseTransaction->tanggal_transaksi : null);
                            $totalDebit += $entry->debit;
                            $totalCredit += $entry->credit;
                        @endphp
                        <tr>
                            <td class="text-center align-middle">
                                @if ($lastDate !== \Carbon\Carbon::parse($transactionDate)->format('d/m/Y'))
                                    {{ \Carbon\Carbon::parse($transactionDate)->format('d/m/Y') }}
                                    @php $lastDate = \Carbon\Carbon::parse($transactionDate)->format('d/m/Y'); @endphp
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                @if($entry->coa)
                                    {{ $entry->coa->kode }}
                                @else
                                    -
                                @endif
                            </td>                                          
                            <td class="align-middle">
    {{ $entry->description }}
    @php
        // Cek jika baris ini adalah kredit (pendapatan) dan jenis layanan dari pelanggan
        $showPelanggan = false;
        if (
            $entry->credit > 0 &&
            $entry->transaction &&
            $entry->transaction->pelanggan &&
            in_array(optional($entry->transaction)->jenis_layanan, [
                'Pendaftaran Member',
                'Perpanjangan Membership Bulanan',
                'Kunjungan Harian (Per Visit)',
                'Layanan Personal Trainer'
            ])
        ) {
            $showPelanggan = true;
        }
    @endphp
    @if($showPelanggan)
        <span class="text-muted" style="font-size:90%;">
            (Pelanggan: {{ $entry->transaction->pelanggan->nama_lengkap }})
        </span>
    @endif
</td>
                            <td class="text-right align-middle">
                                @if($entry->debit > 0)
                                    Rp {{ number_format($entry->debit, 2, ',', '.') }}
                                @endif
                            </td>
                            <td class="text-right align-middle">
                                @if($entry->credit > 0)
                                    Rp {{ number_format($entry->credit, 2, ',', '.') }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>        

                <!-- Total Row -->
                <tfoot>
                    <tr class="font-weight-bold">
                        <td colspan="3" class="text-center"><strong>Total</strong></td>
                        <td class="text-right"><strong>Rp {{ number_format($totalDebit, 2, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>Rp {{ number_format($totalCredit, 2, ',', '.') }}</strong></td>
                    </tr>
                </tfoot>
            </table>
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