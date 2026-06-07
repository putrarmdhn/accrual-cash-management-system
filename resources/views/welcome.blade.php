<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="LaqisyaGym - Sistem Khusus Admin dan Owner">
    <meta name="author" content="LaqisyaGym">

    <title>LaqisyaGym - Akses Khusus</title>

    <!-- Fonts & Styles -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    @stack('styles')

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

        body {
            background: linear-gradient(135deg, #000000, #1a1a1a);
            font-family: 'Nunito', sans-serif;
            color: #ffffff;
            min-height: 100vh;
        }

        .welcome-card {
            background-color: #FFCC00;
            border-radius: 20px;
            padding: 40px;
            color: #000;
        }

        .welcome-card h2 {
            font-weight: 800;
            font-size: 2.3rem;
        }

        .welcome-card p {
            font-size: 1rem;
            line-height: 1.6;
            margin-top: 1rem;
        }

        .btn-login {
            background-color: #000;
            color: #FFCC00;
            border: 2px solid #000;
            font-weight: 700;
            padding: 12px 30px;
            margin-top: 30px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #FFCC00;
            color: #000;
        }

        .img-logo {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }

        @media (max-width: 768px) {
            .welcome-card {
                text-align: center;
            }

            .btn-login {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="h3 text-white font-weight-bold">Selamat Datang di <span class="text-warning">LaqisyaGym</span></h1>
        </div>

        <div class="card welcome-card shadow-lg">
            <div class="row align-items-center">
                <!-- Left: Text & Button -->
                <div class="col-md-6">
                    <h2>Akses Terbatas untuk Admin dan Owner</h2>
                    <p>
                        Anda berada di halaman sistem internal <strong>LaqisyaGym</strong> yang dirancang khusus untuk keperluan pengelolaan. 
                        Hanya pengguna dengan hak akses sebagai <strong>Administrator</strong> dan <strong>Owner</strong> yang diperbolehkan untuk masuk ke sistem ini.
                        Silakan lanjutkan untuk mengelola data, jadwal, dan informasi penting lainnya.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-login shadow">Login</a>
                </div>

                <!-- Right: Logo Image -->
                <div class="col-md-6 text-center mt-4 mt-md-0">
                    <img src="img/laqisyagym.png" alt="Logo LaqisyaGym" class="img-logo">
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    @stack('scripts')

</body>
</html>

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
