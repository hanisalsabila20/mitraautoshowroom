<?php
session_start();
include 'koneksi.php'; 

// ===================== HANDLE FORM SUBMIT =====================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $wa = mysqli_real_escape_string($koneksi, $_POST['wa']);
    $mobil = mysqli_real_escape_string($koneksi, $_POST['mobil']);
    $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

    if ($nama && $wa && $mobil) {
        $query = "INSERT INTO minat_beli (nama, wa, mobil, pesan, tanggal) 
                  VALUES ('$nama', '$wa', '$mobil', '$pesan', NOW())";
        if (mysqli_query($koneksi, $query)) {
            $success = "Data berhasil dikirim!";
        } else {
            $error = "Terjadi kesalahan: " . mysqli_error($koneksi);
        }
    } else {
        $error = "Lengkapi data terlebih dahulu!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minat Beli | Mitra Auto Jambi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            padding-top: 90px;
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(135deg, #0a0a0a 0%, #111111 100%);
            min-height: 100vh;
        }

        /* Navbar Styling */
        .navbar {
            background: #0d0d0d !important;
            padding: 15px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,.3);
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: 800;
            letter-spacing: 1px;
            transition: .3s;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar-brand img {
            background: #fff;
            padding: 5px;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(10, 10, 10, 0.2);
        }

        .nav-link {
            color: #fdf7f7 !important;
            font-weight: 500;
            margin-left: 15px;
            position: relative;
            transition: .3s;
        }

        .nav-link:hover {
            color: #880404 !important;
            transform: translateY(-2px);
        }

        .nav-link.active {
            color: #880404 !important;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            color: #fff;
            margin-bottom: 40px;
        }

        .page-header h2 {
            font-size: 42px;
            font-weight: 800;
            text-shadow: 2px 2px 10px rgba(0,0,0,.3);
        }

        .page-header p {
            font-size: 18px;
            opacity: .9;
        }

        /* Form Styling */
        .form-box {
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
        }

        .form-label {
            font-weight: 600;
            color: #495057;
        }

        .form-control {
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 16px;
        }

        .form-control:focus {
            border-color: #f194af;
            box-shadow: 0 0 0 0.2rem rgba(241, 148, 175, .25);
        }

        /* Button Styling */
        .btn-kirim {
            background: linear-gradient(135deg, #f194af 0%, #9c0915 100%);
            color: #fff;
            padding: 15px;
            font-size: 18px;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            transition: .3s;
            box-shadow: 0 10px 30px rgba(156, 9, 21, .3);
        }

        .btn-kirim:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(156, 9, 21, .5);
            color: white;
        }

        @media(max-width: 768px) {
            .form-box {
                padding: 25px;
            }
            .page-header h2 {
                font-size: 32px;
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
                <li class="nav-item"><a class="nav-link" href="simulasi-kredit.php">Simulasi Kredit</a></li>
                <li class="nav-item"><a class="nav-link active" href="minat-beli.php">Minat Beli</a></li>
                <li class="nav-item"><a class="nav-link" href="kontak.php">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h2><i class="fa-solid fa-file-lines"></i> Form Minat Beli</h2>
        <p>Isi data di bawah, admin kami akan segera menghubungi Anda</p>
    </div>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="form-box">
                <?php if(isset($success)) : ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>
                
                <?php if(isset($error)) : ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-user"></i> Nama Lengkap</label>
                        <input name="nama" class="form-control" placeholder="Nama Anda" required 
                               value="<?= isset($_GET['nama']) ? htmlspecialchars($_GET['nama']) : '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-whatsapp"></i> No WhatsApp</label>
                        <input name="wa" class="form-control" placeholder="08xxxxxxxxxx" required 
                               value="<?= isset($_GET['wa']) ? htmlspecialchars($_GET['wa']) : '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-car"></i> Mobil Diminati</label>
                        <input name="mobil" class="form-control" placeholder="Contoh: Daihatsu Ayla 2018" required 
                               value="<?= isset($_GET['mobil']) ? htmlspecialchars($_GET['mobil']) : '' ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="fas fa-comment"></i> Pesan</label>
                        <textarea name="pesan" class="form-control" rows="4" placeholder="Tanya harga / kredit / kondisi"><?= isset($_GET['pesan']) ? htmlspecialchars($_GET['pesan']) : '' ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-kirim w-100">
                        <i class="fas fa-paper-plane"></i> Kirim Minat
                    </button>
                </form>
            </div>
        </div>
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