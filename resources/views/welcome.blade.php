<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="SI-REKAT adalah Sistem Rekomendasi dan Validasi Dokumen Akta Kelahiran berbasis OCR, OpenCV, dan PaddleOCR untuk membantu proses verifikasi dokumen di Disdukcapil Kabupaten Bengkalis.">

<link rel="preconnect" href="https://cdn.jsdelivr.net">
<link rel="dns-prefetch" href="//cdn.jsdelivr.net">


<title>SI-REKAT</title>

<link rel="preload"
      href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}"
      as="style">

<link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}"
      rel="stylesheet">

<link href="{{ asset('assets/bootstrap-icons/bootstrap-icons.css') }}"
      rel="stylesheet">



<style>

:root{

    --primary:#124734;
    --secondary:#1F5A43;
    --accent:#F5BE28;
    --light:#F8FAFC;
    --white:#FFFFFF;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:var(--light);
}

/* NAVBAR */

.navbar{

    background:
    rgba(18,71,52,.92);

    backdrop-filter:blur(10px);

    box-shadow:
    0 5px 20px rgba(0,0,0,.15);

    border-bottom:
    3px solid #F5BE28;
}

.logo-box{

    width:45px;
    height:45px;

    background:white;

    border-radius:12px;

    display:flex;
    justify-content:center;
    align-items:center;
}

.logo-box img{

    width:32px;
}

.navbar-brand{

    font-size:32px;
    font-weight:700;
}

.nav-link{

    color:white !important;
    margin-left:15px;
}

.nav-link:hover{

    color:#F5BE28 !important;
}

/* HERO */

.hero{

    min-height:100vh;

    background:
    linear-gradient(
        rgba(18,71,52,.65),
        rgba(31,90,67,.65)
    ),
    url('/images/banner2.webp');

    
    background-size:cover;
    background-position:center center;
    background-repeat:no-repeat;

    display:flex;
    align-items:center;

    position:relative;
}

.hero::before{

    content:'';

    position:absolute;

    top:0;
    left:0;

    width:100%;
    height:100%;

    background:
    linear-gradient(
        rgba(0,0,0,.25),
        rgba(0,0,0,.25)
    );

    z-index:1;
}

.hero .container{

    position:relative;

    z-index:2;
}

.hero h1{

    font-size:72px;
    font-weight:800;
}

.hero h2{

    font-size:38px;
    font-weight:600;
}

.hero p{

    font-size:20px;
    line-height:1.8;
}

.btn-main{

    background:#F5BE28;

    color:black;

    font-weight:700;

    border:none;

    padding:15px 35px;

    border-radius:50px;
}

.btn-main:hover{

    background:#ffd04d;
}

/* STATS */

.stats{

    margin-top:-30px;

    background:white;

    border-radius:20px;

    padding:40px;

    box-shadow:
    0 15px 40px rgba(0,0,0,.08);

    border-top:
    5px solid #F5BE28;
}

.stat-number{

    font-size:42px;

    font-weight:700;

    color:#124734;
}

/* SECTION */

.section-title{

    color:#124734;

    font-size:42px;

    font-weight:700;
}

/* FEATURE */

.feature-card{

    background:white;

    border-radius:20px;

    padding:40px;

    text-align:center;

    transition:.3s;

    height:100%;

    box-shadow:
    0 10px 25px rgba(0,0,0,.08);
}

.feature-card:hover{

    transform:translateY(-10px);

    border-bottom:
    5px solid #F5BE28;
}

.feature-icon{

    width:90px;
    height:90px;

    border-radius:50%;

    background:#FFF7DB;

    display:flex;

    justify-content:center;
    align-items:center;

    margin:auto;
}

.feature-icon i{

    color:#F5BE28;

    font-size:40px;
}

/* PROBLEM */

.problem-box{

    background:white;

    padding:30px;

    border-radius:20px;

    box-shadow:
    0 10px 20px rgba(0,0,0,.05);
}

/* ALUR */

.step{

    background:white;

    border-radius:20px;

    padding:25px;

    text-align:center;

    height:100%;

    box-shadow:
    0 5px 20px rgba(0,0,0,.08);
}

.step i{

    font-size:45px;

    color:#124734;
}

/* GALLERY */

.gallery img{

    height:280px;

    object-fit:cover;

    border-radius:20px;

    transition:.3s;
}

.gallery img:hover{

    transform:scale(1.03);
}

/* FOOTER */

