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
            <div class="container-fluid">  
                {{-- Notifikasi sukses --}}
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3 shadow"
                    style="background:#181818; color:#fff; border:1px solid #333; font-weight:bold;">
                    <i class="fas fa-check-circle fa-lg me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mt-3 shadow"
                    style="background:#181818; color:#fff; border:1px solid #333; font-weight:bold;">
                    <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
  
                <!-- Page Title -->  
                <h1 class="h3 mb-4 text-gray-800">Master Data COA</h1>  
  
                <!-- Add New COA Button (hanya admin) -->  
                @if(Auth::user()->role == 'admin')
                <a href="{{ route('coas.create') }}" class="btn btn-dark mb-3"
                    style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
                    Tambah COA
                </a>
                @endif
  
                <!-- Search and Filter Form -->  
                <form method="GET" action="{{ route('coas.index') }}" class="mb-3" id="filterForm">  
                    <div class="row">  
                        <!-- Search by Kode -->  
                        <div class="col-md-3">  
                            <input type="text" name="search" class="form-control" placeholder="Cari Kode COA" value="{{ request('search') }}">  
                        </div>  
  
                        <!-- Filter by Tipe -->  
                        <div class="col-md-3">  
                            <select name="tipe" class="form-control">  
                                <option value="">Semua Tipe</option>  
                                <option value="Debit" {{ request('tipe') == 'Debit' ? 'selected' : '' }}>Debit</option>  
                                <option value="Kredit" {{ request('tipe') == 'Kredit' ? 'selected' : '' }}>Kredit</option>  
                            </select>  
                        </div>  
  
                        <!-- Submit Button -->  
                        <div class="col-auto">
                            <button type="submit" class="btn btn-dark btn-sm px-4"
                                style="background:#111 !important; color:#fff !important; border:none; font-weight:bold; font-size:0.98rem;">
                                Filter
                            </button>
                        </div>
                    </div>  
                </form>  
  
                @if ($coas->isEmpty())  
                    <div class="alert alert-warning">  
                        <strong>Belum ada data COA.</strong>  
                    </div>  
                @else  
                    <!-- Table -->  
                    <div class="card shadow mb-4">  
                        <div class="card-body">  
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">ID</th>
                                        <th class="text-center">Kode</th>
                                        <th class="text-center">Nama Akun</th>
                                        <th class="text-center">Tipe</th>
                                        @if(Auth::user()->role == 'admin')
                                            <th class="text-center">Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($coas as $coa)
                                    <tr>
                                        <td class="text-center">{{ $coa->id }}</td>
                                        <td class="text-center">{{ $coa->kode }}</td>
                                        <td>{{ $coa->nama_akun }}</td>
                                        <td class="text-center">{{ $coa->tipe }}</td>
                                        @if(Auth::user()->role == 'admin')
                                        <td class="text-center">
                                            <a href="{{ route('coas.edit', $coa->id) }}" class="btn btn-warning btn-sm" style="background:#FFD700; color:#222; border:none; font-weight:bold;">
                                                Edit
                                            </a>
                                            <form action="{{ route('coas.destroy', $coa->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                            </form>
                                        </td>
                                        @endif
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
  
                            <!-- Pagination Links -->
                            <div class="d-flex justify-content-center">
                                <nav>
                                    {{ $coas->onEachSide(1)->links('pagination::bootstrap-4') }}
                                </nav>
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