<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Daftar Akun</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        /* Vibrant Gradient Background */
        body {
            background: linear-gradient(135deg, rgb(5, 5, 5), rgb(5, 5, 5));
            font-family: 'Nunito', sans-serif;
        }

        /* Card and Form Customizations */
        .card {
            background: rgb(252, 232, 9);
            border-radius: 15px;
            color: #000000;
        }

        .card-header {
            background-color: #000000;
            color: #000000;
            border-radius: 15px 15px 0 0;
            padding: 20px;
        }

        .card-body {
            padding: 30px;
        }

        .form-group label {
            color: #000000;
            font-weight: bold;
        }

        .form-control {
            border-radius: 10px;
            background-color: rgba(8, 7, 7, 0.2);
            color: #000000;
            border: 1px solid rgba(8, 7, 7, 0.2);
        }

        .form-control:focus {
            background-color: rgba(8, 7, 7, 0.2);
            border-color: #020202;
        }

        .btn-primary {
            background-color: #000000;
            border-color: #000000;
            transition: background-color 0.3s ease;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background-color: #000000;
            border-color: #000000;
        }

        .btn-user {
            padding: 15px;
        }

        .text-center a {
            color: #000000;
            text-decoration: underline;
        }

        /* Responsive Design */
        .bg-register-image {
            background-image: url('path/to/your/illustration.jpg');
            /* Optional: Add your image here */
            background-size: cover;
            background-position: center;
            border-radius: 15px;
        }

        .container {
            padding-top: 50px;
            padding-bottom: 50px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="align-items-left flex-shrink-0">
                            <img src="img/laqisyagym.png" alt="Logo" class="img-fluid" style="max-width: 500px;">
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="p-5">
                            <!-- Form Heading -->
                            <div class="text-center mb-4">
                                <h1 class="h4 text-white-900">Buat Akun!</h1>
                            </div>

                            <!-- Registration Form -->
                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                <!-- Name -->
                                <div class="form-group row">
                                    <div class="col-sm-12 mb-3 mb-sm-0">
                                        <x-input-label for="name" :value="__('Nama')" />
                                        <x-text-input id="name" class="form-control form-control-user" type="text"
                                            name="name" :value="old('name')" required autofocus autocomplete="name" />
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                    </div>
                                </div>

                                <!-- Email Address -->
                                <div class="form-group">
                                    <x-input-label for="email" :value="__('Alamat Email')" />
                                    <x-text-input id="email" class="form-control form-control-user" type="email"
                                        name="email" :value="old('email')" required autocomplete="username" />
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>

                                <!-- Password -->
                                <div class="form-group">
                                    <x-input-label for="password" :value="__('Kata Sandi')" />
                                    <x-text-input id="password" class="form-control form-control-user" type="password"
                                        name="password" required autocomplete="new-password" />
                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                </div>

                                <!-- Confirm Password -->
                                <div class="form-group">
                                    <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi')" />
                                    <x-text-input id="password_confirmation" class="form-control form-control-user"
                                        type="password" name="password_confirmation" required autocomplete="new-password" />
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                </div>

                                <button type="submit" class="btn btn-primary btn-user btn-block ms-3">
                                        Daftar Akun
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
                            <!-- Forgot Password and Login Links -->
                            <div class="text-center">
                                <a class="small" href="{{ route('login') }}">Sudah punya akun? Masuk!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>