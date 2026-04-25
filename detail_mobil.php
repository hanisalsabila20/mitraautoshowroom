<?php
include "koneksi.php";

// Logika Fleksibel: Cek apakah ada parameter 'id' atau 'nama' di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM mobil WHERE id = '$id'");
} elseif (isset($_GET['nama'])) {
    $nama = $_GET['nama'];
    // Gunakan LIKE supaya jika ada spasi sedikit tetap ketemu
    $query = mysqli_query($koneksi, "SELECT * FROM mobil WHERE nama LIKE '%$nama%'");
} else {
    // Jika tidak ada parameter sama sekali, lempar balik ke katalog
    header("Location: katalog.php");
    exit;
}

$m = mysqli_fetch_assoc($query);

// Jika mobil tidak ada di database
if (!$m) { 
    echo "<script>alert('Mobil tidak ditemukan atau sudah dihapus'); window.location='katalog.php';</script>"; 
    exit; 
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail <?= $m['nama'] ?> | Mitra Auto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; padding-top: 50px; }
        .detail-card { background: #111; border: 1px solid #222; border-radius: 20px; overflow: hidden; }
        .img-main { width: 100%; height: 450px; object-fit: cover; }
        .spec-box { background: #181818; padding: 20px; border-radius: 15px; margin-bottom: 15px; border-left: 4px solid #ff4d4d; }
        .price-tag { font-size: 28px; font-weight: 800; color: #ff4d4d; }
        .btn-wa { background: #25d366; color: white; font-weight: 700; padding: 15px; border-radius: 10px; text-decoration: none; display: block; text-align: center; transition: 0.3s; }
        .btn-wa:hover { background: #1ebd5b; color: white; transform: translateY(-3px); }
    </style>
</head>
<body>
<div class="container my-5">
    <div class="row">
        <div class="col-md-7">
            <div class="detail-card">
                <img src="uploads/<?= $m['foto'] ?>" class="img-main" alt="<?= $m['nama'] ?>">
            </div>
        </div>
        <div class="col-md-5">
            <h1 class="fw-bold"><?= $m['nama'] ?></h1>
            <p class="text-muted">Tahun Produksi: <?= $m['tahun'] ?> | Plat: <?= $m['plat'] ?></p>
            <span class="badge <?= $m['status'] == 'Tersedia' ? 'bg-success' : 'bg-danger' ?> mb-3">
                <?= $m['status'] ?>
            </span>
            <hr border-secondary>
            
            <div class="row mb-4">
                <div class="col-6">
                    <small class="text-muted d-block">Harga Cash</small>
                    <span class="price-tag">Rp <?= number_format($m['harga_cash'], 0, ',', '.') ?></span>
                </div>
                <div class="col-6">
                    <small class="text-muted d-block">Harga Kredit</small>
                    <span class="price-tag">Rp <?= number_format($m['harga_kredit'], 0, ',', '.') ?></span>
                </div>
            </div>

            <div class="spec-box">
                <div class="row">
                    <div class="col-6"><strong>Warna:</strong><br> <?= $m['warna'] ?></div>
                    <div class="col-6"><strong>Transmisi:</strong><br> <?= $m['transmisi'] ?></div>
                </div>
            </div>

            <a href="https://wa.me/62812345678?text=Halo Admin Mitra Auto, saya tertarik dengan mobil <?= $m['nama'] ?> (<?= $m['plat'] ?>)" class="btn-wa mb-3">
                <i class="fab fa-whatsapp me-2"></i> HUBUNGI VIA WHATSAPP
            </a>
            
            <a href="katalog.php" class="btn btn-outline-light w-100">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Katalog
            </a>
        </div>
    </div>
</div>
</body>
</html>