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

    <style>


        body {
            background: #eef1f5;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Sidebar */

        .main-sidebar {
            background: linear-gradient(180deg, #1b4332, #2d6a4f);
            width: 250px;
        }

        .brand-link {
            background: rgba(0,0,0,0.15);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .brand-text {
            color: white !important;
            font-weight: bold;
            letter-spacing: 1px;
            font-size: 20px;
        }

        /* Sidebar User */

        .sidebar-user-panel {
            text-align: center;
            padding: 25px 10px;
        }

        .sidebar-user-panel img {

        width: 110px;
        height: 110px;

        object-fit: cover;

        border-radius: 50%;

        border: 5px solid #fbc02d;

        margin-bottom: 12px;

        box-shadow: 0 6px 18px rgba(0,0,0,0.25);

        transition: all 0.3s ease;
        }
        /* Saat sidebar kecil */

        .sidebar-mini.sidebar-collapse .sidebar-user-panel img {

            width: 45px !important;
            height: 45px !important;
        }
        /* Saat sidebar hover membesar */

        .sidebar-mini.sidebar-collapse .main-sidebar:hover .sidebar-user-panel img {

            width: 110px !important;
            height: 110px !important;
        }

        .sidebar-mini.sidebar-collapse .main-sidebar:hover .sidebar-user-panel h6,
        .sidebar-mini.sidebar-collapse .main-sidebar:hover .sidebar-user-panel small {

            display: block !important;
        }

        /* Saat sidebar normal */

        .sidebar-mini .sidebar-user-panel img {

            width: 110px;
            height: 110px;
        }

        .sidebar-user-panel h6 {
            color: white;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .sidebar-user-panel small {
            color: rgba(255,255,255,0.75);
        }

        /* Menu */

        .nav-sidebar .nav-link {

            color: rgba(255,255,255,0.9) !important;
            border-radius: 12px;
            margin-bottom: 6px;
            transition: all 0.3s ease;
            padding: 14px 16px;

            display: flex;
            align-items: center;

            overflow: hidden;
        }
        .nav-sidebar .nav-icon {

            width: 25px;
            text-align: center;
            margin-right: 10px;
        }

        .nav-sidebar .nav-link:hover {

            background: rgba(255,255,255,0.08);
            transform: translateX(3px);
        }

        .nav-sidebar .nav-link.active {
            background: #fbc02d !important;
            color: #000 !important;
            font-weight: bold;
        }

        /* Navbar */

        .main-header {
            background: white !important;
            border-bottom: 3px solid #fbc02d;
        }

        .profile-navbar {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #fbc02d;
            margin-right: 8px;
        }

        /* Content */

        .content-wrapper {
            background: #eef1f5;
            margin-left: 250px !important;
        }

        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        /* Dropdown */
        
        /* Sidebar collapse fix */

        .sidebar-mini.sidebar-collapse .sidebar-user-panel h6,
        .sidebar-mini.sidebar-collapse .sidebar-user-panel small {

            display: none !important;
        }

        /* Active menu saat sidebar kecil */

        .sidebar-mini.sidebar-collapse .nav-sidebar .nav-link.active {

            width: 60px;
            margin: auto;
        }

        /* Saat sidebar normal */

        .sidebar-mini .brand-text {

            display: inline-block;
        }

        .sidebar-mini.sidebar-collapse .sidebar-user-panel {

            padding: 15px 5px;
        }

        .sidebar-user-panel img {

            width: 90px;
            height: 90px;

            object-fit: cover;

            border-radius: 50%;

            border: 5px solid #fbc02d;

            margin-bottom: 12px;

            box-shadow: 0 6px 18px rgba(0,0,0,0.25);

            transition: 0.3s;
        }

        .sidebar-user-panel img:hover {

            transform: scale(1.05);
        }
        /* Saat sidebar kecil */

        .sidebar-mini.sidebar-collapse .sidebar-user-panel img {

            width: 45px !important;
            height: 45px !important;

            transition: 0.3s;
        }

        .sidebar-mini.sidebar-collapse .sidebar-user-panel {

            padding: 10px 5px;
        }
       
        .sidebar-mini.sidebar-collapse .nav-sidebar .nav-link {

            text-align: center;
            padding: 12px 5px;
        }

        .sidebar-mini.sidebar-collapse .nav-sidebar .nav-icon {

            margin-right: 0 !important;
            font-size: 20px;
        }

        .dropdown-menu {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* Footer */

        .main-footer {

            background: transparent;

            border-top: 1px solid rgba(0,0,0,0.08);

            padding: 10px 20px;

            font-size: 13px;

            color: #777;

            text-align: center;

            box-shadow: none;

            position: relative;

            z-index: 10;
        }

        .main-footer strong {

            color: #1b4332;

            font-size: 14px;
        }

        .main-footer small {

            color: #888;
        }

        .main-footer strong {

            color: #1b4332;

            font-size: 15px;
        }

        .main-footer small {

            color: #888;
        }

    </style>

</head>

<body class="hold-transition sidebar-mini layout-fixed" id="main-body">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-light">

        <ul class="navbar-nav">

            <li class="nav-item">

                <a class="nav-link" data-widget="pushmenu" href="#">

                    <i class="fas fa-bars"></i>

                </a>

            </li>

        </ul>

        <ul class="navbar-nav ms-auto">

            <li class="nav-item dropdown">

                <a class="nav-link dropdown-toggle d-flex align-items-center"
                   data-bs-toggle="dropdown"
                   href="#">

                    @if(Auth::user()->photo)

                        <img src="{{ asset('storage/profile/' . Auth::user()->photo) }}"
                             class="profile-navbar">

                    @else

                        <img src="https://via.placeholder.com/38"
                             class="profile-navbar">

                    @endif

                    {{ Auth::user()->name }}

                </a>

                <div class="dropdown-menu dropdown-menu-end">

                    <a href="{{ route('profile.edit') }}" class="dropdown-item">

                        <i class="fas fa-user me-2"></i>
                        Profile

                    </a>

                    <div class="dropdown-divider"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="dropdown-item text-danger">

                            <i class="fas fa-sign-out-alt me-2"></i>
                            Logout

                        </button>

                    </form>

                </div>

            </li>

        </ul>

    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar elevation-4">

        <!-- Logo -->
        <a href="#" class="brand-link d-flex align-items-center">

            <img src="{{ asset('logo.png') }}"
                    alt="Logo Bengkalis"
                    class="brand-image"
                    style="
                        width:45px;
                        height:45px;
                        object-fit:contain;
                        background:white;
                        border-radius:10px;
                        padding:3px;
                        margin-left:10px;
                    ">

            <span class="brand-text">

                SI-REKAT

            </span>

        </a>

        <div class="sidebar">

            <!-- User Panel -->
            <div class="sidebar-user-panel">

                @if(Auth::user()->photo)

                    <img src="{{ asset('storage/profile/' . Auth::user()->photo) }}">

                @else

                    <img src="https://via.placeholder.com/90">

                @endif

                <h6>{{ Auth::user()->name }}</h6>

                <small>{{ Auth::user()->role }}</small>

            </div>

            <!-- Menu -->
            <nav class="mt-2 px-2">

                <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                data-accordion="false">

                    <li class="nav-item">
                        @if(auth()->user()->role == 'admin')

                            <a href="/admin"
                            class="nav-link {{ request()->is('admin') ? 'active' : '' }}">

                                <i class="nav-icon fas fa-home"></i>

                                <p>Dashboard</p>

                            </a>

                        @elseif(auth()->user()->role == 'operator_dinas')

                            <a href="/dinas"
                            class="nav-link {{ request()->is('dinas') ? 'active' : '' }}">

                                <i class="nav-icon fas fa-home"></i>

                                <p>Dinas Dashboard</p>

                            </a>

                        @elseif(auth()->user()->role == 'operator_kecamatan')

                            <a href="/kecamatan"
                            class="nav-link {{ request()->is('kecamatan') ? 'active' : '' }}">

                                <i class="nav-icon fas fa-home"></i>

                                <p>Kecamatan Dashboard</p>

                            </a>

                        @endif
                    </li>
                    <!-- Menu khusus admin dan operator kecamatan -->
                    @if(
                            auth()->user()->role == 'admin' ||
                            auth()->user()->role == 'operator_kecamatan'
                        )

                        <li class="nav-item">

                            <a href="{{ route('pengajuan.index') }}"
                            class="nav-link {{ request()->routeIs('pengajuan.*') ? 'active' : '' }}">

                                <i class="nav-icon fas fa-folder-open"></i>

                                <p>
                                    Pengajuan
                                </p>

                            </a>

                        </li>

                        @endif


                    <!-- Menu khusus operator dinas dan admin -->
                    @if(

                        auth()->user()->role == 'operator_dinas'

                        ||

                        auth()->user()->role == 'admin'

                    )

                    <li class="nav-item has-treeview">

                        <a href="#"
                        class="nav-link">

                            <i class="nav-icon fas fa-folder-open text-warning"></i>

                            <p>

                                Pengajuan Dinas

                                <i class="right fas fa-angle-left"></i>

                            </p>

                        </a>

                        <ul class="nav nav-treeview">

                            <!-- Pengajuan Masuk -->
                            <li class="nav-item">

                                <a href="{{ route('dinas.pengajuan.index') }}"
                                class="nav-link">

                                    <i class="fas fa-inbox nav-icon"></i>

                                    <p>

                                        Pengajuan Masuk

                                    </p>

                                </a>

                            </li>

                        </ul>

                    </li>

                    @endif


                    <li class="nav-item">

                        <a href="#" class="nav-link">

                            <i class="nav-icon fas fa-users"></i>

                            <p>User Management</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="#" class="nav-link">

                            <i class="nav-icon fas fa-file-alt"></i>

                            <p>Laporan</p>

                        </a>

                    </li>

                </ul>

            </nav>

        </div>

    </aside>

    <!-- Content -->
    <div class="content-wrapper">

        <section class="content p-4">

            @yield('content')

        </section>

    </div>
         </div>

        <!-- Footer -->
        <footer class="main-footer">

            <div class="container-fluid text-center">

                <strong>SI-REKAT © 2026</strong>

                —

                Di buat dengan <i class="fas fa-heart text-danger"></i> oleh

                —

                <small>Muhammad Susilo</small>

            </div>

        </footer>

    </div>

    <!-- Bootstrap JS -->

</div>

<!-- SweetAlert2 Notifikasi  -->
<script
    src="https://cdn.jsdelivr.net/npm/sweetalert2@11"
    integrity="HASH_SRI"
    crossorigin="anonymous">
</script>
@if(session('success'))

<script>

Swal.fire({

    toast: true,
    position: 'top-end',
    icon: 'success',
    title: '{{ session('success') }}',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true

});

</script>

@endif


@if(session('error'))

<script>

Swal.fire({

    toast: true,
    position: 'top-end',
    icon: 'warning',
    title: '{{ session('error') }}',
    showConfirmButton: false,
    timer: 4000,
    timerProgressBar: true

});

</script>

@endif
@if ($errors->any())

<script>

Swal.fire({

    toast: true,
    position: 'top-end',
    icon: 'error',
    title: '{{ $errors->first() }}',
    showConfirmButton: false,
    timer: 4000,
    timerProgressBar: true

});

</script>

@endif
<!-- tutup SweetAlert2 Notifikasi  -->


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- AdminLTE -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>

<!-- Simpan status sidebar di localStorage -->
    $(function () {

        // Ambil status sidebar
        let sidebarState = localStorage.getItem('sidebarState');

        // Terapkan saat halaman load
        if (sidebarState === 'collapsed') {

            $('body').addClass('sidebar-collapse');

        } else {

            $('body').removeClass('sidebar-collapse');
        }

        // Saat tombol sidebar diklik
        $('[data-widget="pushmenu"]').on('click', function () {

            setTimeout(function () {

                if ($('body').hasClass('sidebar-collapse')) {

                    localStorage.setItem('sidebarState', 'collapsed');

                } else {

                    localStorage.setItem('sidebarState', 'expanded');
                }

            }, 300);

        });

    });

</script>

                        <!-- Modal Session Timeout -->
                        <div class="modal fade"
                            id="sessionModal"
                            tabindex="-1"
                            aria-hidden="true">

                            <div class="modal-dialog modal-dialog-centered">

                                <div class="modal-content border-0 shadow-lg"
                                    style="border-radius:20px;">

                                    <div class="modal-header bg-warning text-dark border-0">

                                        <h5 class="modal-title fw-bold">

                                            <i class="fas fa-clock me-2"></i>
                                            Session Akan Berakhir

                                        </h5>

                                    </div>

                                    <div class="modal-body text-center p-4">

                                        <i class="fas fa-user-clock"
                                        style="
                                                font-size:70px;
                                                color:#f0ad4e;
                                        ">

                                        </i>

                                        <h4 class="mt-3 fw-bold">

                                            Tidak Ada Aktivitas

                                        </h4>

                                        <p class="text-muted">

                                            Session akan logout otomatis
                                            dalam <strong>1 menit</strong>.

                                        </p>

                                        <p class="small text-muted">

                                            Klik tombol lanjutkan untuk tetap login.

                                        </p>

                                    </div>

                                    <div class="modal-footer border-0 justify-content-center pb-4">

                                        <button type="button"
                                                class="btn btn-success px-4"
                                                id="continueSession">

                                            <i class="fas fa-check me-2"></i>
                                            Lanjutkan Session

                                        </button>

                                        <button type="button"
                                                class="btn btn-outline-danger px-4"
                                                onclick="window.location.href='/auto-logout'">

                                            <i class="fas fa-sign-out-alt me-2"></i>
                                            Logout

                                        </button>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- session auto logout -->
                        <script>

                            // TEST 15 MENIT
                            let warningTime = 14 *60 * 1000; // 30 detik
                            let logoutTime  = 15 *60 * 1000; // 1 menit

                            let warningTimer;
                            let logoutTimer;

                            let sessionModal = new bootstrap.Modal(
                                document.getElementById('sessionModal')
                            );

                            function startTimers() {

                                clearTimeout(warningTimer);
                                clearTimeout(logoutTimer);

                                // Warning modal
                                warningTimer = setTimeout(function () {

                                    sessionModal.show();

                                }, warningTime);

                                // Logout otomatis
                                logoutTimer = setTimeout(function () {

                                    window.location.href = "/auto-logout";

                                }, logoutTime);
                            }

                            function resetTimers() {

                                clearTimeout(warningTimer);
                                clearTimeout(logoutTimer);

                                sessionModal.hide();

                                startTimers();
                            }

                            // Tombol lanjutkan session
                            document.getElementById('continueSession')
                                .addEventListener('click', function () {

                                    resetTimers();
                                });

                            // Aktivitas user
                            let events = [
                                'mousemove',
                                'keydown',
                                'click',
                                'scroll'
                            ];

                            events.forEach(function(event) {

                                document.addEventListener(event, function () {

                                    clearTimeout(warningTimer);
                                    clearTimeout(logoutTimer);

                                    startTimers();

                                });

                            });

                            // Mulai pertama
                            startTimers();

                        </script>





</body>
</html>