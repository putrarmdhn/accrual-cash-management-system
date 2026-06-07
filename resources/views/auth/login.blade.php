<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>LaqisyaGym - Masuk ke Akun</title>

    <!-- Fonts & Styles -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap" rel="stylesheet" />
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet" />
    @stack('styles')

    <style>
        body {
            background: linear-gradient(135deg, #000000, #1a1a1a);
            font-family: 'Nunito', sans-serif;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .card-login {
            background-color: #FFCC00;
            border-radius: 20px;
            max-width: 800px;
            width: 100%;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-wrap: wrap;
            overflow: hidden;
        }

        .card-left {
            flex: 1 1 45%;
            background: url('img/laqisyagym.png') center center no-repeat;
            background-size: contain;
            min-height: 400px;
            display: none;
        }

        @media (min-width: 992px) {
            .card-left {
                display: block;
            }
        }

        .card-right {
            flex: 1 1 55%;
            padding: 40px 50px;
            color: #000;
        }

        h1 {
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 25px;
            color: #000;
            user-select: none;
            text-align: center;
        }

        label {
            font-weight: 600;
            color: #000;
        }

        input.form-control {
            border-radius: 10px;
            background-color: #fff;
            border: 2px solid #000;
            padding: 12px 15px;
            font-size: 1rem;
            color: #000;
            transition: border-color 0.3s ease;
        }

        input.form-control:focus {
            border-color: #FFCC00;
            outline: none;
            box-shadow: 0 0 8px #FFCC00;
            background-color: #fff;
            color: #000;
        }

        .text-danger {
            margin-top: 5px;
            font-size: 0.9rem;
            color: #b22a00;
            font-weight: 700;
            user-select: none;
        }

        .form-check {
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #FFCC00;
            border-radius: 4px;
        }

        .form-check label {
            font-weight: 600;
            color: #000;
            cursor: pointer;
        }

        .btn-login {
            background-color: #000;
            color: #FFCC00;
            border: 2px solid #000;
            font-weight: 700;
            padding: 14px 35px;
            margin-top: 30px;
            width: 100%;
            transition: all 0.3s ease;
            border-radius: 12px;
            user-select: none;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-login:hover,
        .btn-login:focus {
            background-color: #FFCC00;
            color: #000;
            outline: none;
        }

        @media (max-width: 991px) {
            .card-login {
                flex-direction: column;
            }

            .card-left {
                display: none !important;
            }

            .card-right {
                padding: 30px 25px;
            }
        }
    </style>
</head>

<body>

    <div class="card-login" role="main" aria-label="Form Login LaqisyaGym">
        <div class="card-left"></div>

        <div class="card-right">
            <h1>Masuk ke Akun Anda</h1>

            <!-- Session Status -->
            @if (session('status'))
                <div class="alert alert-success mb-3" role="alert">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" class="form-control" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    @error('email')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mt-3">
                    <label for="password">Password</label>
                    <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" />
                    @error('password')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                {{-- <div class="form-check">
                    <input id="remember_me" type="checkbox" name="remember" />
                    <label for="remember_me">Ingat Saya</label>
                </div> --}}

                <button type="submit" class="btn-login">Log In</button>

                {{-- <div class="mt-3 text-center">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" style="color: #000; font-weight: 600; text-decoration: underline;">Lupa password?</a>
                    @endif
                </div> --}}
            </form>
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
