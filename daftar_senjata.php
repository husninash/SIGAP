<?php
include 'koneksi.php';
$pesan = '';
$pesan_tipe = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nomor_senjata']) && !empty($_POST['nomor_senjata']) && isset($_POST['uid_rfid_senjata']) && !empty($_POST['uid_rfid_senjata'])) {
        
        $nomor_senjata = $_POST['nomor_senjata'];
        $uid_rfid_senjata = $_POST['uid_rfid_senjata'];

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $query = "INSERT INTO senjata (nomor_senjata, uid_rfid_senjata) VALUES (?, ?)";
            $stmt = mysqli_prepare($koneksi, $query);
            mysqli_stmt_bind_param($stmt, "ss", $nomor_senjata, $uid_rfid_senjata);
            mysqli_stmt_execute($stmt);
            
            $pesan = "Senjata baru '".htmlspecialchars($nomor_senjata)."' berhasil didaftarkan!";
            $pesan_tipe = 'sukses';
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $pesan = "Error: Nomor Senjata atau UID RFID sudah terdaftar.";
            } else {
                $pesan = "Error Database: " . $e->getMessage();
            }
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
    <title>Pendaftaran Senjata Baru</title>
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
                <a href="daftar_kadet.php">DAFTAR KADET</a>
                <a href="daftar_senjata.php" class="active">DAFTAR SENJATA</a>
            </nav>
        </header>
        <main>
            <h2>Pendaftaran Senjata Baru</h2>
            <p>Scan Tag RFID baru yang akan dipasang di senjata, lalu masukkan nomor seri senjata.</p>
            
            <?php if (!empty($pesan)): ?>
                <div class="info-box <?php echo $pesan_tipe === 'error' ? 'error-box' : ''; ?>"><?php echo $pesan; ?></div>
            <?php endif; ?>
            
            <form id="formPendaftaran" action="daftar_senjata.php" method="post">
                <div class="form-group">
                    <label for="uid_rfid_senjata">UID RFID Senjata (Otomatis dari Tag)</label>
                    <input type="text" id="uid_rfid_senjata" name="uid_rfid_senjata" placeholder="Menunggu scan tag..." required readonly>
                </div>
                 <div class="form-group">
                    <label for="nomor_senjata">Nomor Seri Senjata</label>
                    <input type="text" id="nomor_senjata" name="nomor_senjata" placeholder="Contoh: SS-1-0011" required>
                </div>
                <button type="submit" class="btn btn-tambah">Daftarkan Senjata</button>
            </form>

            <hr style="margin: 40px 0; border: 1px solid #f0f0f0;">

            <h2>Daftar Senjata Terdaftar</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nomor Senjata</th>
                        <th>UID RFID Senjata</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query_senjata = "SELECT nomor_senjata, uid_rfid_senjata FROM senjata ORDER BY nomor_senjata ASC";
                    $result_senjata = mysqli_query($koneksi, $query_senjata);
                    if (mysqli_num_rows($result_senjata) > 0) {
                        while($senjata = mysqli_fetch_assoc($result_senjata)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($senjata['nomor_senjata']) . "</td>";
                            echo "<td>" . (htmlspecialchars($senjata['uid_rfid_senjata']) ?: '<i>Belum di-tag</i>') . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2' style='text-align:center;'>Belum ada senjata yang terdaftar.</td></tr>";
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
                const uidField = document.getElementById('uid_rfid_senjata');
                if (data.status === 'success' && data.uid !== '' && uidField.value === '') {
                    uidField.value = data.uid;
                }
            } catch (error) {}
        }
        setInterval(getLatestScan, 1500);
    </script>
</body>
</html>