<?php
include 'koneksi.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}
$peminjaman_id = $_GET['id'];

// Proses saat tombol "Konfirmasi Pengembalian" ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tanggal_pengembalian = date('Y-m-d H:i:s');
    $query_update = "UPDATE peminjaman SET tanggal_pengembalian = ? WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query_update);
    mysqli_stmt_bind_param($stmt, "si", $tanggal_pengembalian, $peminjaman_id);

    if(mysqli_stmt_execute($stmt)){
        header("Location: index.php?status=sukses_kembali");
        exit();
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// Ambil data peminjaman untuk ditampilkan
$query_data = "
    SELECT p.*, s.nomor_senjata 
    FROM peminjaman p 
    JOIN senjata s ON p.senjata_id = s.id 
    WHERE p.id = ?
";
$stmt_data = mysqli_prepare($koneksi, $query_data);
mysqli_stmt_bind_param($stmt_data, "i", $peminjaman_id);
mysqli_stmt_execute($stmt_data);
$result = mysqli_stmt_get_result($stmt_data);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data peminjaman tidak ditemukan!";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pengembalian Senjata</title>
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
            </nav>
        </header>
        <main>
            <h2>Konfirmasi Pengembalian Senjata</h2>
            <div class="history-item">
                <h4>Nomor Senjata: <?php echo htmlspecialchars($data['nomor_senjata']); ?></h4>
                <p><strong>Nama Peminjam:</strong> <?php echo htmlspecialchars($data['nama_peminjam']); ?></p>
                <p><strong>UID RFID:</strong> <?php echo htmlspecialchars($data['uid_rfid']); ?></p>
                <p><strong>Dipinjam pada:</strong> <?php echo date('d M Y, H:i', strtotime($data['tanggal_peminjaman'])); ?></p>
            </div>
            <form action="edit.php?id=<?php echo $peminjaman_id; ?>" method="post" style="margin-top: 20px;">
                <button type="submit" class="btn btn-edit">Konfirmasi Pengembalian</button>
                <a href="index.php" style="margin-left:10px;">Batal</a>
            </form>
        </main>
    </div>
</body>
</html>