<?php
// ================= DATA UNIT MOBIL =================
// Cukup ubah bagian ini untuk mobil yang berbeda
$nama_mobil     = "TOYOTA RUSH 1.5 G MT"; 
$harga_cash     = "205 JT";
$harga_kredit   = "195 JT";
$tahun          = "2018";
$warna          = "Merah Metalik";
$plat_nomor     = "BH 1595 NI";
$transmisi      = "Manual"; // Atau Automatic
$bahan_bakaran  = "Bensin";
$kilometer      = "120.000 km";
$status_badge   = "BEST DEAL • HARGA TERJANGKAU";

// Daftar Gambar (Thumbnail)
$gambar_utama = "rush(m)1.jpeg";
$gallery = [
    "rush(m)1.jpeg", "rush(m)2.jpeg", "rush(m)3.jpeg", "rush(m)4.jpeg",
    "rush(m)5.jpeg", "rush(m)6.jpeg", "rush(m)7.jpeg", "rush(m)8.jpeg",
    "rush(m)9.jpeg", "rush(m)10.jpeg", "rush(m)11.jpeg"
];

// WhatsApp Link (Otomatis menyesuaikan nama mobil)
$wa_number = "6285368720757";
$wa_text   = urlencode("Halo Mitra Auto, saya tertarik dengan unit " . $nama_mobil . " tahun " . $tahun);
$wa_link   = "https://wa.me/" . $wa_number . "?text=" . $wa_text;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $nama_mobil ?> | Mitra Auto Jambi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{ padding-top:90px; font-family:'Poppins', Arial, sans-serif; background:linear-gradient(135deg, #000000 0%, #000000 100%); min-height:100vh; }
.navbar{ background:#0d0d0d !important; padding:15px 0; box-shadow:0 4px 20px rgba(0,0,0,.3); }
.navbar-brand{ color:#fff !important; font-weight:800; letter-spacing:1px; transition:.3s; }
.navbar-brand:hover{ transform:scale(1.05); }
.navbar-brand img{ background:#fff; padding:5px; border-radius:50%; box-shadow:0 4px 10px rgba(255,255,255,.2); }
.nav-link{ color:#ccc !important; font-weight:500; margin-left:15px; position:relative; transition:.3s; }
.nav-link:hover{ color:#dc3545 !important; transform:translateY(-2px); }
.nav-link::after{ content:""; position:absolute; width:0; height:2px; background:#dc3545; left:0; bottom:-6px; transition:.3s; }
.nav-link:hover::after, .nav-link.active::after{ width:100%; }
.nav-link.active{ color:#fff !important; }
.detail-container{ background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,.3); margin:30px 0; }
.gallery-section{ position:relative; background:#000; }
.main-image{ width:100%; height:500px; object-fit:contain; background:#000; }
.thumbnail-container{ display:flex; gap:10px; padding:15px; background:#1a1a1a; overflow-x:auto; }
.thumbnail{ width:100px; height:70px; object-fit:cover; border-radius:8px; cursor:pointer; opacity:.6; transition:.3s; border:2px solid transparent; flex-shrink:0; }
.thumbnail:hover, .thumbnail.active{ opacity:1; border-color:#dc3545; transform:scale(1.05); }
.info-section{ padding:40px; }
.badge-custom{ background:linear-gradient(135deg, #a00c0c 0%, #000000 100%); color:#fff; padding:8px 20px; border-radius:20px; font-size:12px; font-weight:600; display:inline-block; margin-bottom:15px; }
.car-title{ font-size:32px; font-weight:800; color:#1a1a1a; margin-bottom:10px; }
.price-section{ background:linear-gradient(135deg, #a00c0c 0%, #000000 100%); padding:25px; border-radius:15px; margin:25px 0; box-shadow:0 10px 30px rgba(245,87,108,.3); }
.price-label{ font-size:14px; color:#fff; font-weight:500; opacity:.9; }
.price-value{ font-size:36px; font-weight:800; color:#fff; margin:5px 0; }
.price-note{ font-size:12px; color:#fff; opacity:.8; }
.specs-grid{ display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:15px; margin:30px 0; }
.spec-item{ background:#f8f9fa; padding:20px; border-radius:12px; text-align:center; transition:.3s; border:2px solid transparent; }
.spec-item:hover{ background:#fff; border-color:#a00c0c; transform:translateY(-5px); box-shadow:0 10px 25px rgba(238, 10, 10, 0.2); }
.spec-icon{ font-size:28px; color:#a00c0c; margin-bottom:10px; }
.spec-label{ font-size:12px; color:#3a3636; font-weight:500; text-transform:uppercase; }
.spec-value{ font-size:16px; font-weight:700; color:#000000; margin-top:5px; }
.features-section{ margin:30px 0; }
.feature-title{ font-size:20px; font-weight:700; color:#a00c0c; margin-bottom:20px; }
.feature-list{ display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:12px; }
.feature-item{ display:flex; align-items:center; gap:10px; padding:12px; background:#f8f9fa; border-radius:8px; transition:.3s; }
.feature-item:hover{ background:#a00c0c; color:#fff; transform:translateX(5px); }
.feature-item i{ color:#28a745; font-size:18px; }
.feature-item:hover i{ color:#fff; }
.action-section{ margin-top:40px; padding-top:30px; border-top:2px solid #e9ecef; }
.btn-action{ padding:15px 40px; font-size:16px; font-weight:600; border-radius:50px; transition:.3s; border:none; box-shadow:0 10px 30px rgba(0,0,0,.2); text-decoration: none; display: inline-block; }
.btn-primary-custom{ background:linear-gradient(135deg, #a00c0c 0%, #000000 100%); color:#fff; }
.btn-primary-custom:hover{ transform:translateY(-3px); box-shadow:0 15px 40px rgba(102,126,234,.4); color:#fff; }
.btn-success-custom{ background:#28a745; color:#fff; }
.btn-success-custom:hover{ background:#218838; transform:translateY(-3px); box-shadow:0 15px 40px rgba(40,167,69,.4); color:#fff; }
.btn-outline-custom{ background:#fff; color:#a00c0c; border:2px solid #000000; }
.btn-outline-custom:hover{ background:#a00c0c; color:#fff; transform:translateY(-3px); }
.description-section{ margin:30px 0; padding:25px; background:#f8f9fa; border-radius:15px; border-left:5px solid #a00c0c; }
.description-section h5{ font-weight:700; color:#1a1a1a; margin-bottom:15px; }
.description-section p{ color:#495057; line-height:1.8; margin:0; }

@media(max-width:768px){
    .main-image{ height:300px; }
    .info-section{ padding:20px; }
    .car-title{ font-size:24px; }
    .price-value{ font-size:28px; }
    .specs-grid{ grid-template-columns:repeat(2, 1fr); }
    .btn-action{ padding:12px 30px; font-size:14px; text-align: center; }
}
</style>
</head>

<body>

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
        <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="katalog.php">Cars</a></li>
        <li class="nav-item"><a class="nav-link" href="simulasi-kredit.php">Simulasi Kredit</a></li>
        <li class="nav-item"><a class="nav-link" href="minat-beli.php">Minat Beli</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <div class="detail-container">
    
    <div class="gallery-section">
      <img id="mainImage" src="<?= $gambar_utama ?>" class="main-image" alt="<?= $nama_mobil ?>">

      <div class="thumbnail-container">
        <?php foreach($gallery as $index => $img): ?>
          <img src="<?= $img ?>" class="thumbnail <?= ($index == 0) ? 'active' : '' ?>" onclick="changeImage(this)">
        <?php endforeach; ?>
      </div>
    </div>

    <div class="info-section">
      <span class="badge-custom"><?= $status_badge ?></span>
      <h1 class="car-title"><?= $nama_mobil ?></h1>
      
      <div class="price-section">
        <div class="row text-center text-md-start">
          <div class="col-6">
            <div class="price-label">Harga Cash</div>
            <div class="price-value"><?= $harga_cash ?></div>
          </div>
          <div class="col-6">
            <div class="price-label">Harga Kredit</div>
            <div class="price-value"><?= $harga_kredit ?></div>
          </div>
        </div>
        <div class="price-note mt-3">
          <i class="fas fa-info-circle"></i> Harga dapat berubah sewaktu-waktu. Nego sampai jadi!
        </div>
      </div>

      <div class="specs-grid">
        <div class="spec-item">
          <i class="fas fa-calendar-alt spec-icon"></i>
          <div class="spec-label">Tahun</div>
          <div class="spec-value"><?= $tahun ?></div>
        </div>
        <div class="spec-item">
          <i class="fas fa-palette spec-icon"></i>
          <div class="spec-label">Warna</div>
          <div class="spec-value"><?= $warna ?></div>
        </div>
        <div class="spec-item">
          <i class="fas fa-id-card spec-icon"></i>
          <div class="spec-label">Plat Nomor</div>
          <div class="spec-value"><?= $plat_nomor ?></div>
        </div>
        <div class="spec-item">
          <i class="fas fa-cogs spec-icon"></i>
          <div class="spec-label">Transmisi</div>
          <div class="spec-value"><?= $transmisi ?></div>
        </div>
        <div class="spec-item">
          <i class="fas fa-gas-pump spec-icon"></i>
          <div class="spec-label">Bahan Bakar</div>
          <div class="spec-value"><?= $bahan_bakaran ?></div>
        </div>
        <div class="spec-item">
          <i class="fas fa-tachometer-alt spec-icon"></i>
          <div class="spec-label">Kilometer</div>
          <div class="spec-value"><?= $kilometer ?></div>
        </div>
      </div>

      <div class="features-section">
        <h5 class="feature-title"><i class="fas fa-star text-warning"></i> Fitur & Kelengkapan</h5>
        <div class="feature-list">
          <?php 
          $fitur = ["Pajak Hidup", "Surat Lengkap", "Interior Bersih", "Body Mulus", "Mesin Halus", "AC Dingin", "Ban Bagus", "Irit BBM"];
          foreach($fitur as $f): ?>
          <div class="feature-item">
            <i class="fas fa-check-circle"></i>
            <span><?= $f ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="description-section">
        <h5><i class="fas fa-file-alt"></i> Deskripsi Mobil</h5>
        <p>
          <?= $nama_mobil ?> Tahun <?= $tahun ?> kondisi istimewa dan siap pakai. Mobil ini sangat terawat 
          dengan konsumsi BBM yang irit. Interior masih bersih dan wangi, exterior mulus tanpa lecet. 
          Mesin halus dan tidak ada rembesan. Cocok untuk kebutuhan harian atau perjalanan jauh. 
          Harga nego sampai deal!
        </p>
      </div>

      <div class="action-section">
        <div class="row g-3">
          <div class="col-md-4">
            <a href="<?= $wa_link ?>" target="_blank" class="btn btn-success-custom btn-action w-100">
              <i class="fab fa-whatsapp"></i> Chat WhatsApp
            </a>
          </div>
          <div class="col-md-4">
            <a href="simulasi-kredit.php" class="btn btn-primary-custom btn-action w-100">
              <i class="fas fa-calculator"></i> Simulasi Kredit
            </a>
          </div>
          <div class="col-md-4">
            <a href="minat-beli.php" class="btn btn-outline-custom btn-action w-100">
              <i class="fa-solid fa-file-lines"></i> Form Minat Beli
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="mb-5">
        <button onclick="history.back()" class="btn btn-light"><i class="fas fa-arrow-left"></i> Kembali ke Katalog</button>
    </div>
</div>

<script>
function changeImage(thumbnail) {
  document.getElementById('mainImage').src = thumbnail.src;
  document.querySelectorAll('.thumbnail').forEach(img => img.classList.remove('active'));
  thumbnail.classList.add('active');
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>