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
            <h1 class="h3 mb-4 text-gray-800">Master Data Pelanggan</h1>

            <!-- Add New Customer Button (hanya admin) -->
            @if(Auth::user()->role == 'admin')
            <a href="{{ route('pelanggan.create') }}" class="btn btn-dark mb-3"
                style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
                Tambah Pelanggan
            </a>
            @endif

            <!-- Search and Filter Form -->
            <form method="GET" action="{{ route('pelanggan.index') }}" class="mb-3" id="filterForm">
                <div class="row g-2 align-items-end">
                    <!-- Search by Name -->
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Cari Nama Pelanggan" value="{{ request('search') }}">
                    </div>

                    <!-- Filter by Gender -->
                    <div class="col-md-3">
                        <select name="jenis_kelamin" class="form-control">
                            <option value="">Semua Jenis Kelamin</option>
                            <option value="Laki-laki" {{ request('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ request('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <!-- Filter by Membership Type -->
                    <div class="col-md-3">
                        <select name="jenis_membership" class="form-control">
                            <option value="">Semua Membership</option>
                            <option value="Perbulan" {{ request('jenis_membership') == 'Perbulan' ? 'selected' : '' }}>Perbulan</option>
                            <option value="Pervisit" {{ request('jenis_membership') == 'Pervisit' ? 'selected' : '' }}>Pervisit</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <div class="col-auto">
                        <button type="submit" class="btn btn-dark btn-sm px-4"
                            style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
                            Filter
                        </button>
                    </div>
                </div>
            </form>

            @if ($pelanggans->isEmpty())
                <div class="alert alert-warning">
                    <strong>Belum ada data pelanggan.</strong>
                </div>
            @else
                <!-- Table -->
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th class="text-center">ID</th>
                                    <th>Nama Lengkap</th>
                                    <th class="text-center">Jenis Kelamin</th>
                                    <th class="text-center">Nomor Telepon</th>
                                    <th>Alamat</th>
                                    <th class="text-center">Jenis Membership</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pelanggans as $p)
                                    <tr>
                                        <td class="text-center">{{ $p->id }}</td>
                                        <td>{{ $p->nama_lengkap }}</td>
                                        <td class="text-center">{{ $p->jenis_kelamin }}</td>
                                        <td class="text-center">{{ $p->nomor_telepon }}</td>
                                        <td>{{ $p->alamat }}</td>
                                        <td class="text-center">{{ $p->jenis_membership }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('pelanggan.show', $p->id) }}" class="btn btn-info btn-sm" style="color:#222; font-weight:bold;">
                                                Detail
                                            </a>
                                            @if(Auth::user()->role == 'admin')
                                                <a href="{{ route('pelanggan.edit', $p->id) }}" class="btn btn-warning btn-sm" style="background:#FFD700; color:#222; border:none; font-weight:bold;">
                                                    Edit
                                                </a>
                                                {{-- <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                                </form> --}}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Pagination Links -->
                        <div class="d-flex justify-content-center">
                            {{ $pelanggans->links() }}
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