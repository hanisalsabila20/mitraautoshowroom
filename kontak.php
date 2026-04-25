<?php
// Jika nanti ingin ambil data kontak dari database, bisa di sini
// Contoh:
// include 'koneksi.php';
// $kontak = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kontak WHERE id=1"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kontak | Mitra Auto Jambi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
  padding-top:90px;
  font-family:'Poppins', Arial, sans-serif;
  background:linear-gradient(135deg, #020202 0%, #070707 100%);
  min-height:100vh;
}
.navbar{ background:#0d0d0d !important; padding:15px 0; box-shadow:0 4px 20px rgba(0,0,0,.3); }
.navbar-brand{ color:#fff !important; font-weight:800; letter-spacing:1px; transition:.3s; }
.navbar-brand:hover{ transform:scale(1.05); }
.navbar-brand img{ background:#fff; padding:5px; border-radius:50%; box-shadow:0 4px 10px rgba(10,10,10,.2); }
.nav-link{ color:#fdf7f7 !important; font-weight:500; margin-left:15px; position:relative; transition:.3s; }
.nav-link:hover{ color:#880404 !important; transform:translateY(-2px); }
.nav-link::after{ content:""; position:absolute; width:0; height:2px; background:#880404; left:0; bottom:-6px; transition:.3s; }
.nav-link:hover::after, .nav-link.active::after{ width:100%; }
.nav-link.active{ color:#880404 !important; }
.page-header{text-align:center; color:#fff; margin-bottom:40px;}
.page-header h2{font-size:42px;font-weight:800;text-shadow:2px 2px 10px rgba(0,0,0,.3); margin-bottom:10px;}
.page-header p{font-size:18px; opacity:.9;}
.contact-card{ background:#fff; padding:35px 25px; border-radius:15px; text-align:center; transition:.3s; box-shadow:0 15px 35px rgba(0,0,0,.3); height:100%; }
.contact-card:hover{ transform:translateY(-10px); box-shadow:0 25px 50px rgba(0,0,0,.4); }
.contact-icon{ width:80px; height:80px; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; font-size:35px; transition:.3s; }
.contact-card:hover .contact-icon{ transform:scale(1.1) rotate(5deg); }
.icon-whatsapp{ background:linear-gradient(135deg, #25D366 0%, #128C7E 100%); color:#fff; box-shadow:0 10px 25px rgba(37,211,102,.3); }
.icon-instagram{ background:linear-gradient(135deg, #F58529 0%, #DD2A7B 50%, #8134AF 100%); color:#fff; box-shadow:0 10px 25px rgba(221,42,123,.3); }
.icon-tiktok{ background:linear-gradient(135deg, #000000 0%, #333333 100%); color:#fff; box-shadow:0 10px 25px rgba(0,0,0,.3); }
.icon-location{ background:linear-gradient(135deg, #4285F4 0%, #0F9D58 100%); color:#fff; box-shadow:0 10px 25px rgba(66,133,244,.3); }
.contact-card h5{ font-weight:700; margin-bottom:10px; color:#1a1a1a; }
.contact-card p{ color:#6c757d; margin-bottom:20px; font-size:14px; }
.btn-contact{ padding:12px 30px; font-weight:600; border-radius:25px; transition:.3s; border:none; box-shadow:0 5px 15px rgba(0,0,0,.2); }
.btn-contact:hover{ transform:translateY(-2px); box-shadow:0 8px 25px rgba(0,0,0,.3); }
.map-container{ background:#fff; padding:20px; border-radius:20px; box-shadow:0 20px 60px rgba(0,0,0,.3); margin-top:40px; }
.map-container iframe{ border-radius:15px; width:100%; height:400px; }
@media(max-width:768px){ .page-header h2{font-size:32px;} .contact-card{padding:25px 20px;} .map-container iframe{height:300px;} }
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="logo mitra.jpeg" height="40" class="me-2">
      MITRA AUTO
    </a>
    
    <button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="katalog.php">Cars</a></li>
        <li class="nav-item"><a class="nav-link" href="simulasi-kredit.php">Simulasi Kredit</a></li>
        <li class="nav-item"><a class="nav-link" href="minat-beli.php">Minat Beli</a></li>
        <li class="nav-item"><a class="nav-link active" href="kontak.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <div class="page-header">
    <h2><i class="fas fa-phone-alt"></i> Hubungi Kami</h2>
    <p>Kami siap melayani Anda 24/7</p>
  </div>
</div>

<div class="container my-5">

  <div class="row text-center g-4">

    <div class="col-md-3 col-6">
      <div class="contact-card">
        <div class="contact-icon icon-whatsapp">
          <i class="fab fa-whatsapp"></i>
        </div>
        <h5>WhatsApp</h5>
        <p>Chat langsung dengan admin</p>
        <a href="https://wa.me/6285368720757" target="_blank" class="btn btn-success btn-contact w-100">
          <i class="fab fa-whatsapp"></i> Chat
        </a>
      </div>
    </div>

    <div class="col-md-3 col-6">
      <div class="contact-card">
        <div class="contact-icon icon-instagram">
          <i class="fab fa-instagram"></i>
        </div>
        <h5>Instagram</h5>
        <p>@mitra_auto_jambi</p>
        <a href="https://www.instagram.com/mitra_auto_jambi" target="_blank" class="btn btn-danger btn-contact w-100">
          <i class="fab fa-instagram"></i> Follow
        </a>
      </div>
    </div>

    <div class="col-md-3 col-6">
      <div class="contact-card">
        <div class="contact-icon icon-tiktok">
          <i class="fab fa-tiktok"></i>
        </div>
        <h5>TikTok</h5>
        <p>@mitra.auto.jambi</p>
        <a href="https://www.tiktok.com/@mitra.auto.jambi?_r=1&_t=ZS-92N0GV9IBeM"
           target="_blank" class="btn btn-dark btn-contact w-100">
          <i class="fab fa-tiktok"></i> Lihat
        </a>
      </div>
    </div>

    <div class="col-md-3 col-6">
      <div class="contact-card">
        <div class="contact-icon icon-location">
          <i class="fas fa-location-dot"></i>
        </div>
        <h5>Showroom</h5>
        <p>Jl. HOS Cokroaminoto</p>
        <a href="https://www.google.com/maps/search/Mitra+Auto+Jambi"
           target="_blank" class="btn btn-primary btn-contact w-100">
          <i class="fas fa-map-marker-alt"></i> Lokasi
        </a>
      </div>
    </div>

  </div>

  <div class="map-container">
    <h4 class="text-center mb-4" style="font-weight:700;color:#1a1a1a">
      <i class="fas fa-map-marked-alt"></i> Lokasi Showroom Kami
    </h4>
    <iframe
      src="https://www.google.com/maps?q=Mitra%20Auto%20Jambi&output=embed"
      allowfullscreen
      loading="lazy">
    </iframe>
  </div>

  <div class="mt-4 text-center">
    <button onclick="history.back()" class="btn btn-light">
      <i class="fas fa-arrow-left"></i> Kembali
    </button>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>