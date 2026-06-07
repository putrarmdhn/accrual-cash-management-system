@extends('layouts.app')

@section('content')
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Main Content -->
        <div id="content">

            <!-- Page Heading -->
            <div class="container-fluid">

                <!-- Page Title -->
                <h1 class="h3 mb-4 text-gray-800">Edit Presensi Personal Trainer</h1>

                {{-- <!-- Back to Presensi List Button -->
                <a href="{{ route('presensi.index') }}" class="btn btn-dark mb-3" style="background:#111; color:#fff; font-weight:bold; border:none;">
                    ← Kembali ke Daftar Presensi
                </a> --}}

                <!-- Form for editing presensi -->
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form action="{{ route('presensi.update', $presensi->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Dropdown Personal Trainer -->
                            <div class="form-group mb-3">
                                <label for="trainer_id">Personal Trainer</label>
                                <select name="trainer_id" id="trainer_id" class="form-control" required>
                                    <option value="">-- Pilih Personal Trainer --</option>
                                    @foreach($trainers as $trainer)
                                        <option value="{{ $trainer->id }}" {{ $trainer->id == $presensi->trainer_id ? 'selected' : '' }}>
                                            {{ $trainer->nama_lengkap }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Dropdown Pelanggan -->
                            <div class="form-group mb-3">
                                <label for="pelanggan_id">Pelanggan</label>
                                <select name="pelanggan_id" id="pelanggan_id" class="form-control" required>
                                    <option value="">-- Pilih Pelanggan --</option>
                                    @foreach($pelanggans as $p)
                                        <option value="{{ $p->id }}" {{ $p->id == $presensi->pelanggan_id ? 'selected' : '' }}>
                                            {{ $p->nama_lengkap }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tanggal Sesi -->
                            <div class="form-group mb-3">
                                <label for="tanggal_sesi">Tanggal Sesi</label>
                                <input type="date" name="tanggal_sesi" id="tanggal_sesi" class="form-control"
                                       value="{{ $presensi->tanggal_sesi }}" required>
                            </div>

                            <!-- Waktu Mulai -->
                            <div class="form-group mb-3">
                                <label for="waktu_mulai">Waktu Mulai</label>
                                <input type="time" name="waktu_mulai" id="waktu_mulai" class="form-control"
                                       value="{{ $presensi->waktu_mulai }}" required>
                            </div>

                            <!-- Waktu Selesai -->
                            <div class="form-group mb-3">
                                <label for="waktu_selesai">Waktu Selesai</label>
                                <input type="time" name="waktu_selesai" id="waktu_selesai" class="form-control"
                                       value="{{ $presensi->waktu_selesai }}" required>
                            </div>

                            <!-- Status Kehadiran -->
                            <div class="form-group mb-3">
                                <label for="status_kehadiran">Status Kehadiran</label>
                                <select name="status_kehadiran" id="status_kehadiran" class="form-control" required>
                                    <option value="Hadir" {{ $presensi->status_kehadiran == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                    <option value="Tidak Hadir" {{ $presensi->status_kehadiran == 'Tidak Hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                                </select>
                            </div>

                            <!-- Keterangan Latihan -->
                            <div class="form-group mb-3">
                                <label for="keterangan_latihan">Keterangan Latihan</label>
                                <select name="keterangan_latihan" id="keterangan_latihan" class="form-control" required onchange="toggleOtherInput()">
                                    <option value="">-- Pilih Keterangan Latihan --</option>
                                    @foreach($latihan_options as $latihan)
                                        <option value="{{ $latihan }}" {{ $latihan == $presensi->keterangan_latihan ? 'selected' : '' }}>
                                            {{ $latihan }}
                                        </option>
                                    @endforeach
                                    <option value="Lainnya" {{ $presensi->keterangan_latihan == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                <input type="text" name="keterangan_latihan_manual" id="keterangan_latihan_manual" class="form-control mt-2"
                                       placeholder="Masukkan Keterangan Latihan"
                                       value="{{ $presensi->keterangan_latihan == 'Lainnya' ? $presensi->keterangan_latihan_manual : '' }}"
                                       style="display: {{ $presensi->keterangan_latihan == 'Lainnya' ? 'block' : 'none' }};">
                            </div>

                            <div class="mt-3 d-flex">
                                <a href="{{ route('presensi.index') }}" class="btn btn-secondary me-2" style="font-weight:bold; color:#fff;">
                                    Kembali
                                </a>
                                <button type="submit" class="btn btn-dark" style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleOtherInput() {
            var latihan = document.getElementById('keterangan_latihan').value;
            var otherInput = document.getElementById('keterangan_latihan_manual');
            if (latihan === 'Lainnya') {
                otherInput.style.display = 'block';
            } else {
                otherInput.style.display = 'none';
                otherInput.value = '';
            }
        }
        // Jalankan saat halaman dimuat untuk memastikan input tampil sesuai pilihan
        document.addEventListener('DOMContentLoaded', function() {
            toggleOtherInput();
        });
    </script>
@endsection