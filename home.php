<?php
// session/admin atau koneksi bisa ditambahkan jika perlu
// session_start();
// include 'koneksi.php';
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home | Mitra Auto Jambi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{padding-top:90px;font-family:'Poppins', Arial, sans-serif;background:#0e0d0d;}
.navbar{background:#0d0d0d !important;padding:15px 0;box-shadow:0 4px 20px rgba(0,0,0,.3);}
.navbar-brand{color:#fff !important;font-weight:800;letter-spacing:1px;transition:.3s;}
.navbar-brand:hover{transform:scale(1.05);}
.navbar-brand img{background:#fff;padding:5px;border-radius:50%;box-shadow:0 4px 10px rgba(10,10,10,.2);}
.nav-link{color:#fdf7f7 !important;font-weight:500;margin-left:15px;position:relative;transition:.3s;}
.nav-link:hover{color:#880404 !important;transform:translateY(-2px);}
.nav-link::after{content:"";position:absolute;width:0;height:2px;background:#880404;left:0;bottom:-6px;transition:.3s;}
.nav-link:hover::after,.nav-link.active::after{width:100%;}
.nav-link.active{color:#880404 !important;}

/* HERO SLIDER */
.hero{height:90vh;position:relative;background-size:cover;background-position:center;background-repeat:no-repeat;transition:background-image 1s ease-in-out;display:flex;align-items:center;}
.hero::before{content:"";position:absolute;inset:0;background:rgba(0,0,0,.6);}
.hero-content{position:relative;color:#fff;animation:fadeInUp 1s ease;}
@keyframes fadeInUp{from{opacity:0;transform:translateY(30px);}to{opacity:1;transform:translateY(0);}}
.hero h1{font-size:56px;font-weight:800;margin-bottom:20px;text-shadow:2px 2px 10px rgba(0,0,0,.5);}
.hero p{font-size:20px;margin-bottom:30px;opacity:.95;}
.btn-hero{padding:15px 40px;font-size:16px;font-weight:600;border-radius:50px;transition:.3s;border:none;box-shadow:0 10px 30px rgba(121,11,11,.3);}
.btn-hero:hover{transform:translateY(-3px);box-shadow:0 15px 40px rgba(3,3,3,.5);}

/* BUTTON SLIDER */
.slider-btn{position:absolute;top:50%;transform:translateY(-50%);background:rgba(165,5,21,0.8);color:#fff;border:none;font-size:30px;padding:15px;cursor:pointer;border-radius:50%;transition:.3s;z-index:10;width:60px;height:60px;display:flex;align-items:center;justify-content:center;}
.slider-btn:hover{background:#880404;transform:translateY(-50%) scale(1.1);}
.prev{left:20px;}
.next{right:20px;}
.slider-indicators{position:absolute;bottom:30px;left:50%;transform:translateX(-50%);display:flex;gap:10px;z-index:10;}
.indicator{width:12px;height:12px;border-radius:50%;background:rgba(255,255,255,.5);cursor:pointer;transition:.3s;}
.indicator.active{background:#880404;width:30px;border-radius:10px;}

/* FEATURES SECTION */
.features-section{padding:80px 0;background:linear-gradient(135deg,#000000 0%,#030303 100%);}
.feature-card{background:#4d0b0b;padding:40px 30px;border-radius:15px;text-align:center;transition:.3s;box-shadow:0 10px 30px rgba(0,0,0,.2);height:100%;}
.feature-card:hover{transform:translateY(-10px);box-shadow:0 20px 40px rgba(0,0,0,.3);}
.feature-icon{font-size:50px;color:#faeeee;margin-bottom:20px;}
.feature-card h4{font-weight:700;margin-bottom:15px;color:#f6f6f7;}
.feature-card p{color:#a9aaad;margin:0;}
@media(max-width:768px){.hero h1{font-size:36px;}.hero p{font-size:16px;}.btn-hero{padding:12px 30px;font-size:14px;}.slider-btn{width:50px;height:50px;font-size:24px;}}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="home.php">
      <img src="logo mitra.jpeg" height="40" class="me-2">
      MITRA AUTO
    </a>
    
    <button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link <?= $currentPage=='home.php'?'active':'' ?>" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage=='katalog.php'?'active':'' ?>" href="katalog.php">Cars</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage=='simulasi-kredit.php'?'active':'' ?>" href="simulasi-kredit.php">Simulasi Kredit</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage=='minat-beli.php'?'active':'' ?>" href="minat-beli.php">Minat Beli</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage=='kontak.php'?'active':'' ?>" href="kontak.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO SLIDER -->
<section class="hero" id="hero">
  <div class="container hero-content">
    <h1>Mobil Impian<br>Menanti Anda</h1>
    <p><i class="fas fa-check-circle"></i> Jual • Beli • Tukar Tambah • Cash & Kredit</p>

    <a href="katalog.php" class="btn btn-danger btn-hero me-2">
      <i class="fas fa-car"></i> Lihat Katalog
    </a>
    <a href="kontak.php" class="btn btn-outline-light btn-hero">
      <i class="fas fa-phone"></i> Hubungi Kami
    </a>
  </div>

  <button class="slider-btn prev" onclick="prev()">
    <i class="fas fa-chevron-left"></i>
  </button>
  <button class="slider-btn next" onclick="next()">
    <i class="fas fa-chevron-right"></i>
  </button>
  
  <div class="slider-indicators">
    <div class="indicator active" onclick="goToSlide(0)"></div>
    <div class="indicator" onclick="goToSlide(1)"></div>
    <div class="indicator" onclick="goToSlide(2)"></div>
    <div class="indicator" onclick="goToSlide(3)"></div>
  </div>
</section>

<!-- FEATURES -->
<section class="features-section">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-3">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
          <h4>Terpercaya</h4>
          <p>Mobil berkualitas dengan surat lengkap</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-hand-holding-usd"></i></div>
          <h4>Harga Terbaik</h4>
          <p>Nego sampai jadi dengan harga kompetitif</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-clock"></i></div>
          <h4>Proses Cepat</h4>
          <p>Kredit disetujui dalam waktu singkat</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-headset"></i></div>
          <h4>Layanan 24/7</h4>
          <p>Siap melayani Anda kapan saja</p>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
const slides = ["fotohome1.jpeg","fotohome2.jpeg","fotohome3.jpeg","fotohome4.jpeg","fotohome5.jpeg","fotohome7.jpeg"];
let i = 0;
const hero = document.getElementById("hero");
const indicators = document.querySelectorAll('.indicator');
function updateIndicators(){indicators.forEach((ind,idx)=>{ind.classList.toggle('active',idx===i);});}
function show(){hero.style.backgroundImage=`url('${slides[i]}')`;updateIndicators();}
function next(){i=(i+1)%slides.length;show();}
function prev(){i=(i-1+slides.length)%slides.length;show();}
function goToSlide(index){i=index;show();}
show();
setInterval(next,4000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>