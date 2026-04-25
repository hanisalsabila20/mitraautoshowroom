<?php
// Konfigurasi Database
$host = "localhost";    // Nama host (biasanya localhost)
$user = "root";         // Username database (default XAMPP adalah root)
$pass = "";             // Password database (default XAMPP kosong)
$db   = "mitra_auto";   // NAMA DATABASE KAMU

// Membuat Koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek Koneksi
if (mysqli_connect_errno()) {
    echo "Gagal menyambung ke MySQL: " . mysqli_connect_error();
    exit();
}

// Set zona waktu agar data 'tanggal' di minat beli sesuai dengan waktu Jambi/WIB
date_default_timezone_set('Asia/Jakarta');
?>