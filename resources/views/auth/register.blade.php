<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register SI-REKAT</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

</head>

<body class="hold-transition register-page">

<div class="register-box">

    <div class="card card-outline card-primary">

        <div class="card-header text-center">

            <h3>
                SI-REKAT
            </h3>

        </div>

        <div class="card-body">
        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif                                  


            <p class="login-box-msg">
                Register Akun Baru
            </p>

            <form method="POST" action="{{ route('register') }}">

                @csrf

                <!-- Nama -->
                <div class="input-group mb-3">

                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Nama Lengkap"
                           required>

                </div>

                <!-- Email -->
                <div class="input-group mb-3">

                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Email"
                           required>

                </div>

                <!-- Password -->
                <div class="input-group mb-3">

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Password"
                           required>

                </div>

                <!-- Konfirmasi Password -->
                <div class="input-group mb-3">

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Konfirmasi Password"
                           required>

                </div>

                <!-- Button -->
                <div class="row">

                    <div class="col-12">

                        <button type="submit"
                                class="btn btn-primary w-100">

                            Register

                        </button>

                    </div>

                </div>

            </form>

            <hr>

            <a href="{{ route('login') }}">
                Sudah punya akun? Login
            </a>

        </div>

    </div>

</div>

</body>
</html>