@extends('layouts.app')
@push('styles')
<style>
    .chart-area {
        position: relative;
        height: 250px;
    }
</style>
@endpush

@section('content')
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>

    {{-- <!-- Ikon Notifikasi di kanan atas setelah card Member Tidak Aktif -->
<div class="d-flex justify-content-end mb-3" style="margin-top:-12px;">
    <button id="notifBellBtn" class="btn btn-light shadow rounded-circle position-relative" data-bs-toggle="modal" data-bs-target="#modalNotifikasi">
        <i class="fas fa-bell fa-lg text-dark"></i>
        @php
            $notifCount = ($notifMemberExpiredToday->count() ?? 0) + ($notifMemberRenewedToday->count() ?? 0) + ($notifPaymentToday->count() ?? 0);
        @endphp
        @if($notifCount > 0)
        <span id="notifBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            {{ $notifCount }}
        </span>
        @endif
    </button>
</div>

<!-- Modal Notifikasi -->
<div class="modal fade" id="modalNotifikasi" tabindex="-1" aria-labelledby="modalNotifikasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content" style="background:#181818; color:#fff;">
            <div class="modal-header justify-content-center" style="background:#111;">
                <h5 class="modal-title text-center w-100" id="modalNotifikasiLabel" style="font-weight:bold; letter-spacing:1px;">
                    <i class="fas fa-bell me-2"></i> Notifikasi Hari Ini
                </h5>
                <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close" style="color:#fff;font-size:1.5em;position:absolute;right:16px;top:16px;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                @if($notifCount == 0)
                    <div class="alert alert-success text-center mb-0">
                        <i class="fas fa-check-circle me-2"></i> Tidak ada notifikasi hari ini.
                    </div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($notifMemberExpiredToday as $m)
                            <li class="list-group-item bg-dark text-white d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fas fa-user-clock text-danger me-2"></i>
                                    <b>{{ $m->nama_lengkap }}</b> membership <span class="text-danger">habis hari ini</span>.
                                </span>
                                <span class="badge bg-secondary ms-2">{{ \Carbon\Carbon::parse($m->tanggal_berakhir_membership)->format('H:i') }}</span>
                            </li>
                        @endforeach
                        @foreach($notifMemberRenewedToday as $m)
                            <li class="list-group-item bg-dark text-white d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fas fa-user-plus text-success me-2"></i>
                                    <b>{{ $m->nama_lengkap }}</b> <span class="text-success">memperpanjang membership</span> hari ini.
                                </span>
                                <span class="badge bg-secondary ms-2">{{ \Carbon\Carbon::parse($m->updated_at)->format('H:i') }}</span>
                            </li>
                        @endforeach
                        @foreach($notifPaymentToday as $t)
                            <li class="list-group-item bg-dark text-white d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fas fa-money-check-alt text-primary me-2"></i>
                                    Pembayaran perpanjang member <b>{{ $t->nama_pelanggan ?? '-' }}</b> sebesar <b>Rp {{ number_format($t->jumlah_pembayaran) }}</b>.
                                </span>
                                <span class="badge bg-secondary ms-2">{{ \Carbon\Carbon::parse($t->created_at ?? $t->tanggal_transaksi)->format('H:i') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Hilangkan badge notifikasi setelah modal dibuka
    document.addEventListener('DOMContentLoaded', function() {
        var notifBadge = document.getElementById('notifBadge');
        var notifModal = document.getElementById('modalNotifikasi');
        if(notifModal && notifBadge) {
            notifModal.addEventListener('shown.bs.modal', function () {
                notifBadge.style.display = 'none';
            });
        }
    });
</script>
@endpush --}}

    <!-- Content Row -->
    <div class="row">

        <!-- Member Aktif -->
<div class="col-xl-6 col-md-6 mb-4">
    <div class="card border-left-success shadow h-100 py-2" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#modalMemberAktif">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Member Aktif
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $memberAktif }}</div>
                    <div class="small text-muted mt-1">Klik untuk melihat daftar member aktif</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-user-check fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Member Tidak Aktif -->
