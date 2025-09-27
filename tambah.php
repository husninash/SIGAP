<?php
include 'koneksi.php';
// File ini sekarang hanya untuk tampilan, proses submit ditangani oleh API
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Peminjaman Senjata</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">SiGAP</div>
            <nav>
                <a href="index.php">STATUS SENJATA</a>
                <a href="tambah.php" class="active">FORM PEMINJAMAN</a>
                <a href="riwayat.php">RIWAYAT</a>
                <a href="daftar_kadet.php">DAFTAR KADET</a>
                <a href="daftar_senjata.php">DAFTAR SENJATA</a>
            </nav>
        </header>
        <main>
            <h2>Peminjaman Senjata Baru</h2>
            <div id="step1" class="process-step active">
                <h3>Langkah 1: Verifikasi Identitas</h3>
                <div class="scan-box">
                    <p>Silakan Scan KTM (Kartu Tanda Mahasiswa) Kadet Anda...</p>
                    <div class="scanner-animation"></div>
                </div>
            </div>
            <div id="step2" class="process-step">
                <h3>Langkah 2: Verifikasi Senjata</h3>
                <div class="info-box"><p>Selamat datang, <strong id="namaKadet"></strong>!</p></div>
                <div class="scan-box"><p>Sekarang, silakan Scan Tag RFID pada Senjata yang akan dipinjam...</p><div class="scanner-animation"></div></div>
            </div>
            <div id="step3" class="process-step">
                <h3>Langkah 3: Konfirmasi Peminjaman</h3>
                <div class="summary-box">
                    <h4>Ringkasan Peminjaman:</h4>
                    <p><strong>Peminjam:</strong> <span id="summaryNama"></span></p>
                    <p><strong>UID Peminjam:</strong> <span id="summaryUidKadet"></span></p>
                    <p><strong>Senjata:</strong> <span id="summaryNomorSenjata"></span></p>
                    <p><strong>UID Senjata:</strong> <span id="summaryUidSenjata"></span></p>
                </div>
                <form id="konfirmasiForm">
                    <input type="hidden" id="hiddenUidKadet" name="uid_rfid_kadet">
                    <input type="hidden" id="hiddenUidSenjata" name="uid_rfid_senjata">
                    <button type="submit" class="btn btn-tambah">Konfirmasi Peminjaman</button>
                </form>
            </div>
            <div id="notification" class="notification-box"></div>
        </main>
    </div>
    <script src="peminjaman.js"></script>
</body>
</html>