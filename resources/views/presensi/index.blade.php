@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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

<div class="container-fluid">
            <!-- Page Title -->
            <h1 class="h3 mb-4 text-gray-800">Master Data Presensi Trainer</h1>

            <!-- Button for Add Presensi -->
            @if(Auth::user()->role == 'admin')
<a href="{{ route('presensi.create') }}" class="btn btn-dark mb-3"
   style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
    Tambah Presensi Trainer
</a>
@endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Gagal!</strong> {{ session('error') }}
                </div>
            @endif

            <!-- Search and Filter Form -->
            <form method="GET" action="{{ route('presensi.index') }}">
                <div class="row mb-3">
                    <div class="col">
                        <input type="text" name="nama_pelanggan" class="form-control" placeholder="Cari Nama Member" value="{{ request('nama_pelanggan') }}">
                    </div>
                    <div class="col">
                        <input type="text" name="nama_trainer" class="form-control" placeholder="Nama Trainer" value="{{ request('nama_trainer') }}">
                    </div>
                    <div class="col">
                        <select name="status" class="form-control">
                            <option value=""> Status </option>
                            <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col">
                        <button type="submit" class="btn btn-dark"
                                style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
                            Filter
                        </button>
                    </div>
                </div>
            </form>

            @if ($presensis->isEmpty())
                <div class="alert alert-warning">
                    <strong>Belum ada data presensi trainer.</strong>
                </div>
            @else
                <!-- Tabel -->
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Personal Trainer</th>
                                    <th>Nama Member</th>
                                    <th>Mulai Membership</th>
                                    <th>Berakhir Membership</th>
                                    <th>Sisa Latihan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($presensis as $latihan)
                                <tr>
                                    <td>{{ $latihan->trainer?->nama_lengkap ?? '-' }}</td>
                                    <td>{{ $latihan->pelanggan?->nama_lengkap ?? '-' }}</td>
                                    <td>
                                        {{ $latihan->pelanggan && $latihan->pelanggan->tanggal_mulai_membership 
                                            ? \Carbon\Carbon::parse($latihan->pelanggan->tanggal_mulai_membership)->format('d-m-Y') 
                                            : '-' }}
                                    </td>
                                    <td>
                                        {{ $latihan->pelanggan && $latihan->pelanggan->tanggal_berakhir_membership 
                                            ? \Carbon\Carbon::parse($latihan->pelanggan->tanggal_berakhir_membership)->format('d-m-Y') 
                                            : '-' }}
                                    </td>
                                    <td>{{ $latihan->sisa_latihan }} sesi</td>
                                    <td>
    @php
        $isAktif = false;
        $tglAkhir = $latihan->pelanggan->tanggal_berakhir_membership ?? null;
        if (
            $latihan->pelanggan &&
            $latihan->pelanggan->status_member === 'Aktif' &&
            $tglAkhir &&
            \Carbon\Carbon::parse($tglAkhir)->endOfDay()->gte(\Carbon\Carbon::now())
        ) {
            $isAktif = true;
        }
    @endphp
    @if ($isAktif)
        <span class="badge" style="background:#28a745; color:#fff; font-weight:bold;">Aktif</span>
    @else
        <span class="badge" style="background:#dc3545; color:#fff; font-weight:bold;">Tidak Aktif</span>
    @endif
</td>
                                    <td>
                                        <a href="{{ route('presensi.show', $latihan->pelanggan_id) }}" class="btn btn-info btn-sm" style="color:#222; font-weight:bold;">
                                            Detail
                                        </a>
                                        {{-- <a href="{{ route('presensi.edit', $latihan->id) }}" class="btn btn-warning btn-sm">Edit</a> --}}
                                        {{-- 
                                        <form action="{{ route('presensi.destroy', $latihan->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                        --}}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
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