<div class="col-xl-6 col-md-6 mb-4">
    <div class="card border-left-danger shadow h-100 py-2" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#modalMemberTidakAktif">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                        Member Tidak Aktif
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $memberTidakAktif }}</div>
                    <div class="small text-muted mt-1">Klik untuk melihat daftar member tidak aktif</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-user-times fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
</div>

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Pendapatan (Bulanan)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($monthlyIncome) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings (Yearly) Card Example -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Pendapatan (Tahunan)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($yearlyIncome) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Expense (Monthly) Card Example -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Pengeluaran (Bulanan)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-grey-800">Rp {{ number_format($monthlyExpense) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-credit-card fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Grafik Pendapatan -->
    <div class="row">
        <div class="col-xl-12 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-dark">Grafik Pendapatan</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="myAreaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<!-- Modal Member Aktif -->
<div class="modal fade" id="modalMemberAktif" tabindex="-1" aria-labelledby="modalMemberAktifLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-success text-white align-items-center">
                <h5 class="modal-title d-flex align-items-center gap-2" id="modalMemberAktifLabel" style="font-size:1.15rem;">
                    <i class="fas fa-users"></i>
                    <span>Daftar Member Aktif</span>
                </h5>
                <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close" style="color:white;font-size:1.5em;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body px-0">
                @php
                    $memberAktifData = \App\Models\Pelanggan::whereDate('tanggal_berakhir_membership', '>=', \Carbon\Carbon::today())
                        ->orderBy('tanggal_berakhir_membership')
                        ->get(['nama_lengkap', 'tanggal_berakhir_membership']);
                @endphp
                @if($memberAktifData->count())
                <ul class="list-group list-group-flush">
                    @foreach($memberAktifData as $i => $m)
<li class="list-group-item d-flex align-items-center justify-content-between py-2">
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-success text-white d-flex align-items-center justify-content-center"
              style="min-width:28px; height:28px; font-size:0.95rem;">
            {{ $i+1 }}
        </span>
        <span class="fw-bold" style="letter-spacing:0.5px; font-size:0.98rem;">
            {{ $m->nama_lengkap }}
        </span>
    </div>
    <span class="badge bg-white text-success border border-success" style="font-size:0.95em; font-weight:600;">
        <i class="fas fa-calendar-alt me-1"></i>
        Aktif s/d: {{ \Carbon\Carbon::parse($m->tanggal_berakhir_membership)->format('d-m-Y') }}
    </span>
</li>
@endforeach
                </ul>
                @else
                <div class="alert alert-warning text-center mb-0">
                    <i class="fas fa-exclamation-circle me-2"></i> Tidak ada member aktif.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Member Tidak Aktif -->
<div class="modal fade" id="modalMemberTidakAktif" tabindex="-1" aria-labelledby="modalMemberTidakAktifLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white align-items-center">
                <h5 class="modal-title d-flex align-items-center gap-2" id="modalMemberTidakAktifLabel" style="font-size:1.15rem;">
                    <i class="fas fa-user-slash"></i>
                    <span>Daftar Member Tidak Aktif</span>
                </h5>
                <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close" style="color:white;font-size:1.5em;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body px-0">
                @php
                    $memberTidakAktifData = \App\Models\Pelanggan::whereDate('tanggal_berakhir_membership', '<', \Carbon\Carbon::today())
                        ->orderBy('tanggal_berakhir_membership', 'desc')
                        ->get(['nama_lengkap', 'tanggal_berakhir_membership']);
                @endphp
                @if($memberTidakAktifData->count())
                <ul class="list-group list-group-flush">
                    @foreach($memberTidakAktifData as $i => $m)
