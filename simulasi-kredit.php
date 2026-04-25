<?php
// Jika nanti ada session/admin atau koneksi DB bisa ditambahkan di sini
// session_start();
// include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Simulasi Kredit | Mitra Auto Jambi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
  padding-top:90px;
  font-family:'Poppins', Arial, sans-serif;
  background:linear-gradient(135deg, #060607 0%, #080808 100%);
  min-height:100vh;
}

/* ================= NAVBAR ================= */
.navbar{
  background:#0d0d0d !important;
  padding:15px 0;
  box-shadow:0 4px 20px rgba(0,0,0,.3);
}

.navbar-brand{
  color:#fff !important;
  font-weight:800;
  letter-spacing:1px;
  transition:.3s;
}

.navbar-brand:hover{
  transform:scale(1.05);
}

.navbar-brand img{
  background:#fff;
  padding:5px;
  border-radius:50%;
  box-shadow:0 4px 10px rgba(10, 10, 10, 0.2);
}

.nav-link{
  color:#fdf7f7 !important;
  font-weight:500;
  margin-left:15px;
  position:relative;
  transition:.3s;
}

.nav-link:hover{
  color:#880404 !important;
  transform:translateY(-2px);
}

.nav-link::after{
  content:"";
  position:absolute;
  width:0;
  height:2px;
  background:#880404;
  left:0;
  bottom:-6px;
  transition:.3s;
}

.nav-link:hover::after,
.nav-link.active::after{
  width:100%;
}

.nav-link.active{
  color:#880404 !important;
}

.page-header{
  text-align:center;
  color:#fff;
  margin-bottom:40px;
}

.page-header h2{
  font-size:42px;
  font-weight:800;
  text-shadow:2px 2px 10px rgba(0,0,0,.3);
  margin-bottom:10px;
}

.page-header p{
  font-size:18px;
  opacity:.9;
}

.simulasi-box{
  background:#fff;
  padding:40px;
  border-radius:20px;
  box-shadow:0 20px 60px rgba(0,0,0,.3);
}

.form-label{
  font-weight:600;
  color:#495057;
  margin-bottom:8px;
}

.form-control, .form-select{
  padding:15px;
  border:2px solid #e9ecef;
  border-radius:10px;
  font-size:16px;
  transition:.3s;
}

.form-control:focus, .form-select:focus{
  border-color:#667eea;
  box-shadow:0 0 0 0.2rem rgba(102,126,234,.25);
}

