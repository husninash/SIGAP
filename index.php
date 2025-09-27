<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SiGAP - Papan Status Senjata</title>
    <link rel="stylesheet" href="style.css">
    <meta http-equiv="refresh" content="30">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">SiGAP</div>
            <nav>
                <a href="index.php" class="active">STATUS SENJATA</a>
                <a href="tambah.php">FORM PEMINJAMAN</a>
                <a href="riwayat.php">RIWAYAT</a>
                <a href="daftar_kadet.php">DAFTAR KADET</a>
                <a href="daftar_senjata.php">DAFTAR SENJATA</a>
            </nav>
        </header>
        <main>
            <h2>Papan Status Senjata</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nomor Senjata</th>
                        <th>Status</th>
                        <th>Dipinjam Oleh</th>
                        <th>UID Peminjam</th>
                        <th>Tanggal Pinjam</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "
                        SELECT 
                            s.nomor_senjata, 
                            p.id as peminjaman_id,
                            k.nama_kadet,
                            k.uid_rfid,
                            p.tanggal_peminjaman
                        FROM senjata s
                        LEFT JOIN peminjaman p ON s.id = p.senjata_id AND p.tanggal_pengembalian IS NULL
                        LEFT JOIN kadet k ON p.kadet_id = k.id
                        ORDER BY s.nomor_senjata ASC
                    ";
                    $result = mysqli_query($koneksi, $query);
                    if (mysqli_num_rows($result) > 0) {
                        while($data = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($data['nomor_senjata']) . "</td>";
                            if ($data['peminjaman_id']) {
                                echo "<td><span class='status-dipinjam'>Sedang Dipinjam</span></td>";
                                echo "<td>" . htmlspecialchars($data['nama_kadet']) . "</td>";
                                echo "<td>" . htmlspecialchars($data['uid_rfid']) . "</td>";
                                echo "<td>" . date('d M Y, H:i', strtotime($data['tanggal_peminjaman'])) . "</td>";
                            } else {
                                echo "<td><span class='status-tersedia'>Tersedia</span></td>";
                                echo "<td>-</td><td>-</td><td>-</td>";
                            }
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>Belum ada senjata yang terdaftar.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <p style="font-size: 12px; color: #888; text-align: center; margin-top: 20px;">*Halaman ini me-refresh otomatis setiap 30 detik.</p>
        </main>
    </div>
</body>
</html>
