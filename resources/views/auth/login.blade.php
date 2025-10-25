<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Pos Kasir</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">
     <style>
        body.login-page {
            background-color: #3498db; /* ganti sesuai warna yang diinginkan */
        }
    </style>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <!-- /.login-logo -->
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <a class="h1 text-bold">Aplikasi Pos Kasir</a>
            </div>
            <div class="card-body text-center">
                <img src="{{ asset('login.png') }}" alt="Logo APP POS" class="img-circle mb-3"
                    style="width:140px; height:140px; object-fit:cover;">
                <p class="login-box-msg"
                    style="font-family: 'Poppins', sans-serif; font-weight:600; font-size:1.3rem; text-bold">
                    Silakan Login
                </p>

                <form action="{{ route('login.handle') }}" method="POST">
                    @csrf
                    <div class="d-flex justify-content-center mb-3">
                        <div class="input-group" style="width: 300px;">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}">
                        </div>
                    </div>
                    <div class="d-flex justify-content-center mb-3">
                        <div class="input-group" style="width: 300px;">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Password">
                        </div>
                    </div>
                    <!-- /.col -->
                    <div class="d-flex justify-content-center mb-3">
                        <button type="submit" class="btn btn-primary btn-block" style="width: 300px;">
                             <i class="fas fa-sign-in-alt"></i>Login
                        </button>
                    </div>
                    <!-- /.col -->

                    <p class="mt-3 mb-1 text-center">
                        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
                    </p>

                    <!-- /.social-auth-links -->
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.login-box -->

    <!-- jQuery -->
    <script src="{{ asset('adminlte') }}/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('adminlte') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('adminlte') }}/dist/js/adminlte.min.js"></script>
    <script src="{{ asset('vendor/sweetalert/sweetalert.all.js') }}"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                title: "Sukses",
                text: "{{ session('success') }}",
                icon: "success"
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                title: "Gagal",
                text: "{{ session('error') }}",
                icon: "error"
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            Swal.fire({
                title: "Gagal",
                html: `{!! implode('<br>', $errors->all()) !!}`,
                icon: "error"
            });
        </script>
    @endif
</body>

</html>
