@extends('layouts.app')

@push('styles')
<style>
    .table thead th, .table thead {
        background: #000 !important;
        color: #fff !important;
        border-color: #222 !important;
        text-align: center;
    }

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

    .img-thumbnail {
        transition: transform 0.3s ease;
    }

    .img-thumbnail:hover {
        transform: scale(1.05);
    }
</style>
@endpush

@section('content')
<div id="loader-bg">
    <div class="gold-loader"></div>
    <div class="loader-text">
        <i class="fas fa-dumbbell"></i> Laqisya Gym<br>
        Memuat data inventaris...
    </div>
</div>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid">

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3 shadow"
                style="background:#181818; color:#fff; border:1px solid #333; font-weight:bold;">
                <i class="fas fa-check-circle fa-lg me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <h1 class="h3 mb-4 text-gray-800">Daftar Alat Gym</h1>

            @if(Auth::user()->role == 'admin')
            <a href="{{ route('inventaris-gym.create') }}" class="btn btn-dark mb-3">
                Tambah Alat Gym
            </a>
            @endif

            @if ($inventaris->isEmpty())
                <div class="alert alert-warning">
                    <strong>Belum ada data inventaris.</strong>
                </div>
            @else
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th class="text-center">Nama Alat</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Tanggal Pembelian</th>
                                    <th class="text-center">Jadwal Servis</th>
                                    <th class="text-center">Foto</th>
                                    @if(Auth::user()->role == 'admin')
                                    <th class="text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inventaris as $item)
                                <tr>
                                    <td class="text-center">{{ $item->nama_alat }}</td>
                                    <td class="text-center">{{ $item->jumlah_unit }}</td>
                                    <td class="text-center">{{ $item->status }}</td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tgl_pembelian)->format('d-m-Y') }}</td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($item->jadwal_servis_rutin)->format('d-m-Y') }}</td>
                                    <td class="text-center">
                                        @if($item->foto)
                                            <a href="{{ asset('storage/' . $item->foto) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Alat" width="120" class="img-thumbnail rounded">
                                            </a>
                                        @else
                                            <span class="text-muted">Tidak ada</span>
                                        @endif
                                    </td>
                                    @if(Auth::user()->role == 'admin')
                                    <td class="text-center">
                                        <a href="{{ route('inventaris-gym.edit', $item->id) }}" class="btn btn-warning btn-sm mb-1">
                                            Edit
                                        </a>
                                        <form action="{{ route('inventaris-gym.destroy', $item->id) }}" method="POST" class="d-inline" id="delete-form-{{ $item->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm" onclick="deleteInventaris({{ $item->id }})">Hapus</button>
                                        </form>
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ method_exists($inventaris, 'links') ? $inventaris->links('pagination::bootstrap-4') : '' }}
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
    window.addEventListener('load', function() {
        setTimeout(function() {
            var loader = document.getElementById('loader-bg');
            loader.style.opacity = 0;
            setTimeout(function() {
                loader.style.display = 'none';
            }, 500);
        }, 1500);
    });

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.pagination a').forEach(function(link) {
            link.addEventListener('click', function() {
                var loader = document.getElementById('loader-bg');
                loader.style.display = 'flex';
                loader.style.opacity = 1;
            });
        });
    });

    function deleteInventaris(id) {
        if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            var form = document.getElementById('delete-form-' + id);
            var formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message); // Tampilkan pesan sukses
                location.reload(); // Reload halaman untuk memperbarui daftar
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus data.');
            });
        }
    }
</script>
@endpush