.footer{

    background:#124734;

    color:white;

    padding:60px 0;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">

<div class="container">

<a class="navbar-brand text-white d-flex align-items-center" href="#">

<div class="logo-box me-3">

<img src="{{ asset('images/logo.webp') }}"
    alt="Logo SI-REKAT">

</div>

SI-REKAT

</a>

<button class="navbar-toggler"
    type="button"
    data-bs-toggle="collapse"
    data-bs-target="#menu"
    aria-controls="menu"
    aria-expanded="false"
    aria-label="Toggle navigation">

    <span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a href="#fitur" class="nav-link">Fitur</a>
</li>

<li class="nav-item">
<a href="#alur" class="nav-link">Alur Sistem</a>
</li>

<li class="nav-item">
<a href="#galeri" class="nav-link">Dokumentasi</a>
</li>

</ul>

<a href="{{ route('login') }}"
class="btn btn-warning fw-bold ms-3">

Login

</a>

</div>

</div>

</nav>
<main>

<section class="hero">

<div class="container">

<div class="row">

<div class="col-lg-8">

<span class="badge bg-warning text-dark mb-4">
Digital Government Innovation
</span>

<h1 class="text-white">
SI-REKAT
</h1>

<h2 class="text-white mb-4">

Sistem Rekomendasi dan Validasi
Dokumen Akta Kelahiran

</h2>

<p class="text-white">

Membantu Disdukcapil melakukan ekstraksi data,
validasi silang antar dokumen dan deteksi
kesalahan data secara otomatis menggunakan
OpenCV, PaddleOCR dan AI Validation.

</p>

<a href="{{ route('login') }}"
class="btn btn-main mt-3">

<i class="bi bi-box-arrow-in-right"></i>

Masuk Sistem

</a>

</div>

</div>

</div>

</section>

<section>

<div class="container">

<div class="stats">

<div class="row text-center">

<div class="col-md-3">
<div class="stat-number">95%</div>
Akurasi OCR
</div>

<div class="col-md-3">
<div class="stat-number">4</div>
Jenis Dokumen
</div>

<div class="col-md-3">
<div class="stat-number">3</div>
Metode Validasi
</div>

<div class="col-md-3">
<div class="stat-number">AI</div>
Validation Engine
</div>

</div>

</div>

</div>

</section>

<section class="py-5">

<div class="container">

<h2 class="section-title text-center mb-5">
Permasalahan dan Solusi
</h2>

<div class="row g-4">

<div class="col-lg-6">

<div class="problem-box">

<h3>Permasalahan</h3>
<ul>

<li>Verifikasi masih manual</li>
<li>Penumpukan berkas</li>
<li>Kesalahan input operator</li>
<li>Perbedaan data antar dokumen</li>
<li>Risiko kesalahan penerbitan dokumen</li>

</ul>

</div>

</div>

<div class="col-lg-6">

<div class="problem-box">

<h3>Solusi SI-REKAT</h3>

<ul>

<li>OCR Otomatis</li>
<li>Validasi Silang Dokumen</li>
<li>Confidence Score</li>
<li>Deteksi Ketidaksesuaian Data</li>
<li>Rekomendasi Verifikasi</li>

</ul>

</div>

</div>

</div>

</div>

</section>

<section id="fitur" class="py-5 bg-light">

<div class="container">

<h2 class="section-title text-center mb-5">
Fitur Unggulan
</h2>

<div class="row g-4">

<div class="col-md-3">
<div class="feature-card">
<div class="feature-icon">
<i class="bi bi-camera"></i>
</div>
<h3 class="mt-4">OCR Otomatis</h3>
</div>
</div>

<div class="col-md-3">
<div class="feature-card">
<div class="feature-icon">
<i class="bi bi-cpu"></i>
</div>
<h3 class="mt-4">AI Validation</h3>
</div>
</div>

<div class="col-md-3">
<div class="feature-card">
<div class="feature-icon">
<i class="bi bi-diagram-3"></i>
</div>
<h3 class="mt-4">Validasi Silang</h3>
</div>
</div>

<div class="col-md-3">
<div class="feature-card">
<div class="feature-icon">
<i class="bi bi-bar-chart"></i>
</div>
<h3 class="mt-4">Confidence Score</h3>
</div>
</div>

</div>

</div>

</section>

<section id="alur" class="py-5">

<div class="container">

<h2 class="section-title text-center mb-5">
Alur Sistem
</h2>

<div class="row g-4">

<div class="col">
<div class="step">
<i class="bi bi-upload"></i>
<p class="mt-3">Upload</p>
</div>
</div>

<div class="col">
<div class="step">
<i class="bi bi-image"></i>
<p class="mt-3">OpenCV</p>
</div>
</div>

<div class="col">
<div class="step">
<i class="bi bi-cpu"></i>
<p class="mt-3">PaddleOCR</p>
</div>
</div>

<div class="col">
<div class="step">
<i class="bi bi-file-earmark-text"></i>
<p class="mt-3">Extraction</p>
</div>
</div>

<div class="col">
<div class="step">
<i class="bi bi-search"></i>
<p class="mt-3">Validation</p>
</div>
</div>

<div class="col">
<div class="step">
<i class="bi bi-check-circle"></i>
<p class="mt-3">Rekomendasi</p>
</div>
</div>

</div>

</div>

</section>

<section id="galeri" class="py-5 bg-light">

<div class="container">

<h2 class="section-title text-center mb-5">
Dokumentasi Pelayanan
</h2>

<div class="row gallery g-4">

<div class="col-md-4">
<img src="{{ asset('images/jemput1.webp') }}"
         alt="Layanan jemput dokumen SI-REKAT"
         class="img-fluid"
         width="600"
         height="450"
         loading="lazy">
</div>

<div class="col-md-4">
    <img src="{{ asset('images/banner.webp') }}"
         alt="Banner layanan SI-REKAT"
         class="img-fluid"
         width="600"
         height="450"
         loading="lazy">
</div>

<div class="col-md-4">
<img src="{{ asset('images/jemput5.webp') }}"
     alt="Pelayanan administrasi kependudukan SI-REKAT"
     class="img-fluid"
     width="600"
     height="450"
     loading="lazy">
</div>

</div>

</div>

</section>

<footer class="footer">

<div class="container text-center">

<h3>SI-REKAT</h3>

<p>
Sistem Rekomendasi dan Validasi Dokumen Akta Kelahiran
</p>

<p>
Muhammad Susilo | D-IV Rekayasa Perangkat Lunak
</p>

</div>

</footer>
</main>

<script defer
        src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}">
</script>

</body>

</html>