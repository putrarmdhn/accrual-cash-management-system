@extends('layouts.app')

@push('styles')
<style>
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

<div class="container">
    <h1>Tambah Pelanggan</h1>

    <form action="{{ route('pelanggan.store') }}" method="POST" id="createForm">
        @csrf
        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="jenis_kelamin">Jenis Kelamin</label>
            <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="nomor_telepon">Nomor Telepon</label>
            <input type="text" name="nomor_telepon" id="nomor_telepon" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control" rows="3" required></textarea>
        </div>
        <div class="form-group">
            <label for="jenis_membership">Jenis Membership</label>
            <select name="jenis_membership" id="jenis_membership" class="form-control" required>
                <option value="Perbulan">Perbulan</option>
                <option value="Pervisit">Pervisit</option>
            </select>
        </div>
        <div class="form-group">
            <label for="tanggal_mulai_membership">Tanggal Mulai Membership</label>
            <input type="date" name="tanggal_mulai_membership" id="tanggal_mulai_membership" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="tanggal_berakhir_membership">Tanggal Berakhir Membership</label>
            <input type="date" name="tanggal_berakhir_membership" id="tanggal_berakhir_membership" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="status_member">Status Member</label>
            <select name="status_member" id="status_member" class="form-control" required>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
            </select>
        </div>

        <div class="mt-3 d-flex">
            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary me-2" style="font-weight:bold; color:#fff;">Kembali</a>
            <button type="submit" class="btn btn-dark" style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
    Simpan
</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var jenisMembership = document.getElementById('jenis_membership');
        var statusMember = document.getElementById('status_member');

        function setStatusMember() {
            if (jenisMembership.value === 'Perbulan') {
                statusMember.value = 'Aktif';
            } else if (jenisMembership.value === 'Pervisit') {
                statusMember.value = 'Tidak Aktif';
            }
        }

        // Set status saat halaman pertama kali dibuka
        setStatusMember();

        // Ubah status saat jenis membership berubah
        jenisMembership.addEventListener('change', setStatusMember);
    });
    
     document.addEventListener('DOMContentLoaded', function() {
        var jenisMembership = document.getElementById('jenis_membership');
        var statusMember = document.getElementById('status_member');
        var tglMulai = document.getElementById('tanggal_mulai_membership');
        var tglAkhir = document.getElementById('tanggal_berakhir_membership');

        function setStatusMember() {
            if (jenisMembership.value === 'Perbulan') {
                statusMember.value = 'Aktif';
            } else if (jenisMembership.value === 'Pervisit') {
                statusMember.value = 'Tidak Aktif';
            }
        }

        function setTanggalAkhir() {
            if (!tglMulai.value) return;
            var mulai = new Date(tglMulai.value);
            if (jenisMembership.value === 'Perbulan') {
                // Tambah 1 bulan
                var akhir = new Date(mulai);
                akhir.setMonth(akhir.getMonth() + 1);
                // Jika tanggal akhir bulan tidak ada (misal 31 Feb), JS akan auto ke bulan berikutnya, jadi perlu koreksi
                if (akhir.getDate() !== mulai.getDate()) {
                    akhir.setDate(0); // mundur ke hari terakhir bulan sebelumnya
                }
                tglAkhir.value = akhir.toISOString().slice(0,10);
            } else if (jenisMembership.value === 'Pervisit') {
                // Hanya 1 hari
                tglAkhir.value = tglMulai.value;
            }
        }

        // Set status dan tanggal akhir saat halaman pertama kali dibuka
        setStatusMember();
        setTanggalAkhir();

        // Ubah status dan tanggal akhir saat jenis membership berubah
        jenisMembership.addEventListener('change', function() {
            setStatusMember();
            setTanggalAkhir();
        });

        // Ubah tanggal akhir saat tanggal mulai berubah
        tglMulai.addEventListener('change', setTanggalAkhir);
    });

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