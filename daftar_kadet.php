<?php
include 'koneksi.php';
$pesan = '';
$pesan_tipe = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nama_kadet']) && !empty($_POST['nama_kadet']) && isset($_POST['uid_rfid']) && !empty($_POST['uid_rfid'])) {
        $nama_kadet = $_POST['nama_kadet'];
        $uid_rfid = $_POST['uid_rfid'];
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $query = "INSERT INTO kadet (nama_kadet, uid_rfid) VALUES (?, ?)";
            $stmt = mysqli_prepare($koneksi, $query);
            mysqli_stmt_bind_param($stmt, "ss", $nama_kadet, $uid_rfid);
            mysqli_stmt_execute($stmt);
            $pesan = "Kadet baru '".htmlspecialchars($nama_kadet)."' berhasil didaftarkan!";
            $pesan_tipe = 'sukses';
        } catch (mysqli_sql_exception $e) {
            $pesan = ($e->getCode() == 1062) ? "Error: UID RFID sudah terdaftar." : "Error Database: " . $e->getMessage();
            $pesan_tipe = 'error';
        }
        mysqli_report(MYSQLI_REPORT_OFF);
    } else {
        $pesan = "Error: Semua kolom harus diisi.";
        $pesan_tipe = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Kadet Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">SiGAP</div>
            <nav>
                <a href="index.php">STATUS SENJATA</a>
                <a href="tambah.php">FORM PEMINJAMAN</a>
                <a href="riwayat.php">RIWAYAT</a>
                <a href="daftar_kadet.php" class="active">DAFTAR KADET</a>
                <a href="daftar_senjata.php">DAFTAR SENJATA</a>
            </nav>
        </header>
        <main>
            <h2>Pendaftaran Kadet Baru</h2>
            <p>Scan kartu RFID baru, lalu masukkan nama kadet untuk mendaftarkannya ke sistem.</p>
            <?php if (!empty($pesan)): ?>
                <div class="info-box <?php echo $pesan_tipe === 'error' ? 'error-box' : ''; ?>"><?php echo $pesan; ?></div>
            <?php endif; ?>
            <form id="formPendaftaran" action="daftar_kadet.php" method="post">
                <div class="form-group">
                    <label for="uid_rfid">UID RFID (Otomatis dari Kartu)</label>
                    <input type="text" id="uid_rfid" name="uid_rfid" placeholder="Menunggu scan kartu..." required readonly>
                </div>
                 <div class="form-group">
                    <label for="nama_kadet">Nama Lengkap Kadet</label>
                    <input type="text" id="nama_kadet" name="nama_kadet" placeholder="Masukkan nama lengkap" required>
                </div>
                <button type="submit" class="btn btn-tambah">Daftarkan Kadet</button>
            </form>
            <hr style="margin: 40px 0; border: 1px solid #f0f0f0;">
            <h2>Daftar Kadet Terdaftar</h2>
            <table>
                <thead>
                    <tr><th>Nama Kadet</th><th>UID RFID</th></tr>
                </thead>
                <tbody>
                    <?php
                    $result_kadet = mysqli_query($koneksi, "SELECT nama_kadet, uid_rfid FROM kadet ORDER BY nama_kadet ASC");
                    if (mysqli_num_rows($result_kadet) > 0) {
                        while($kadet = mysqli_fetch_assoc($result_kadet)) {
                            echo "<tr><td>".htmlspecialchars($kadet['nama_kadet'])."</td><td>".htmlspecialchars($kadet['uid_rfid'])."</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2' style='text-align:center;'>Belum ada kadet yang terdaftar.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>
    <script>
        async function getLatestScan() {
            try {
                const response = await fetch('get_latest_scan.php');
                const data = await response.json();
                const uidField = document.getElementById('uid_rfid');
                if (data.status === 'success' && data.uid !== '' && uidField.value === '') {
                    uidField.value = data.uid;
                }
            } catch (error) {}
        }
        setInterval(getLatestScan, 1500);
    </script>
</body>
</html>
