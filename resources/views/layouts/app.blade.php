<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <title>LAQISYAGYM</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css" />
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet" />

    <!-- Custom styles for this template-->
    <link href="{{ asset('css/sb-admin-2.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet" />

    <style>
        #accordionSidebar {
            background-color: black !important;
        }

        .text-gold {
            color: #c9a94b !important;
        }

        .img-profile {
            width: 36px;
            height: 36px;
            object-fit: cover;
        }

        .dropdown-menu a.dropdown-item {
            font-weight: 600;
            color: #3a3a3a;
        }

        .dropdown-menu a.dropdown-item:hover {
            background-color: #c9a94b;
            color: black !important;
        }

        .sidebar-brand-text {
            color: white !important;
            font-weight: 700;
        }
    </style>

    <!-- Additional styles if needed -->
    @stack('styles')
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/dashboard') }}">
                <div class="align-items-left flex-shrink-0">
                    <img src="{{ asset('img/laqisyagym.png') }}" alt="Logo" class="img-fluid" style="max-width: 70px" />
                </div>
                <div class="sidebar-brand-text mx-1">LAQISYAGYM</div>
            </a>
            <hr class="sidebar-divider my-0" />
            <li class="nav-item">
                <a class="nav-link" href="/dashboard">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <hr class="sidebar-divider" />
            <li class="nav-item">
                <a class="nav-link" href="#" data-toggle="collapse" data-target="#masterdataCollapse" aria-expanded="true">
                    <i class="fas fa-database"></i>
                    <span>Masterdata</span>
                </a>
                <div id="masterdataCollapse" class="collapse">
                    <div class="bg-gold py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('coas.index') }}">COA</a>
                        <a class="collapse-item" href="{{ route('pelanggan.index') }}">Pelanggan</a>
                        <a class="collapse-item" href="{{ route('trainers.index') }}">Personal Trainers</a>
                        <a class="collapse-item" href="{{ route('presensi.index') }}">Presensi Trainers</a>
                        <a class="collapse-item" href="{{ route('inventaris-gym.index') }}">Daftar Alat Gym</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider" />

            <!-- Transaksi Section -->
            <li class="nav-item">
                <a class="nav-link" href="#" data-toggle="collapse" data-target="#transaksiCollapse" aria-expanded="true"
                    aria-controls="transaksiCollapse">
                    <i class="fas fa-exchange-alt"></i>
                    <span>Transaksi</span>
                </a>
                <div id="transaksiCollapse" class="collapse" aria-labelledby="headingTransaksi" data-parent="#accordionSidebar">
                    <div class="bg-gold py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('transaksi_penerimaan.index') }}">Transaksi Penerimaan</a>
                        <a class="collapse-item" href="{{ route('transaksi_pengeluaran.index') }}">Transaksi Pengeluaran</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider" />

            <!-- Laporan Section -->
            <li class="nav-item">
                <a class="nav-link" href="#" data-toggle="collapse" data-target="#laporanCollapse" aria-expanded="true"
                    aria-controls="laporanCollapse">
                    <i class="fas fa-chart-line"></i>
                    <span>Laporan</span>
                </a>
                <div id="laporanCollapse" class="collapse" aria-labelledby="headingLaporan" data-parent="#accordionSidebar">
                    <div class="bg-gold py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('journal-entries.index') }}">Jurnal</a>
                        <a class="collapse-item" href="{{ route('buku-besar.index') }}">Buku Besar</a>
                        <a class="collapse-item" href="{{ route('neraca-saldo.index') }}">Neraca Saldo</a>
                        <a class="collapse-item" href="{{ route('laporan-kas-harian.index') }}">Laporan Kas Harian</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block" />

            <!-- Log Aktivitas Section -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('activity-logs.index') }}">
        <i class="fas fa-list-alt"></i>
        <span>Log Aktivitas</span>
    </a>
</li>

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-900 small font-weight-bold">{{ Auth::user()->name }}</span>
                                <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}" />
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown"
                                style="min-width: 14rem;">
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gold"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gold"></i>
                                    Settings
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item d-flex align-items-center" href="#" data-toggle="modal"
                                    data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Content -->
                    @yield('content')
                </div>
                <!-- End of Main Content -->
            </div>
            <!-- End of Content Wrapper -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; LAQISYAGYM 2025</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
        </div>
        <!-- End of Page Wrapper -->
    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

  <!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel"
    aria-hidden="true" data-backdrop="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="background-color: #fff; color: #000;">
            <div class="modal-header" style="border-bottom: 1px solid #c9a94b;">
                <h5 class="modal-title" id="logoutModalLabel" style="color: #000;">Siap Keluar?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Tutup" style="color: #000;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="color: #000;">
                Pilih "Keluar" jika kamu ingin mengakhiri sesi saat ini.
            </div>
            <div class="modal-footer" style="border-top: 1px solid #c9a94b;">
                <button class="btn btn-secondary" type="button" data-dismiss="modal" style="background-color: #444; color: #c9a94b; border: none;">Batal</button>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn" style="background-color: #c9a94b; color: #000; border: none;">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom backdrop warna hitam pekat */
.modal-backdrop.show {
    background-color: rgba(0, 0, 0, 0.85) !important;
}
</style>




<style>
    /* Custom gold color for modal header */
    .bg-gold {
        background-color: #c9a94b !important;
    }
</style>


    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script> -->

    <!-- Additional scripts if needed -->
    @stack('scripts')
</body>

</html>