<li class="list-group-item d-flex align-items-center justify-content-between py-2">
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-danger text-white d-flex align-items-center justify-content-center"
              style="min-width:28px; height:28px; font-size:0.95rem;">
            {{ $i+1 }}
        </span>
        <span class="fw-bold" style="letter-spacing:0.5px; font-size:0.98rem;">
            {{ $m->nama_lengkap }}
        </span>
    </div>
    <span class="badge bg-white text-danger border border-danger" style="font-size:0.95em; font-weight:600;">
        <i class="fas fa-calendar-alt me-1"></i>
        @if($m->tanggal_berakhir_membership)
            Berakhir: {{ \Carbon\Carbon::parse($m->tanggal_berakhir_membership)->format('d-m-Y') }}
        @else
            Tidak ada tanggal
        @endif
    </span>
</li>
@endforeach
                </ul>
                @else
                <div class="alert alert-warning text-center mb-0">
                    <i class="fas fa-exclamation-circle me-2"></i> Tidak ada member tidak aktif.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Page level plugins -->
<script src="vendor/chart.js/Chart.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Convert the PHP array to JavaScript array
    var monthlyData = @json($monthlyData); // pendapatan bulanan
    var yearlyData = @json($yearlyData);   // pendapatan tahunan
    var monthlyExpenseData = @json($monthlyExpenseData); // pengeluaran

    // Untuk bulanan (per hari)
    var days = Object.keys(monthlyData);
    var totals = Object.values(monthlyData);
    var expenseTotals = days.map(day => monthlyExpenseData[day] ?? 0);

    // Untuk tahunan (per bulan)
    var months = Object.keys(yearlyData);
    var yearlyTotals = Object.values(yearlyData);

    var ctx2 = document.getElementById("myAreaChart").getContext('2d');
    var gradientMonthly = ctx2.createLinearGradient(0, 0, 0, 250);
    gradientMonthly.addColorStop(0, 'rgba(13,110,253,0.5)');
    gradientMonthly.addColorStop(1, 'rgba(13,110,253,0.05)');
    var gradientYearly = ctx2.createLinearGradient(0, 0, 0, 250);
    gradientYearly.addColorStop(0, 'rgba(25,135,84,0.5)');
    gradientYearly.addColorStop(1, 'rgba(25,135,84,0.05)');
    var gradientExpense = ctx2.createLinearGradient(0, 0, 0, 250);
    gradientExpense.addColorStop(0, 'rgba(220,53,69,0.5)');
    gradientExpense.addColorStop(1, 'rgba(220,53,69,0.05)');

    var myAreaChart = new Chart(ctx2, {
        type: 'line',
        data: {
            labels: days, // gunakan days untuk bulanan, months untuk tahunan jika ingin switch
            datasets: [
                {
                    label: 'Pendapatan (Bulanan)',
                    data: totals,
                    backgroundColor: gradientMonthly,
                    borderColor: 'rgba(13,110,253,1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(13,110,253,1)',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.3
                },
                {
                    label: 'Pendapatan (Tahunan)',
                    data: yearlyTotals,
                    backgroundColor: gradientYearly,
                    borderColor: 'rgba(25,135,84,1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(25,135,84,1)',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.3,
                    hidden: true // default sembunyikan, bisa diaktifkan lewat legend
                },
                {
                    label: 'Pengeluaran',
                    data: expenseTotals,
                    backgroundColor: gradientExpense,
                    borderColor: 'rgba(220,53,69,1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(220,53,69,1)',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.3
                }
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    beginAtZero: true
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString();
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let index = context.dataIndex;
                            let value = context.raw;
                            let prev = index > 0 ? context.dataset.data[index - 1] : null;
                            let arrow = '';
                            if (prev !== null) {
                                if (value > prev) arrow = ' ↑';
                                else if (value < prev) arrow = ' ↓';
                            }
                            return context.dataset.label + ': Rp ' + value.toLocaleString() + arrow;
                        }
                    }
                }
            }
        }
    });
</script>
@endpush