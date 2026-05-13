<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SI-REKAT</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

</head>

<body class="hold-transition login-page">

<div class="login-box">

    <div class="card card-outline card-primary">

        <div class="card-header text-center">

            <h3>
                SI-REKAT
            </h3>

        </div>

        <div class="card-body">
        @if (session('status'))

            <div class="alert alert-success">

                {{ session('status') }}

            </div>

        @endif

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
                Login Sistem SI-REKAT
            </p>

            <form method="POST" action="{{ route('login') }}">

                @csrf

                <div class="input-group mb-3">

                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Email"
                           required>

                </div>

                <div class="input-group mb-3">

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Password"
                           required>

                </div>

                <div class="row">

                    <div class="col-12">

                        <button type="submit"
                                class="btn btn-primary w-100">

                            Login

                        </button>

                    </div>

                </div>

            </form>

            <hr>

            <a href="{{ route('register') }}">
                Register akun baru
            </a>

        </div>

    </div>

</div>

</body>
</html>