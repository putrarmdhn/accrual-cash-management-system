@extends('layouts.app')

@push('styles')
<style>
    .table th, .table td {
    text-align: center;
    vertical-align: middle;
}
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
  
            <!-- Page Heading -->  
            <div class="container-fluid">  
  
                <!-- Page Title -->  
                <h1 class="h3 mb-4 text-gray-800">Transaksi Pengeluaran Kas</h1>  

                <!-- Add New Transaction Button -->
            @if(Auth::user()->role == 'admin')
<a href="{{ route('transaksi_pengeluaran.create') }}" class="btn btn-dark mb-3"
   style="background:#111; color:#fff; font-weight:bold; border:none;">
    Tambah Transaksi
</a>
@endif
  
                <!-- Search and Filter Form -->  
                <form method="GET" action="{{ route('transaksi_pengeluaran.index') }}" class="mb-3">  
                    <div class="row">  
                        <!-- Search by Account ID or Description -->  
                        <div class="col-md-3">  
                            <input type="text" name="search" class="form-control" placeholder="Cari ID Akun atau Keterangan" value="{{ request('search') }}">  
                        </div>  
  
                        <!-- Submit Button -->  
                        <div class="col-auto">
<button type="submit" class="btn btn-dark btn-sm px-4" style="background:#111; color:#fff; font-weight:bold; border:none;">
    Filter
</button>
                        </div>  
                    </div>  
                </form>  
  
                @if ($transaksis->isEmpty())  
                    <div class="alert alert-warning">  
                        <strong>Belum ada data transaksi pengeluaran kas.</strong>  
                    </div>  
                @else  
                    <!-- Table -->  
                    <div class="card shadow mb-4">  
                        <div class="card-body">  
                            <table class="table table-striped">  
                                <thead>  
    <tr>  
        <th>ID Transaksi</th>  
        <th>Tanggal Transaksi</th>  
        <th>ID Akun</th>  
        <th>Jumlah Pengeluaran</th>  
        <th>Keterangan</th>  
        <th>Aksi</th>  
    </tr>  
</thead>  
<tbody>  
    @foreach ($transaksis as $transaksi)  
        <tr>  
            <td>{{ $transaksi->id_transaksi }}</td>  
            <td>{{ $transaksi->tanggal_transaksi }}</td>  
            <td>{{ $transaksi->id_akun }}</td>  
            <td>Rp {{ number_format($transaksi->jumlah_pengeluaran, 2) }}</td>  
            <td>{{ $transaksi->keterangan }}</td>  
            <td>  
                <!-- Detail Button -->  
                <a href="{{ route('transaksi_pengeluaran.show', $transaksi->id_transaksi) }}" class="btn btn-info btn-sm" style="color:#222; font-weight:bold;">Detail</a>  
                @if(Auth::user()->role == 'admin')
                <!-- Edit Button -->  
                <a href="{{ route('transaksi_pengeluaran.edit', $transaksi->id_transaksi) }}" class="btn btn-warning btn-sm" style="color:#222; font-weight:bold;">Edit</a>  
                <!-- Delete Form -->  
                {{-- <form action="{{ route('transaksi_pengeluaran.destroy', $transaksi->id_transaksi) }}" method="POST" style="display:inline;">  
                    @csrf  
                    @method('DELETE')  
                    <button type="submit" class="btn btn-danger btn-sm" style="color:#222; font-weight:bold;" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>  
                </form>   --}}
                @endif  
                                            </td>  
                                        </tr>  
                                    @endforeach  
                                </tbody>  
                            </table>  
  
                            <!-- Pagination Links -->  
                            <div class="d-flex justify-content-center">  
                                {{ $transaksis->links() }}  
                            </div>  
                        </div>  
                    </div>  
                @endif  
  
            </div>  
        </div>  
        <!-- End of Main Content -->  
  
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