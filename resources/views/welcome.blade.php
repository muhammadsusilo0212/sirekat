<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI-REKAT</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body class="hold-transition layout-top-nav">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="navbar navbar-light bg-white shadow-sm py-2">

    <div class="container d-flex justify-content-between align-items-center">

        <!-- Logo & Nama -->
        <div class="d-flex align-items-center">

            <img src="{{ asset('logo.png') }}"
                 alt="Logo"
                 width="36"
                 class="me-2">

            <h4 class="m-0 fw-bold"
                style="
                    color:#1b4332;
                    letter-spacing:1px;
                ">

                SI-REKAT

            </h4>

        </div>

        <!-- Session User -->
        <!-- Session User -->
@auth

    <div class="d-flex align-items-center gap-3">

        <div class="d-flex align-items-center">

            @if(Auth::user()->photo)

                <img src="{{ asset('storage/profile/' . Auth::user()->photo) }}"
                     width="42"
                     height="42"
                     class="rounded-circle shadow-sm me-2"
                     style="
                        object-fit: cover;
                        border: 2px solid #fbc02d;
                     ">

            @else

                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}"
                     width="42"
                     height="42"
                     class="rounded-circle shadow-sm me-2"
                     style="
                        object-fit: cover;
                        border: 2px solid #fbc02d;
                     ">

            @endif

            <span style="
                    color:#495057;
                    font-weight:600;
                    font-size:15px;
                 ">

                {{ auth()->user()->name }}

            </span>

        </div>

        <form action="{{ route('logout') }}"
              method="POST">

            @csrf

            <button type="submit"
                    class="btn btn-outline-danger btn-sm px-3">

                <i class="fas fa-sign-out-alt me-1"></i>
                Logout

            </button>

        </form>

    </div>

@endauth

</nav>

    <!-- Content -->
    <div class="content-wrapper">

        <div class="content">

            <div class="container">

                <div class="row justify-content-center">

                    <div class="col-md-10">

                        <div class="card mt-5 shadow">

                            <div class="card-body text-center p-5">




                            <h1 class="mb-4 fw-bold"
                                style="
                                    color:#1b4332;
                                font-size:55px;
                                letter-spacing:1px;
                            ">

                            SI-REKAT

                        </h1>

                        <p class="lead"
                        style="
                                color:#495057;
                                font-size:24px;
                        ">

                            Sistem Informasi Rekomendasi
                            Akta Kelahiran Terlambat

                        </p>
                        

                
                        @auth

                            <div class="my-4">

                                @if(Auth::user()->photo)

                                    <img src="{{ asset('storage/profile/' . Auth::user()->photo) }}"
                                        width="120"
                                        height="120"
                                        class="rounded-circle shadow"
                                        style="
                                            object-fit: cover;
                                            border: 5px solid #fbc02d;
                                        ">

                                @else

                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}"
                                        width="120"
                                        height="120"
                                        class="rounded-circle shadow"
                                        style="
                                            object-fit: cover;
                                            border: 5px solid #fbc02d;
                                        ">

                                @endif

                            </div>

                        @endauth



                        <hr class="my-4">

                        @auth

                            <div class="mx-auto mb-4"
                                style="max-width:700px;">

                                <div class="alert border-0 shadow-sm"
                                    style="
                                        background: linear-gradient(135deg,#198754,#20c997);
                                        color:white;
                                        border-radius:18px;
                                        padding:25px;
                                    ">

                                    <h4 class="fw-bold mb-3">

                                        <i class="fas fa-check-circle me-2"></i>
                                        Anda Masih Login

                                    </h4>

                                    <p class="mb-2 fs-5">

                                        Selamat datang kembali,
                                        <strong>{{ auth()->user()->name }}</strong>

                                    </p>

                                    <p class="mb-0"
                                    style="opacity:.9;">

                                        Session login masih aktif.
                                        Klik tombol di bawah untuk melanjutkan
                                        ke dashboard sistem.

                                    </p>

                                </div>

                            </div>

                            <div class="d-flex justify-content-center gap-3 flex-wrap">

                                @if(auth()->user()->role == 'admin')

                                    <a href="/admin"
                                    class="btn btn-success btn-lg px-5 py-3 shadow">

                                        <i class="fas fa-home me-2"></i>
                                        Dashboard Admin

                                    </a>

                                @elseif(auth()->user()->role == 'operator_dinas')

                                    <a href="/dinas"
                                    class="btn btn-success btn-lg px-5 py-3 shadow">

                                        <i class="fas fa-home me-2"></i>
                                        Dashboard Dinas

                                    </a>

                                @else

                                    <a href="/kecamatan"
                                    class="btn btn-success btn-lg px-5 py-3 shadow">

                                        <i class="fas fa-home me-2"></i>
                                        Dashboard Kecamatan

                                    </a>

                                @endif

                                <form action="{{ route('logout') }}"
                                    method="POST">

                                    @csrf

                                    <button type="submit"
                                            class="btn btn-outline-danger btn-lg px-5 py-3 shadow">

                                        <i class="fas fa-sign-out-alt me-2"></i>
                                        Logout

                                    </button>

                                </form>

                            </div>

                        @else

                            <p style="font-size:18px; color:#555;">

                              Sistem Informasi Rekomendasi Akta Kelahiran (SI-REKAT) adalah sebuah aplikasi asisten digital berbasis web yang dirancang untuk mempercepat dan meningkatkan akurasi proses verifikasi dokumen kependudukan di Dinas Kependudukan dan Pencatatan Sipil. 
                              Sistem ini mengintegrasikan teknologi OCR (Optical Character Recognition) untuk mengekstraksi teks dari dokumen fisik dan Algoritma Levenshtein Distance untuk melakukan validasi data secara otomatis

                            </p>

                            <div class="mt-4">

                                <a href="{{ route('login') }}"
                                class="btn btn-primary btn-lg px-5 shadow me-2">

                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    Login

                                </a>

                                <a href="{{ route('register') }}"
                                class="btn btn-success btn-lg px-5 shadow">

                                    <i class="fas fa-user-plus me-2"></i>
                                    Register

                                </a>

                            </div>

                        @endauth

                    </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>