.btn-hitung{
  background:linear-gradient(135deg, #990808 0%, #f0c0c0 100%);
  color:#fff;
  padding:15px;
  font-size:18px;
  font-weight:600;
  border:none;
  border-radius:10px;
  transition:.3s;
  box-shadow:0 10px 30px rgba(102,126,234,.3);
}

.btn-hitung:hover{
  transform:translateY(-3px);
  box-shadow:0 15px 40px rgba(102,126,234,.5);
}

.hasil-box{
  background:linear-gradient(135deg, #07090f 0%, #0a0a0a 100%);
  padding:30px;
  border-radius:15px;
  color:#fff;
  margin-top:30px;
  box-shadow:0 10px 30px rgba(245,87,108,.3);
}

.hasil-box h5{
  font-weight:700;
  margin-bottom:20px;
  font-size:22px;
}

.hasil-item{
  display:flex;
  justify-content:space-between;
  padding:10px 0;
  border-bottom:1px solid rgba(255,255,255,.2);
}

.hasil-item:last-child{
  border-bottom:none;
  margin-top:10px;
  padding-top:20px;
  border-top:2px solid rgba(255,255,255,.4);
}

.hasil-label{
  font-size:15px;
  opacity:.9;
}

.hasil-value{
  font-size:16px;
  font-weight:600;
}

.hasil-cicilan{
  font-size:32px;
  font-weight:800;
  text-align:center;
  margin-top:15px;
}

@media(max-width:768px){
  .simulasi-box{
    padding:25px;
  }
  
  .page-header h2{
    font-size:32px;
  }
  
  .hasil-cicilan{
    font-size:24px;
  }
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
        <li class="nav-item"><a class="nav-link" href="katalog.php">Cars</a></li>
        <li class="nav-item"><a class="nav-link active" href="simulasi-kredit.php">Simulasi Kredit</a></li>
        <li class="nav-item"><a class="nav-link" href="minat-beli.php">Minat Beli</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <div class="page-header">
    <h2><i class="fas fa-calculator"></i> Simulasi Kredit</h2>
    <p>Hitung estimasi cicilan sesuai kebutuhan Anda</p>
  </div>
</div>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="simulasi-box">
        
        <div class="mb-3">
          <label class="form-label"><i class="fas fa-tag"></i> Harga Mobil (Rp)</label>
          <input id="harga" type="text" class="form-control" placeholder="Contoh: 150.000.000" oninput="formatRupiah(this)">
        </div>

        <div class="mb-3">
          <label class="form-label"><i class="fas fa-money-bill-wave"></i> Down Payment / DP (Rp)</label>
          <input id="dp" type="text" class="form-control" placeholder="Contoh: 30.000.000" oninput="formatRupiah(this)">
        </div>

        <div class="mb-4">
          <label class="form-label"><i class="fas fa-clock"></i> Tenor (Bulan)</label>
          <select id="tenor" class="form-select">
            <option value="12">12 Bulan (1 Tahun)</option>
            <option value="24">24 Bulan (2 Tahun)</option>
            <option value="36" selected>36 Bulan (3 Tahun)</option>
            <option value="48">48 Bulan (4 Tahun)</option>
            <option value="60">60 Bulan (5 Tahun)</option>
          </select>
        </div>

        <button onclick="hitung()" class="btn btn-hitung w-100">
          <i class="fas fa-calculator"></i> Hitung Kredit Sekarang
        </button>

        <div id="hasil" class="d-none">
          <div class="hasil-box">
            <h5><i class="fas fa-file-invoice-dollar"></i> Detail Kredit Anda</h5>
            
            <div class="hasil-item">
              <span class="hasil-label">Harga Mobil</span>
              <span class="hasil-value" id="hasilHarga">-</span>
            </div>
            
            <div class="hasil-item">
              <span class="hasil-label">Down Payment</span>
              <span class="hasil-value" id="hasilDP">-</span>
            </div>
            
            <div class="hasil-item">
              <span class="hasil-label">Tenor</span>
              <span class="hasil-value" id="hasilTenor">-</span>
            </div>
            
            <div class="hasil-item">
              <span class="hasil-label">Sisa Yang Harus Dibayar</span>
              <span class="hasil-value" id="hasilSisa">-</span>
            </div>
            
            <div class="hasil-item">
              <div style="width:100%">
                <div class="hasil-label text-center">Cicilan Per Bulan</div>
                <div class="hasil-cicilan" id="hasilCicilan">-</div>
              </div>
            </div>
            
            <div class="text-center mt-3" style="opacity:.8;font-size:13px">
              <i class="fas fa-info-circle"></i> Perhitungan ini adalah estimasi. Cicilan aktual dapat berbeda tergantung bunga bank.
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>

  <div class="mt-4 text-center">
    <button onclick="history.back()" class="btn btn-light">
      <i class="fas fa-arrow-left"></i> Kembali
    </button>
  </div>
</div>

<script>
function formatRupiah(input){
  let angka = input.value.replace(/\D/g, '');
  input.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function hitung(){
  let harga = parseInt(document.getElementById("harga").value.replace(/\./g, ''));
  let dp = parseInt(document.getElementById("dp").value.replace(/\./g, ''));
  let tenor = parseInt(document.getElementById("tenor").value);

  if(isNaN(harga) || isNaN(dp)){
    alert("Masukkan harga dan DP dengan benar!");
    return;
  }

  if(dp >= harga){
    alert("DP tidak boleh lebih besar atau sama dengan harga mobil!");
    return;
  }

  let sisa = harga - dp;
  let cicilan = Math.round(sisa / tenor);

  document.getElementById("hasilHarga").textContent = "Rp " + harga.toLocaleString('id-ID');
  document.getElementById("hasilDP").textContent = "Rp " + dp.toLocaleString('id-ID');
  document.getElementById("hasilTenor").textContent = tenor + " Bulan";
  document.getElementById("hasilSisa").textContent = "Rp " + sisa.toLocaleString('id-ID');
  document.getElementById("hasilCicilan").textContent = "Rp " + cicilan.toLocaleString('id-ID');

  document.getElementById("hasil").classList.remove("d-none");
  document.getElementById("hasil").scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>