<?php
// 1. Koneksi ke database
include "koneksi.php";

// 2. Ambil data mobil dari database
$query = mysqli_query($koneksi, "SELECT * FROM mobil ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Katalog Mobil | Mitra Auto Jambi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{ padding-top:90px; font-family:'Poppins', Arial, sans-serif; background:linear-gradient(135deg, #000000 0%, #050505 100%); min-height:100vh; }
/* ================= NAVBAR ================= */
.navbar{ background:#0d0d0d !important; padding:15px 0; box-shadow:0 4px 20px rgba(0,0,0,.3); }
.navbar-brand{ color:#fff !important; font-weight:800; letter-spacing:1px; transition:.3s; }
.navbar-brand:hover{ transform:scale(1.05); }
.navbar-brand img{ background:#fff; padding:5px; border-radius:50%; box-shadow:0 4px 10px rgba(10, 10, 10, 0.2); }
.nav-link{ color:#fdf7f7 !important; font-weight:500; margin-left:15px; position:relative; transition:.3s; }
.nav-link:hover{ color:#880404 !important; transform:translateY(-2px); }
.nav-link::after{ content:""; position:absolute; width:0; height:2px; background:#880404; left:0; bottom:-6px; transition:.3s; }
.nav-link:hover::after, .nav-link.active::after{ width:100%; }
.nav-link.active{ color:#880404 !important; }
/* ================= PAGE HEADER ================= */
.page-header{ text-align:center; color:#fff; margin-bottom:40px; }
.page-header h2{ font-size:42px; font-weight:800; text-shadow:2px 2px 10px rgba(0,0,0,.3); margin-bottom:10px; }
.page-header p{ font-size:18px; opacity:.9; }
/* ================= KATALOG ================= */
.mobil-card{ border:none; border-radius:15px; overflow:hidden; box-shadow:0 15px 35px rgba(0,0,0,.3); transition:.4s; background:#fff; height:100%; }
.mobil-card:hover{ transform:translateY(-10px) scale(1.02); box-shadow:0 25px 50px rgba(0,0,0,.4); }
.mobil-card .img-wrapper{ position:relative; overflow:hidden; height:240px; }
.mobil-card img{ width:100%; height:100%; object-fit:cover; transition:.4s; }
.mobil-card:hover img{ transform:scale(1.1); }
.badge-status{ position:absolute; top:15px; right:15px; background:linear-gradient(135deg, #830c0c 0%, #f5576c 100%); color:#fff; padding:8px 15px; border-radius:20px; font-size:11px; font-weight:700; text-transform:uppercase; box-shadow:0 5px 15px rgba(245,87,108,.4); }
.mobil-card .card-body{ padding:25px; }
.mobil-card h5{ font-weight:700; font-size:17px; color:#1a1a1a; margin-bottom:15px; line-height:1.4; }
.info-grid{ display:grid; grid-template-columns:repeat(2, 1fr); gap:8px; margin-bottom:15px; }
.info-item{ font-size:13px; color:#0c0c0c; display:flex; align-items:center; gap:5px; }
.info-item i{ color:#667eea; font-size:14px; }
.price-box{ background:linear-gradient(135deg, #a00c0c 0%, #000000 100%); padding:15px; border-radius:10px; margin:15px 0; text-align:center; }
.price-label{ font-size:11px; color:#f8f5f5; opacity:.9; text-transform:uppercase; }
.price-value{ font-size:24px; font-weight:800; color:#f8f5f5; margin:5px 0; }
.price-divider{ width:40px; height:2px; background:#fff; margin:10px auto; opacity:.5; }
.feature-tags{ font-size:11px; color:#6c757d; margin-bottom:15px; line-height:1.6; }
.btn-detail{ background:linear-gradient(135deg, #990808 0%, #e77979 100%); color:#fff; border:none; padding:12px; font-weight:600; border-radius:8px; transition:.3s; box-shadow:0 5px 15px rgba(102,126,234,.3); text-decoration: none; display: block; }
.btn-detail:hover{ transform:translateY(-2px); box-shadow:0 8px 25px rgba(102,126,234,.5); background:linear-gradient(135deg, #0d0316 0%, #740c2b 100%); color:#fff; }
/* ================= RESPONSIVE ================= */
@media(max-width:768px){ .page-header h2{ font-size:32px; } .page-header p{ font-size:16px; } }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand d-flex align-items-center" href="home.php">
<img src="logo mitra.jpeg" height="40" class="me-2"> MITRA AUTO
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
<div class="page-header">
<h2>🚗 Katalog Mobil Kami</h2>
<p>Pilihan Terbaik Mobil Berkualitas untuk Anda</p>
</div>
</div>

<div class="container my-5">
<div class="row g-4">

<?php while ($m = mysqli_fetch_assoc($query)): ?>
<div class="col-md-4">
<div class="card mobil-card">
<div class="img-wrapper">
<img src="uploads/<?= $m['foto'] ?>" class="card-img-top" alt="<?= $m['nama'] ?>">
<span class="badge-status"><?= $m['status'] ?></span>
</div>
<div class="card-body">
<h5><?= strtoupper($m['nama']) ?></h5>
<div class="info-grid">
<div class="info-item">
<i class="fas fa-calendar-alt"></i> <span><?= $m['tahun'] ?></span>
</div>
<div class="info-item">
<i class="fas fa-palette"></i> <span><?= $m['warna'] ?></span>
</div>
<div class="info-item">
<i class="fas fa-id-card"></i> <span><?= $m['plat'] ?></span>
</div>
<div class="info-item">
<i class="fas fa-cogs"></i> <span><?= $m['transmisi'] ?></span>
</div>
</div>
<div class="price-box">
<div class="row">
<div class="col-6">
<div class="price-label">Cash</div>
<div class="price-value"><?= $m['harga_cash'] ?></div>
</div>
<div class="col-6">
<div class="price-label">Kredit</div>
<div class="price-value"><?= $m['harga_kredit'] ?></div>
</div>
</div>
</div>
<div class="feature-tags"> ✓ Siap Pakai • Proses Cepat • Nego Sampai Jadi </div>
<?php

// Ambil nama unit dan warna, lalu ubah ke huruf kecil untuk pengecekan
$nama_unit = strtolower($m['nama']);
$warna_unit = strtolower($m['warna']); 
$link_detail = "#";

// --- START LOGIKA FILTER LINK DETAIL ---

if (strpos($nama_unit, 'calya') !== false) {
    $link_detail = "detail-calya(o).php";

} elseif (strpos($nama_unit, 'ayla') !== false) {
    $link_detail = "detail-ayla.php";

} elseif (strpos($nama_unit, 'brio') !== false) {
    if (strpos($warna_unit, 'hitam') !== false) {
        $link_detail = "detail-brio(h).php";
    } elseif (strpos($warna_unit, 'merah') !== false) {
        $link_detail = "detail-brio.php";
    }

} elseif (strpos($nama_unit, 'brv') !== false || strpos($nama_unit, 'br-v') !== false) {
    $link_detail = "detail-brv.php";

} elseif (strpos($nama_unit, 'carry') !== false) {
    $link_detail = "detail-carry.php";

// --- PERBAIKAN KHUSUS KIJANG INNOVA (MENGGUNAKAN PLAT NOMOR AGAR TIDAK TERTUKAR) ---
} elseif (strpos($nama_unit, 'innova') !== false) {
    
    // 1. CEK SILVER TERLEBIH DAHULU
    if (strpos($warna_unit, 'silver') !== false) {
        
        // Kunci menggunakan Plat Nomor unik masing-masing unit
        // BH 1161 PA adalah unit Manual harga 250 JT
        if ($m['plat'] == 'BH 1161 PA') { 
            $link_detail = "detail-kijanginnova(sm).php";
        } else {
            // Unit Silver lainnya (seperti BH 1062 ZL) otomatis ke file ini
            $link_detail = "detail-kijanginova(s).php";
        }

    } elseif (strpos($warna_unit, 'putih') !== false) {
        // Logika Innova Putih (Tetap Berdasarkan Tahun)
        if ($m['tahun'] == '2017') {
            $link_detail = "detail-kijanginnova(p).php"; 
        } else {
            $link_detail = "detail-kijanginnova(pg).php"; 
        }
    }

} elseif (strpos($nama_unit, 'rush') !== false) {
    $link_detail = "detail-rush.php";

} elseif (strpos($nama_unit, 'xpander') !== false || strpos($nama_unit, 'expander') !== false) {
    $link_detail = "detail-expander.php";

} elseif (strpos($nama_unit, 'hrv') !== false || strpos($nama_unit, 'hr-v') !== false) {
    $link_detail = "detail-hrv.php";

} elseif (strpos($nama_unit, 'fortuner') !== false) {
    if (strpos($warna_unit, 'coklat') !== false || strpos($warna_unit, 'cokelat') !== false) {
        $link_detail = "detail-fortuner(c).php";
    } else {
        // Arahkan Fortuner Putih/Warna lain ke file baru
        $link_detail = "detail-fortuner.php"; 
    }
}

// --- FILTER WARNA UMUM (Untuk unit selain yang disebut di atas) ---
 elseif (strpos($warna_unit, 'silver') !== false) {
    $link_detail = "detail-kijanginnova(sm).php";
}
?>
<a href="<?= $link_detail ?>" class="btn btn-detail w-100 text-center">
    <i class="fas fa-eye"></i> Lihat Detail Mobil
</a>
</div>
</div>
</div>
<?php endwhile; ?>

</div>
<div class="mt-5 mb-5">
<button onclick="history.back()" class="btn btn-light">
<i class="fas fa-arrow-left"></i> Kembali </button>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
</body>
</html>