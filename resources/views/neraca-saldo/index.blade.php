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
    <h1 class="h3">Neraca Saldo</h1>

    <!-- Form untuk memilih bulan dan tahun -->
    <form action="{{ route('neraca-saldo.index') }}" method="GET" class="mb-4">
        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="month">Pilih Bulan</label>
                <select name="month" class="form-control">
                    @foreach (range(1, 12) as $monthOption)
                        <option value="{{ $monthOption }}" {{ $monthOption == $month ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($monthOption)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-4">
                <label for="year">Pilih Tahun</label>
                <input type="number" name="year" class="form-control" value="{{ $year }}">
            </div>

            <div class="form-group col-md-2 align-items-end">
                <label>.</label>
                <button type="submit" class="btn btn-dark btn-block" style="background:#222; color:#fff; font-weight:bold;">Tampilkan</button>
            </div>
        </div>
    </form>

    <!-- Tabel Neraca Saldo -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No. Kode</th>
                <th>Nama Akun</th>
                <th>Debit</th>
                <th>Kredit</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($neracaSaldo as $saldo)
            <tr>
                <td class="text-center">{{ $saldo->kode }}</td>
                <td>{{ $saldo->nama_akun }}</td>
                <td class="text-right">{{ number_format($saldo->debit, 2, ',', '.') }}</td>
                <td class="text-right">{{ number_format($saldo->credit, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-center">Total</td>
                <td class="text-right">{{ number_format($totalDebit, 2, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totalCredit, 2, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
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