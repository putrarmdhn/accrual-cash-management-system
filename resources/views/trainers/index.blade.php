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

            <!-- Page Title -->
            <h1 class="h3 mb-4 text-gray-800">Master Data Personal Trainer</h1>

            <!-- Add New Trainer Button (hanya admin) -->
            @if(Auth::user()->role == 'admin')
            <a href="{{ route('trainers.create') }}" class="btn btn-dark mb-3"
                style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
                Tambah Trainer
            </a>
            @endif

            <!-- Search and Filter Form -->
            <form method="GET" action="{{ route('trainers.index') }}" class="mb-3" id="filterForm">
                <div class="row">
                    <!-- Search by Name -->
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Cari Nama Trainer" value="{{ request('search') }}">
                    </div>

                    <!-- Filter by Status -->
                    <div class="col-md-3">
                        <select name="status_aktif" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="Aktif" {{ request('status_aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tidak Aktif" {{ request('status_aktif') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>

                    <!-- Filter by Gender -->
                    <div class="col-md-3">
                        <select name="jenis_kelamin" class="form-control">
                            <option value="">Semua Jenis Kelamin</option>
                            <option value="Laki-laki" {{ request('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ request('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <!-- Submit Filter -->
                    <div class="col-auto">
                        <button type="submit" class="btn btn-dark btn-sm px-4"
                            style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
                            Filter
                        </button>
                    </div>
                </div>
            </form>

            @if ($trainers->isEmpty())
                <div class="alert alert-warning">
                    <strong>Belum ada data personal trainer.</strong>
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
        <th class="text-center">Tanggal Lahir</th>
        <th class="text-center">Nomor Telepon</th>
        <th class="text-center">Status Aktif</th>
        {{-- <th class="text-center">Jadwal Tersedia</th> --}}
        @if(Auth::user()->role == 'admin')
            <th class="text-center">Aksi</th>
        @endif
    </tr>
</thead>
<tbody>
    @foreach ($trainers as $trainer)
        <tr>
            <td class="text-center">{{ $trainer->id }}</td>
            <td>{{ $trainer->nama_lengkap }}</td>
            <td class="text-center">{{ $trainer->jenis_kelamin }}</td>
            <td class="text-center">{{ $trainer->tanggal_lahir }}</td>
            <td class="text-center">{{ $trainer->nomor_telepon }}</td>
            <td class="text-center">{{ $trainer->status_aktif }}</td>
            {{-- <td class="text-center">{{ $trainer->jadwal_tersedia }}</td> --}}
            @if(Auth::user()->role == 'admin')
            <td class="text-center">
                <a href="{{ route('trainers.edit', $trainer->id) }}" class="btn btn-warning btn-sm" style="background:#FFD700; color:#222; border:none; font-weight:bold;">
                    Edit
                </a>
                {{-- <form action="{{ route('trainers.destroy', $trainer->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                </form> --}}
            </td>
            @endif
        </tr>
    @endforeach
</tbody>
                        </table>

                        <!-- Pagination Links -->
                        <div class="d-flex justify-content-center">
                            {{ $trainers->links() }}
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