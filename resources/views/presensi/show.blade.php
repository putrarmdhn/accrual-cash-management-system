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
                <h1 class="h3 mb-4 text-gray-800">Riwayat Latihan Member</h1>

                <a href="{{ route('presensi.index') }}" class="btn btn-dark mb-3" style="background:#111; color:#fff; font-weight:bold; border:none;">
    ← Kembali ke Daftar Presensi
</a>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        @if ($riwayatLatihan->isEmpty())
                            <div class="alert alert-warning">Belum ada riwayat presensi untuk member ini.</div>
                        @else
                            <table class="table table-striped">
                                <thead>
    <tr>
        <th>Tanggal Sesi</th>
        <th>Waktu Mulai</th>
        <th>Waktu Selesai</th>
        <th>Durasi</th>
        <th>Sisa Latihan</th>
        <th>Latihan</th>
        @if(Auth::user()->role == 'admin')
            <th>Aksi</th>
        @endif
    </tr>
</thead>
<tbody>
    @foreach ($riwayatLatihan as $latihan)
        <tr>
            <td>{{ \Carbon\Carbon::parse($latihan->tanggal_sesi)->format('d-m-Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($latihan->waktu_mulai)->format('H:i') }}</td>
            <td>{{ \Carbon\Carbon::parse($latihan->waktu_selesai)->format('H:i') }}</td>
            <td>{{ \Carbon\Carbon::parse($latihan->waktu_mulai)->diffInMinutes($latihan->waktu_selesai) }} menit</td>
            <td>{{ $latihan->sisa_latihan }} sesi</td>
            <td>{{ $latihan->latihan ?? '-' }}</td>
            @if(Auth::user()->role == 'admin')
            <td>
                <div class="d-flex justify-content-center" style="gap: 0.5rem;">
                    <a href="{{ route('presensi.edit', $latihan->id) }}"
                       class="btn btn-sm"
                       style="background:#FFD700; color:#222; font-weight:bold; border:none;">
                        Edit
                    </a>
                    {{-- <form action="{{ route('presensi.destroy', $latihan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus presensi ini?');" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn btn-sm"
                                style="background:#dc3545; color:#222; font-weight:bold; border:none;">
                            Hapus
                        </button>
        </form> --}}
        @endif
    </div>
</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>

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