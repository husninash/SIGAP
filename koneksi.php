<?php
/*
 * FILE KONEKSI DATABASE
 * =======================
 * Versi ini telah diperbarui dengan pengaturan zona waktu.
 */

// --- PERUBAHAN DI SINI ---
// Mengatur zona waktu default ke Waktu Indonesia Barat (WIB)
// Baris ini akan memastikan semua fungsi tanggal/waktu menggunakan WIB.
date_default_timezone_set('Asia/Jakarta');


// Konfigurasi untuk koneksi ke database
$host = "localhost";    // Server database
$user = "root";         // Username database
$pass = "";             // Password database
$db   = "db_sigap";     // Nama database

// Membuat koneksi ke database MySQL
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Memeriksa apakah koneksi berhasil atau gagal
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

?>
