<?php
include 'koneksi.php';

function format_tanggal_indonesia($tanggal) {
    if ($tanggal === null || $tanggal === '0000-00-00 00:00:00') return '';
    $hari_inggris = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    $hari_indonesia = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan_inggris = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    $bulan_indonesia = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $tanggal_format = date('l, d F Y, H:i', strtotime($tanggal));
    $tanggal_indonesia = str_replace($hari_inggris, $hari_indonesia, $tanggal_format);
    return str_replace($bulan_inggris, $bulan_indonesia, $tanggal_indonesia);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Peminjaman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="header">
             <div class="logo">SiGAP</div>
            <nav>
                <a href="index.php">STATUS SENJATA</a>
                <a href="tambah.php">FORM PEMINJAMAN</a>
                <a href="riwayat.php" class="active">RIWAYAT</a>
                <a href="daftar_kadet.php">DAFTAR KADET</a>
                <a href="daftar_senjata.php">DAFTAR SENJATA</a>
            </nav>
        </header>
        <main>
            <h2>Riwayat Semua Transaksi</h2>
            <?php
            $query = "
                SELECT 
                    k.nama_kadet, 
                    k.uid_rfid, 
                    s.nomor_senjata,
                    p.tanggal_peminjaman, 
                    p.tanggal_pengembalian
                FROM peminjaman p
                JOIN kadet k ON p.kadet_id = k.id
                JOIN senjata s ON p.senjata_id = s.id
                ORDER BY p.tanggal_peminjaman DESC
            ";
            $result = mysqli_query($koneksi, $query);
            $last_date_group = null;

            if (mysqli_num_rows($result) > 0) {
                while($data = mysqli_fetch_assoc($result)) {
                    $current_date_group = date('l, d F Y', strtotime($data['tanggal_peminjaman']));
                    $current_date_formatted = format_tanggal_indonesia($data['tanggal_peminjaman']);

                    if ($current_date_group != $last_date_group) {
                        if ($last_date_group !== null) echo "</div>";
                        echo "<div class='history-date-group'>";
                        echo "<h3>" . $current_date_group . "</h3>";
                        $last_date_group = $current_date_group;
                    }

                    echo "<div class='history-item'>";
                    echo "<h4>" . htmlspecialchars($data['nama_kadet']) . "</h4>";
                    echo "<p><strong>UID Kadet:</strong> " . htmlspecialchars($data['uid_rfid']) . "</p>";
                    echo "<p><strong>Nomor Senjata:</strong> " . htmlspecialchars($data['nomor_senjata']) . "</p>";
                    echo "<p><strong>Waktu Pinjam:</strong> " . date('H:i', strtotime($data['tanggal_peminjaman'])) . "</p>";
                    if (empty($data['tanggal_pengembalian'])) {
                        echo "<p><strong>Status:</strong> <span class='status-dipinjam'>Masih Dipinjam</span></p>";
                    } else {
                        echo "<p><strong>Waktu Kembali:</strong> " . date('H:i', strtotime($data['tanggal_pengembalian'])) . "</p>";
                        echo "<p><strong>Status:</strong> <span class='status-tersedia'>Sudah Dikembalikan</span></p>";
                    }
                    echo "</div>";
                }
                echo "</div>";
            } else {
                echo "<p style='text-align:center;'>Belum ada riwayat peminjaman.</p>";
            }
            ?>
        </main>
    </div>
</body>
</html>
